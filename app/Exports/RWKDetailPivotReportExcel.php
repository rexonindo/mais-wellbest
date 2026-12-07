<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithCharts;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Chart\Layout;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RWKDetailPivotReportExcel implements
    FromCollection,
    WithHeadings,
    WithTitle,
    WithEvents,
    WithCharts
{
    protected Collection $data;
    protected string $reportTitle;
    protected string $reportGroup;
    protected ?string $dateFrom = null;
    protected ?string $dateTo = null;
    protected array $columns = [];

    protected string $stdFlag = 'RWK';   // 'RWK' or 'RWK' in stdngrwk_tbl
    protected array $standards = [];    // [ITM_GRP (uppercase) => std_val]

    public function __construct(
        Collection $data,
        string $reportTitle = 'REWORK DETAIL BY GROUP',
        string $reportGroup = 'CATEGORY',
        ?string $dateFrom = null,
        ?string $dateTo = null
    ) {
        $this->data = $data;
        $this->reportTitle = $reportTitle;
        $this->reportGroup = $reportGroup;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        if ($data->isNotEmpty()) {
            $this->columns = array_keys(
                $data->first()->getAttributes()
            );
        }
        $this->standards = $this->loadStandards();
    }

    protected function loadStandards(): array
    {
        return DB::table('stdngrwk_tbl')
            ->where('std_flg', $this->stdFlag)
            ->pluck('std_val', 'itm_grp')
            ->mapWithKeys(fn ($v, $k) => [strtoupper(trim($k)) => (float) $v])
            ->all();
    }

    // returns null when the group has no standard (e.g. "NO GROUP")
    protected function standardFor(string $group): ?float
    {
        return $this->standards[strtoupper(trim($group))] ?? null;
    }    

    protected function getPrintDateText(): string
    {
        $fmt = fn ($d) => Carbon::parse($d)->format('d-M-Y');

        if ($this->dateFrom && $this->dateTo) {
            return 'Print Date : ' . $fmt($this->dateFrom) . ' until ' . $fmt($this->dateTo);
        }
        if ($this->dateFrom) {
            return 'Print Date : ' . $fmt($this->dateFrom) . ' until -';
        }
        if ($this->dateTo) {
            return 'Print Date : - until ' . $fmt($this->dateTo);
        }

        return 'Print Date : All dates';
    }

    /* ---------------------------------
       DATA
    --------------------------------- */
    public function collection(): Collection
    {
        return $this->data->map(function ($item) {

            $row = $item->getAttributes();

            foreach ($row as $key => $value) {

                if (is_numeric($value)) {

                    $value = round((float)$value, 0);

                    // hide zero
                    if ((float)$value == 0) {
                        $row[$key] = null;
                    } else {
                        $row[$key] = $value;
                    }
                }
            }

            return $row;
        });
    }

    /* ---------------------------------
       HEADINGS
    --------------------------------- */
    public function headings(): array
    {
        $topHeader = [];
        $subHeader = [];

        foreach ($this->columns as $col) {

            $label = strtoupper(str_replace('_', ' ', $col));

            // fixed columns
            if (in_array($col, [
                'WO NO',
                'PART NO',
                'GROUP ITEM'
            ])) {

                $topHeader[] = $label;
                $subHeader[] = '';
                continue;
            }

            /*
               Dynamic format:
               PROCNAME_RWKNAME
            */
            if (preg_match('/^(.*?)_(.*)$/', $col, $matches)) {

                $process = strtoupper(
                    str_replace('_', ' ', $matches[1])
                );

                $rwkName = strtoupper(
                    str_replace('_', ' ', $matches[2])
                );

                $topHeader[] = $process;
                $subHeader[] = $rwkName;

            } else {

                $topHeader[] = $label;
                $subHeader[] = '';
            }
        }

        return [
            $topHeader,
            $subHeader
        ];
    }

    public function title(): string
    {
        return 'REWORK DETAIL REPORT';
    }

    /* ---------------------------------
       STYLING
    --------------------------------- */
    public function registerEvents(): array
    {
        return [

            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                $columnCount = count($this->columns);

                if ($columnCount === 0) {
                    return;
                }

                $lastColumn = Coordinate::stringFromColumnIndex($columnCount);

                /* ---------- TITLE ---------- */

                $sheet->insertNewRowBefore(1, 2);

                $sheet->mergeCells("A1:{$lastColumn}1");

                // Two lines in A1: bold title + smaller date range
                $rich = new RichText();

                $titleRun = $rich->createTextRun($this->reportTitle);
                $titleRun->getFont()->setBold(true)->setSize(14);

                $dateRun = $rich->createTextRun("\n" . $this->getPrintDateText());
                $dateRun->getFont()->setBold(false)->setSize(11);

                $sheet->getCell('A1')->setValue($rich);

                $sheet->getStyle('A1')->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT)
                    ->setVertical(Alignment::VERTICAL_CENTER)
                    ->setWrapText(true);

                $sheet->getRowDimension(1)->setRowHeight(40);

                /* ---------- HEADER ---------- */

                $headerRow1 = 3;
                $headerRow2 = 4;

                $sheet->getStyle(
                    "A{$headerRow1}:{$lastColumn}{$headerRow2}"
                )->getFont()->setBold(true);

                $sheet->getStyle(
                    "A{$headerRow1}:{$lastColumn}{$headerRow2}"
                )->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                    ->setVertical(Alignment::VERTICAL_CENTER);

                /* ---------- MERGE HEADER ---------- */

                $columns = $this->columns;
                $colIndex = 1;

                while ($colIndex <= count($columns)) {

                    $currentCol = $columns[$colIndex - 1];

                    // fixed columns
                    if (in_array($currentCol, [
                        'WO NO',
                        'PART NO',
                        'GROUP ITEM',
                        'OUT QTY',
                        'FGS QTY'
                    ])) {

                        $colLetter = Coordinate::stringFromColumnIndex($colIndex);

                        $sheet->mergeCells(
                            "{$colLetter}{$headerRow1}:{$colLetter}{$headerRow2}"
                        );

                        $colIndex++;
                        continue;
                    }

                    // extract process
                    if (preg_match('/^(.*?)_(.*)$/', $currentCol, $match)) {
                        $process = $match[1];
                    } else {
                        $process = $currentCol;
                    }

                    $start = $colIndex;

                    // group same process
                    while ($colIndex <= count($columns)) {

                        $nextCol = $columns[$colIndex - 1];

                        if (preg_match('/^(.*?)_(.*)$/', $nextCol, $m)) {
                            $nextProcess = $m[1];
                        } else {
                            $nextProcess = $nextCol;
                        }

                        if ($nextProcess !== $process) {
                            break;
                        }

                        $colIndex++;
                    }

                    $end = $colIndex - 1;

                    // merge process header
                    if ($end > $start) {

                        $startLetter = Coordinate::stringFromColumnIndex($start);
                        $endLetter   = Coordinate::stringFromColumnIndex($end);

                        $sheet->mergeCells(
                            "{$startLetter}{$headerRow1}:{$endLetter}{$headerRow1}"
                        );
                    }
                }

                /* ---------- AUTO SIZE ---------- */

                foreach (range(1, $columnCount) as $i) {

                    $sheet->getColumnDimension(
                        Coordinate::stringFromColumnIndex($i)
                    )->setAutoSize(true);
                }

                /* ---------- TOTAL ROW ---------- */

                $dataStartRow = 5;
                $dataEndRow   = $sheet->getHighestRow();
                $totalRow     = $dataEndRow + 1;

                $sheet->setCellValue("A{$totalRow}", "TOTAL");

                // dynamic numeric columns start after fixed cols
                for ($i = 5; $i <= $columnCount; $i++) {

                    $col = Coordinate::stringFromColumnIndex($i);

                    $sheet->setCellValue(
                        "{$col}{$totalRow}",
                        "=SUM({$col}{$dataStartRow}:{$col}{$dataEndRow})"
                    );
                }

                $sheet->getStyle(
                    "A{$totalRow}:{$lastColumn}{$totalRow}"
                )->getFont()->setBold(true);

                /* ---------- HIDE ZERO ---------- */

                for ($i = 5; $i <= $columnCount; $i++) {

                    $colLetter = Coordinate::stringFromColumnIndex($i);

                    $sheet->getStyle(
                        "{$colLetter}5:{$colLetter}{$totalRow}"
                    )
                    ->getNumberFormat()
                    ->setFormatCode('#,##0;-#,##0;;@');
                }

                /* ---------- BORDERS ---------- */

                $sheet->getStyle(
                    "A{$headerRow1}:{$lastColumn}{$totalRow}"
                )
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);


                /*
                |==========================================================================
                | SHEET : TOTAL RWK BY GROUP  (split by GROUP ITEM)
                |
                | Left table  (A:F) : GROUP ITEM | CATEGORY | RWK NAME | RWK QTY | RWK RATIO | STANDARD
                | Right table (H:L) : GROUP ITEM | CATEGORY | RWK QTY | RWK RATIO | STANDARD
                | Charts      (O:AG): per GROUP ITEM -> RWK RATIO CHART + RWK RATIO BY CATEGORY
                |                     side by side in the same row
                |==========================================================================
                */

                $spreadsheet = $sheet->getParent();

                $csTitle    = 'TOTAL RWK BY GROUP';
                $chartSheet = $spreadsheet->createSheet();
                $chartSheet->setTitle($csTitle);

                $ref = fn (string $range) => "'{$csTitle}'!{$range}";

                $fmtQty   = '#,##0';
                $fmtRatio = '0.00%';
                $noGroup  = 'NO GROUP';

                /* ---------- SHEET TITLE ---------- */

                $chartSheet->mergeCells('A1:F1');
                $chartSheet->setCellValue('A1', 'TOTAL RWK BY ' . $this->reportGroup);
                $chartSheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
                $chartSheet->getStyle('A1')->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT)
                    ->setVertical(Alignment::VERTICAL_CENTER);

                /* ---------- HEADERS ---------- */

                $chartSheet->fromArray([
                    'GROUP ITEM', $this->reportGroup, 'RWK NAME', 'RWK QTY', 'RWK RATIO', 'STANDARD',
                ], null, 'A3');

                $chartSheet->fromArray([
                    'GROUP ITEM', $this->reportGroup, 'RWK QTY', 'RWK RATIO', 'STANDARD',
                ], null, 'H3');

                foreach (['A3:F3', 'H3:L3'] as $hdr) {
                    $chartSheet->getStyle($hdr)->getFont()->setBold(true);
                    $chartSheet->getStyle($hdr)->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                        ->setVertical(Alignment::VERTICAL_CENTER);
                    $chartSheet->getStyle($hdr)->getBorders()->getAllBorders()
                        ->setBorderStyle(Border::BORDER_THIN);
                }

                /* ---------- Locate GROUP ITEM / OUT QTY columns on the detail sheet ---------- */

                $outIdx   = array_search('OUT QTY', $this->columns);
                $groupIdx = array_search('GROUP ITEM', $this->columns);

                $outCol   = $outIdx   !== false ? Coordinate::stringFromColumnIndex($outIdx + 1)   : null;
                $groupCol = $groupIdx !== false ? Coordinate::stringFromColumnIndex($groupIdx + 1) : null;

                /* ---------- GROUP ITEM per row + OUT QTY per GROUP ITEM (LINUX SAFE) ---------- */

                $rowGroup    = [];
                $groupOutQty = [];

                for ($r = $dataStartRow; $r <= $dataEndRow; $r++) {

                    $g = $groupCol
                        ? trim((string) $sheet->getCell("{$groupCol}{$r}")->getValue())
                        : '';

                    if ($g === '') {
                        $g = $noGroup;
                    }

                    $rowGroup[$r] = $g;

                    $groupOutQty[$g] = ($groupOutQty[$g] ?? 0)
                        + ($outCol ? (float) $sheet->getCell("{$outCol}{$r}")->getValue() : 0);
                }

                $totalInQty = array_sum($groupOutQty);

                /* ---------- RWK QTY per GROUP ITEM / CATEGORY / RWK NAME ---------- */

                $ngNameTotals = [];   // used by "TOTAL RWK BY NAME" sheet (all groups)
                $detail       = [];   // [group][] = ['div' => , 'rwk' => , 'qty' => ]
                $catTotals    = [];   // [group][category] = qty

                for ($i = 5; $i <= $columnCount; $i++) {

                    $colName = $this->columns[$i - 1] ?? '';
                    $upper   = strtoupper(trim($colName));

                    if ($upper === 'OUT QTY' || $upper === 'FGS QTY' || $upper === 'GROUP ITEM') {
                        continue;
                    }

                    $colLetter = Coordinate::stringFromColumnIndex($i);

                    if (preg_match('/^(.*?)_(.*)$/', $colName, $match)) {
                        $divName = strtoupper(str_replace('_', ' ', $match[1]));
                        $rwkName  = strtoupper(str_replace('_', ' ', $match[2]));
                    } else {
                        $divName = '';
                        $rwkName  = $colName;
                    }

                    $perGroup = [];

                    for ($r = $dataStartRow; $r <= $dataEndRow; $r++) {

                        $v = (float) $sheet->getCell("{$colLetter}{$r}")->getValue();

                        if ($v != 0) {
                            $perGroup[$rowGroup[$r]] = ($perGroup[$rowGroup[$r]] ?? 0) + $v;
                        }
                    }

                    foreach ($perGroup as $g => $qty) {

                        if ($qty == 0) {
                            continue;
                        }

                        $rwkNameTotals[$rwkName] = ($rwkNameTotals[$rwkName] ?? 0) + $qty;

                        $detail[$g][] = [
                            'div' => $divName,
                            'rwk'  => $rwkName,
                            'qty' => $qty,
                        ];

                        $catKey = $divName !== '' ? $divName : 'OTHER';
                        $catTotals[$g][$catKey] = ($catTotals[$g][$catKey] ?? 0) + $qty;
                    }
                }

                /* ---------- SORT : GROUP ITEM, CATEGORY, RWK NAME ---------- */

                uksort($detail, function ($a, $b) use ($noGroup) {
                    if ($a === $noGroup && $b !== $noGroup) return 1;
                    if ($b === $noGroup && $a !== $noGroup) return -1;
                    return strnatcasecmp((string) $a, (string) $b);
                });

                foreach ($detail as $g => $items) {
                    usort($items, function ($a, $b) {
                        // blank category last
                        if ($a['div'] === '' && $b['div'] !== '') return 1;
                        if ($b['div'] === '' && $a['div'] !== '') return -1;
                        return strnatcasecmp($a['div'], $b['div'])
                            ?: strnatcasecmp($a['rwk'], $b['rwk']);
                    });
                    $detail[$g] = $items;
                }

                /* ---------- Chart builder (bar = ratio, line = standard) ---------- */

                $makeChart = function (
                    string $name,
                    string $title,
                    string $catRange,
                    string $valLabelCell,
                    string $valRange,
                    string $stdLabelCell,
                    string $stdRange,
                    int $count
                ) use ($ref) {

                    $categories = [
                        new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING,
                            $ref($catRange), null, $count)
                    ];

                    $bar = new DataSeries(
                        DataSeries::TYPE_BARCHART,
                        DataSeries::GROUPING_CLUSTERED,
                        [0],
                        [new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, $ref($valLabelCell), null, 1)],
                        $categories,
                        [new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, $ref($valRange), '0.00%', $count)]
                    );
                    $bar->setPlotDirection(DataSeries::DIRECTION_COL);

                    $stdValues = new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER,
                        $ref($stdRange), '0.00%', $count);
                    $stdValues->setPointMarker('square');

                    $line = new DataSeries(
                        DataSeries::TYPE_LINECHART,
                        DataSeries::GROUPING_STANDARD,
                        [1],
                        [new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, $ref($stdLabelCell), null, 1)],
                        $categories,
                        [$stdValues]
                    );
                    $line->setPlotDirection(DataSeries::DIRECTION_COL);
                    $line->setSmoothLine(false);

                    return new Chart(
                        $name,
                        new Title($title),
                        new Legend(Legend::POSITION_BOTTOM, null, false),
                        new PlotArea(null, [$bar, $line])
                    );
                };

                /* ---------- WRITE BLOCKS PER GROUP ITEM ---------- */

                $row          = 4;
                $nextChartRow = 3;
                $chartNo      = 0;
                $chartHeight  = 18;

                foreach ($detail as $g => $items) {

                    $outQty = $groupOutQty[$g] ?? 0;
                    $ratio  = fn ($q) => $outQty > 0 ? $q / $outQty : 0;
                    $std = $this->standardFor((string) $g);

                    $blockStart = $row;

                    /* ----- Left table : detail by CATEGORY / RWK NAME ----- */

                    $r        = $blockStart;
                    $prevDiv  = null;
                    $divStart = $r;

                    foreach ($items as $it) {

                        if ($it['div'] !== $prevDiv) {

                            if ($prevDiv !== null && $prevDiv !== '' && ($r - 1) > $divStart) {
                                $chartSheet->mergeCells("B{$divStart}:B" . ($r - 1));
                            }

                            $divStart = $r;
                            $prevDiv  = $it['div'];

                            $chartSheet->setCellValue("B{$r}", $it['div']);
                        }

                        $chartSheet->setCellValue("C{$r}", $it['rwk']);
                        $chartSheet->setCellValue("D{$r}", $it['qty']);
                        $chartSheet->setCellValue("E{$r}", $ratio($it['qty']));
                        $chartSheet->setCellValue("F{$r}", $std);

                        $r++;
                    }

                    if ($prevDiv !== null && $prevDiv !== '' && ($r - 1) > $divStart) {
                        $chartSheet->mergeCells("B{$divStart}:B" . ($r - 1));
                    }

                    // GROUP ITEM subtotal row
                    $sub1     = $r;
                    $groupQty = array_sum(array_column($items, 'qty'));

                    $chartSheet->setCellValue("C{$sub1}", 'TOTAL');
                    $chartSheet->setCellValue("D{$sub1}", $groupQty);
                    $chartSheet->setCellValue("E{$sub1}", $ratio($groupQty));
                    $chartSheet->setCellValue("F{$sub1}", $std);

                    // GROUP ITEM cell (merged across the whole block)
                    $chartSheet->setCellValueExplicit(
                        "A{$blockStart}",
                        (string) $g,
                        \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                    );
                    if ($sub1 > $blockStart) {
                        $chartSheet->mergeCells("A{$blockStart}:A{$sub1}");
                    }

                    /* ----- Right table : summary by CATEGORY (same starting row) ----- */

                    $cats = $catTotals[$g] ?? [];
                    arsort($cats);

                    $r2 = $blockStart;

                    foreach ($cats as $catName => $catQty) {
                        $chartSheet->setCellValue("I{$r2}", $catName);
                        $chartSheet->setCellValue("J{$r2}", $catQty);
                        $chartSheet->setCellValue("K{$r2}", $ratio($catQty));
                        $chartSheet->setCellValue("L{$r2}", $std);
                        $r2++;
                    }

                    $sub2 = $r2;

                    $chartSheet->setCellValue("I{$sub2}", 'TOTAL');
                    $chartSheet->setCellValue("J{$sub2}", $groupQty);
                    $chartSheet->setCellValue("K{$sub2}", $ratio($groupQty));
                    $chartSheet->setCellValue("L{$sub2}", $std);

                    $chartSheet->setCellValueExplicit(
                        "H{$blockStart}",
                        (string) $g,
                        \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                    );
                    if ($sub2 > $blockStart) {
                        $chartSheet->mergeCells("H{$blockStart}:H{$sub2}");
                    }

                    /* ----- Styles ----- */

                    $chartSheet->getStyle("D{$blockStart}:D{$sub1}")->getNumberFormat()->setFormatCode($fmtQty);
                    $chartSheet->getStyle("E{$blockStart}:F{$sub1}")->getNumberFormat()->setFormatCode($fmtRatio);
                    $chartSheet->getStyle("J{$blockStart}:J{$sub2}")->getNumberFormat()->setFormatCode($fmtQty);
                    $chartSheet->getStyle("K{$blockStart}:L{$sub2}")->getNumberFormat()->setFormatCode($fmtRatio);

                    $chartSheet->getStyle("B{$sub1}:F{$sub1}")->getFont()->setBold(true);
                    $chartSheet->getStyle("I{$sub2}:L{$sub2}")->getFont()->setBold(true);
                    $chartSheet->getStyle("A{$blockStart}:A{$sub1}")->getFont()->setBold(true);
                    $chartSheet->getStyle("H{$blockStart}:H{$sub2}")->getFont()->setBold(true);

                    $chartSheet->getStyle("A{$blockStart}:F{$sub1}")->getAlignment()
                        ->setVertical(Alignment::VERTICAL_CENTER);
                    $chartSheet->getStyle("H{$blockStart}:L{$sub2}")->getAlignment()
                        ->setVertical(Alignment::VERTICAL_CENTER);

                    $chartSheet->getStyle("A{$blockStart}:F{$sub1}")->getBorders()->getAllBorders()
                        ->setBorderStyle(Border::BORDER_THIN);
                    $chartSheet->getStyle("H{$blockStart}:L{$sub2}")->getBorders()->getAllBorders()
                        ->setBorderStyle(Border::BORDER_THIN);

                    /* ----- Charts for this GROUP ITEM (same row, side by side) ----- */

                    $chartNo++;

                    // align with the block when possible, never overlap the previous pair
                    $chartTop    = max($blockStart, $nextChartRow);
                    $chartBottom = $chartTop + $chartHeight;

                    $count1 = $sub1 - $blockStart + 1;
                    $count2 = $sub2 - $blockStart + 1;

                    $ratioChart = $makeChart(
                        "rwk_chart_{$chartNo}",
                        "RWK RATIO CHART - {$g}",
                        "\$C\${$blockStart}:\$C\${$sub1}",
                        '$E$3',
                        "\$E\${$blockStart}:\$E\${$sub1}",
                        '$F$3',
                        "\$F\${$blockStart}:\$F\${$sub1}",
                        $count1
                    );
                    $ratioChart->setTopLeftPosition("O{$chartTop}");
                    $ratioChart->setBottomRightPosition("W{$chartBottom}");
                    $chartSheet->addChart($ratioChart);

                    $catChart = $makeChart(
                        "rwk_ratio_by_group_chart_{$chartNo}",
                        "RWK RATIO BY {$this->reportGroup} - {$g}",
                        "\$I\${$blockStart}:\$I\${$sub2}",
                        '$K$3',
                        "\$K\${$blockStart}:\$K\${$sub2}",
                        '$L$3',
                        "\$L\${$blockStart}:\$L\${$sub2}",
                        $count2
                    );
                    $catChart->setTopLeftPosition("Y{$chartTop}");
                    $catChart->setBottomRightPosition("AG{$chartBottom}");
                    $chartSheet->addChart($catChart);

                    $nextChartRow = $chartBottom + 2;

                    // one empty row between GROUP ITEM blocks
                    $row = $sub1 + 2;
                }

                /* ---------- GRAND TOTAL (all GROUP ITEMs) ---------- */

                if ($chartNo > 0) {

                    $grandRwkQty   = array_sum($rwkNameTotals);
                    $grandRwkRatio = $totalInQty > 0 ? $grandRwkQty / $totalInQty : 0;

                    $wSum = 0;
                    foreach ($groupOutQty as $g => $q) {
                        $wSum += ($this->standardFor((string) $g) ?? 0) * $q;
                    }
                    $grandStd = $totalInQty > 0 ? $wSum / $totalInQty : null;                    

                    $chartSheet->setCellValue("A{$row}", 'GRAND TOTAL');
                    $chartSheet->mergeCells("A{$row}:C{$row}");
                    $chartSheet->setCellValue("D{$row}", $grandRwkQty);
                    $chartSheet->setCellValue("E{$row}", $grandRwkRatio);
                    $chartSheet->setCellValue("F{$row}", $grandStd);

                    $chartSheet->setCellValue("H{$row}", 'GRAND TOTAL');
                    $chartSheet->mergeCells("H{$row}:I{$row}");
                    $chartSheet->setCellValue("J{$row}", $grandRwkQty);
                    $chartSheet->setCellValue("K{$row}", $grandRwkRatio);
                    $chartSheet->setCellValue("L{$row}", $grandStd);

                    $chartSheet->getStyle("D{$row}")->getNumberFormat()->setFormatCode($fmtQty);
                    $chartSheet->getStyle("E{$row}:F{$row}")->getNumberFormat()->setFormatCode($fmtRatio);
                    $chartSheet->getStyle("J{$row}")->getNumberFormat()->setFormatCode($fmtQty);
                    $chartSheet->getStyle("K{$row}:L{$row}")->getNumberFormat()->setFormatCode($fmtRatio);

                    foreach (["A{$row}:F{$row}", "H{$row}:L{$row}"] as $gt) {
                        $chartSheet->getStyle($gt)->getFont()->setBold(true);
                        $chartSheet->getStyle($gt)->getBorders()->getAllBorders()
                            ->setBorderStyle(Border::BORDER_THIN);
                    }
                }

                /* ---------- Column widths ---------- */

                foreach (['A', 'B', 'C', 'D', 'E', 'F', 'H', 'I', 'J', 'K', 'L'] as $c) {
                    $chartSheet->getColumnDimension($c)->setAutoSize(true);
                }
                $chartSheet->getColumnDimension('G')->setWidth(3);
                $chartSheet->getColumnDimension('M')->setWidth(3);

                $chartSheet->freezePane('A4');

                /*
                |==========================================================================
                | NEW SHEET : TOTAL RWK BY NAME
                | Summary of RWK QTY by RWK NAME only (process is NOT considered)
                |==========================================================================
                */

                $rwkSheetTitle = 'TOTAL RWK BY NAME';

                $rwkSheet = $spreadsheet->createSheet();
                $rwkSheet->setTitle($rwkSheetTitle);

                /* ---------- SHEET TITLE ---------- */

                $rwkSheet->mergeCells('A1:C1');

                $rwkSheet->setCellValue('A1', 'TOTAL RWK BY NAME');

                $rwkSheet->getStyle('A1')->getFont()
                    ->setBold(true)
                    ->setSize(16);

                $rwkSheet->getStyle('A1')->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT)
                    ->setVertical(Alignment::VERTICAL_CENTER);

                /* ---------- HEADER ---------- */

                $rwkSheet->setCellValue('A3', 'RWK NAME');
                $rwkSheet->setCellValue('B3', 'RWK QTY');
                $rwkSheet->setCellValue('C3', 'RWK RATIO');

                $rwkSheet->getStyle('A3:C3')->getFont()->setBold(true);

                $rwkSheet->getStyle('A3:C3')->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                    ->setVertical(Alignment::VERTICAL_CENTER);

                /* ---------- DATA (largest RWK QTY first) ---------- */

                arsort($rwkNameTotals);

                $rwkRow = 4;

                foreach ($rwkNameTotals as $rwkName => $rwkQty) {

                    $rwkSheet->setCellValue("A{$rwkRow}", $rwkName);
                    $rwkSheet->setCellValue("B{$rwkRow}", $rwkQty);
                    $rwkSheet->setCellValue(
                        "C{$rwkRow}",
                        $totalInQty > 0 ? $rwkQty / $totalInQty : 0
                    );

                    $rwkSheet->getStyle("B{$rwkRow}")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0');

                    $rwkSheet->getStyle("C{$rwkRow}")
                        ->getNumberFormat()
                        ->setFormatCode('0.00%');

                    $rwkRow++;
                }

                $rwkLastDataRow = $rwkRow - 1;

                /* ---------- TOTAL ROW + BORDERS ---------- */

                if ($rwkLastDataRow >= 4) {

                    $rwkSheet->setCellValue("A{$rwkRow}", 'TOTAL');
                    $rwkSheet->setCellValue("B{$rwkRow}", "=SUM(B4:B{$rwkLastDataRow})");
                    $rwkSheet->setCellValue("C{$rwkRow}", "=SUM(C4:C{$rwkLastDataRow})");

                    $rwkSheet->getStyle("B{$rwkRow}")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0');

                    $rwkSheet->getStyle("C{$rwkRow}")
                        ->getNumberFormat()
                        ->setFormatCode('0.00%');

                    $rwkSheet->getStyle("A{$rwkRow}:C{$rwkRow}")
                        ->getFont()->setBold(true);

                    $rwkSheet->getStyle("A3:C{$rwkRow}")
                        ->getBorders()
                        ->getAllBorders()
                        ->setBorderStyle(Border::BORDER_THIN);
                }

                /* ---------- AUTO SIZE ---------- */

                $rwkSheet->getColumnDimension('A')->setAutoSize(true);
                $rwkSheet->getColumnDimension('B')->setAutoSize(true);
                $rwkSheet->getColumnDimension('C')->setAutoSize(true);

                if ($rwkRow > 4) {
                    $rwkSheet->getStyle("A4:C" . ($rwkRow - 1))
                        ->getAlignment()
                        ->setVertical(Alignment::VERTICAL_CENTER);
                }

                /* ---------- CHART (only when there is data) ---------- */

                if ($rwkLastDataRow >= 4) {

                    $rwkPointCount = $rwkLastDataRow - 3;

                    $rwkLabels = [
                        new DataSeriesValues(
                            DataSeriesValues::DATASERIES_TYPE_STRING,
                            "'{$rwkSheetTitle}'!\$B\$3",
                            null,
                            1
                        )
                    ];

                    $rwkCategories = [
                        new DataSeriesValues(
                            DataSeriesValues::DATASERIES_TYPE_STRING,
                            "'{$rwkSheetTitle}'!\$A\$4:\$A\${$rwkLastDataRow}",
                            null,
                            $rwkPointCount
                        )
                    ];

                    $rwkValues = [
                        new DataSeriesValues(
                            DataSeriesValues::DATASERIES_TYPE_NUMBER,
                            "'{$rwkSheetTitle}'!\$B\$4:\$B\${$rwkLastDataRow}",
                            null,
                            $rwkPointCount
                        )
                    ];

                    $rwkSeries = new DataSeries(
                        DataSeries::TYPE_BARCHART,
                        DataSeries::GROUPING_CLUSTERED,
                        range(0, count($rwkValues) - 1),
                        $rwkLabels,
                        $rwkCategories,
                        $rwkValues
                    );

                    $rwkSeries->setPlotDirection(DataSeries::DIRECTION_COL);

                    $rwkChart = new Chart(
                        'rwk_total_by_name_chart',
                        new Title('TOTAL RWK QTY BY RWK NAME'),
                        new Legend(Legend::POSITION_RIGHT, null, false),
                        new PlotArea(null, [$rwkSeries])
                    );

                    $rwkChart->setTopLeftPosition('E2');
                    $rwkChart->setBottomRightPosition('O20');

                    $rwkSheet->addChart($rwkChart);

                    /* ---------- RWK RATIO CHART (below the QTY chart) ---------- */

                    $ratioLabels = [
                        new DataSeriesValues(
                            DataSeriesValues::DATASERIES_TYPE_STRING,
                            "'{$rwkSheetTitle}'!\$C\$3",
                            null,
                            1
                        )
                    ];

                    $ratioCategories = [
                        new DataSeriesValues(
                            DataSeriesValues::DATASERIES_TYPE_STRING,
                            "'{$rwkSheetTitle}'!\$A\$4:\$A\${$rwkLastDataRow}",
                            null,
                            $rwkPointCount
                        )
                    ];

                    $ratioValues = [
                        new DataSeriesValues(
                            DataSeriesValues::DATASERIES_TYPE_NUMBER,
                            "'{$rwkSheetTitle}'!\$C\$4:\$C\${$rwkLastDataRow}",
                            '0.00%',
                            $rwkPointCount
                        )
                    ];

                    $ratioSeries = new DataSeries(
                        DataSeries::TYPE_BARCHART,
                        DataSeries::GROUPING_CLUSTERED,
                        range(0, count($ratioValues) - 1),
                        $ratioLabels,
                        $ratioCategories,
                        $ratioValues
                    );

                    $ratioSeries->setPlotDirection(DataSeries::DIRECTION_COL);

                    $ratioChart = new Chart(
                        'rwk_total_by_name_ratio_chart',
                        new Title('RWK RATIO CHART'),
                        new Legend(Legend::POSITION_RIGHT, null, false),
                        new PlotArea(null, [$ratioSeries])
                    );

                    $ratioChart->setTopLeftPosition('E22');
                    $ratioChart->setBottomRightPosition('O40');

                    $rwkSheet->addChart($ratioChart);
                }


                /* ---------- FREEZE ---------- */

                $sheet->freezePane('A5');
            }
        ];
    }

    public function charts()
    {
        return [];
    }
}