<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DivOutputReportExcel implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles, WithEvents, WithTitle
{
    public function __construct(
        protected Collection $records,
        protected array $columns,          // ['field' => 'HEADING', ...]
        protected array $filters = [],     // ['Division' => 'ASSY', 'Part No' => null, ...]
        protected string $reportTitle = 'DIVISION OUTPUT REPORT',
    ) {}

    /* ---------------------------------
       LAYOUT HELPERS
    --------------------------------- */

    // Rows above the column header: title, printed, filters, blank
    protected function topRows(): array
    {
        $rows = [
            [$this->reportTitle],
            ['Printed', ': ' . now()->format('Y-m-d H:i')],
        ];

        foreach ($this->filters as $label => $value) {
            $rows[] = [$label, ': ' . (filled($value) ? $value : 'All')];
        }

        $rows[] = []; // blank spacer row

        return $rows;
    }

    protected function headerRow(): int
    {
        return count($this->topRows()) + 1;
    }

    protected function lastColumn(): string
    {
        return Coordinate::stringFromColumnIndex(count($this->columns));
    }

    /* ---------------------------------
       DATA
    --------------------------------- */
    public function title(): string
    {
        return 'Division Output';
    }

    public function headings(): array
    {
        // Multi-row headings: top block + column header row
        return array_merge($this->topRows(), [array_values($this->columns)]);
    }

    public function collection(): Collection
    {
        $fields = array_keys($this->columns);

        $rows = $this->records->map(
            fn ($r) => collect($fields)->map(fn ($f) => $r->{$f})->all()
        );

        // Grand total row for output qty
        $total = $this->records->sum(fn ($r) => (float) $r->out_qty_pcs);
        $totalRow = array_fill(0, count($fields), null);
        $totalRow[0] = 'TOTAL';
        $totalRow[array_search('out_qty_pcs', $fields)] = $total;

        return $rows->push($totalRow);
    }

    /* ---------------------------------
       STYLING
    --------------------------------- */
    public function styles(Worksheet $sheet): array
    {
        $styles = [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            $this->headerRow() => ['font' => ['bold' => true]],
            $sheet->getHighestRow() => ['font' => ['bold' => true]],
        ];

        // Bold filter labels (column A, rows 2 .. before blank row)
        for ($r = 2; $r <= $this->headerRow() - 2; $r++) {
            $styles["A{$r}"] = ['font' => ['bold' => true]];
        }

        return $styles;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet     = $event->sheet->getDelegate();
                $lastCol   = $this->lastColumn();
                $headerRow = $this->headerRow();
                $lastRow   = $sheet->getHighestRow();

                // Title merged across the table width
                $sheet->mergeCells("A1:{$lastCol}1");

                // Column header: fill colour
                $sheet->getStyle("A{$headerRow}:{$lastCol}{$headerRow}")
                    ->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFE5E7EB');

                // Borders on the table (header .. total)
                $sheet->getStyle("A{$headerRow}:{$lastCol}{$lastRow}")
                    ->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                // Total row: merge label cells, light fill
                $qtyIndex = array_search('out_qty_pcs', array_keys($this->columns)) + 1;
                if ($qtyIndex > 2) {
                    $beforeQty = Coordinate::stringFromColumnIndex($qtyIndex - 1);
                    $sheet->mergeCells("A{$lastRow}:{$beforeQty}{$lastRow}");
                }
                $sheet->getStyle("A{$lastRow}:{$lastCol}{$lastRow}")
                    ->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFF3F4F6');

                // Thousand separator on qty column
                $qtyCol = Coordinate::stringFromColumnIndex($qtyIndex);
                $sheet->getStyle("{$qtyCol}" . ($headerRow + 1) . ":{$qtyCol}{$lastRow}")
                    ->getNumberFormat()->setFormatCode('#,##0');

                // Freeze panes below the column header
                $sheet->freezePane('A' . ($headerRow + 1));
            },
        ];
    }
}
