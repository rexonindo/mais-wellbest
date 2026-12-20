<?php

namespace App\Filament\Pages;

use App\Filament\Resources\FBasePageResource;
use App\Models\RWKDetailPivot;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class RWKDetailPivotReport extends FBasePageResource implements HasTable
{
    use Tables\Concerns\InteractsWithTable;

    protected static ?string $navigationGroup = 'Reports';
    protected static ?string $navigationLabel = 'Rework Detail By Group';
    protected static ?string $navigationIcon = 'heroicon-o-wrench-screwdriver';
    protected static ?string $title = 'Rework Detail By Group';
    protected static ?int $navigationSort = 10;
    protected static ?string $slug = 'rwk-detail-pivot-report';    
    protected static string $view = 'filament.pages.rwk-detail-pivot-report';

    // Values currently selected in the dropdowns (not yet applied)
    public string $reportGroup = 'CATEGORY';
    public string $reportType = 'CUTTING';

    // Values that were applied when OK was last clicked (drive the table)
    public string $appliedCategory = 'CATEGORY';
    public string $appliedType = 'CUTTING';
    public array $appliedFilters = [];
    public bool $reportApplied = false;

    protected array $dynamicColumns = [];

    /* -------------------------------------------------
       OK BUTTON
    ------------------------------------------------- */
    public function applyReport(): void
    {
        $this->appliedCategory = $this->reportGroup;
        $this->appliedType     = $this->reportType;
        $this->appliedFilters  = $this->getTableFiltersForm()?->getState() ?? [];
        $this->reportApplied   = true;

        $this->dynamicColumns = [];

        $this->resetTable();
    }

    protected function getStoredProcedureName(): string
    {
        // Uses the APPLIED values, not the live dropdown values
        return match ([$this->appliedCategory, $this->appliedType]) {
            ['CATEGORY', 'WAREHOUSE'] => 'rwk_detail_0st_pivot_by_category',
            ['DIVISION', 'WAREHOUSE'] => 'rwk_detail_0st_pivot_by_division',
            ['PROCESS',  'WAREHOUSE'] => 'rwk_detail_0st_pivot_by_process',            
            ['CATEGORY', 'CUTTING'] => 'rwk_detail_1st_pivot_by_category',
            ['DIVISION', 'CUTTING'] => 'rwk_detail_1st_pivot_by_division',
            ['PROCESS',  'CUTTING'] => 'rwk_detail_1st_pivot_by_process',
            ['CATEGORY', 'TEST']    => 'rwk_detail_2nd_pivot_by_category',
            ['DIVISION', 'TEST']    => 'rwk_detail_2nd_pivot_by_division',
            ['PROCESS',  'TEST']    => 'rwk_detail_2nd_pivot_by_process',
            default                 => 'rwk_detail_1st_pivot_by_category',
        };
    }

    protected function loadDynamicColumns(): void
    {
        if (! empty($this->dynamicColumns)) {
            return;
        }

        $procedure = $this->getStoredProcedureName();

        $rows = DB::select(
            "CALL {$procedure}(NULL, NULL, NULL, NULL, NULL)"
        );

        if (! empty($rows)) {
            $this->dynamicColumns = array_keys((array) $rows[0]);
        }
    }

    /* -------------------------------------------------
       TABLE
    ------------------------------------------------- */
    public function table(Table $table): Table
    {
        $this->loadDynamicColumns();

        return $table
            ->query(fn () => RWKDetailPivot::query()->whereRaw('1 = 0'))

            ->columns(
                collect($this->dynamicColumns)->map(function ($col) {

                    if (in_array($col, ['WO NO', 'PART NO', 'GROUP ITEM'])) {
                        return Tables\Columns\TextColumn::make($col)
                            ->label(strtoupper(str_replace('_', ' ', $col)))
                            ->wrap()
                            ->alignLeft()
                            ->toggleable()
                            ->extraAttributes([
                                'class' => 'text-left',
                                'style' => 'min-width:140px; white-space:nowrap;',
                            ]);
                    }

                    return Tables\Columns\TextColumn::make($col)
                        ->label(strtoupper(str_replace('_', ' ', $col)))
                        ->extraAttributes([
                            'class' => 'text-right',
                            'style' => 'min-width:100px; max-width:320px;',
                        ])
                        ->toggleable();
                })->toArray()
            )
            ->filters($this->getTableFilters())
            ->paginated(false)
            ->actions([])
            ->bulkActions([])
            ->headerActions([
                Tables\Actions\Action::make('export_excel')
                    ->button()
                    ->label('Export Excel')
                    ->color('success')
                    ->action(fn () => $this->exportExcel()),
            ]);
    }

    /* -------------------------------------------------
       STORED PROCEDURE EXECUTION (ONLY HERE)
    ------------------------------------------------- */
    public function getTableRecords(): EloquentCollection
    {
        if (! $this->reportApplied) {
            return new EloquentCollection();
        }

        $filters = $this->tableFilters ?? [];   // live state, not appliedFilters

        $woNo     = $filters['wo_no']['value'] ?? null;
        $itemCode = $filters['itm_cd']['value'] ?? null;

        $itmGrp = $filters['itm_grp']['values'] ?? [];
        $itmGrp = ! empty($itmGrp) ? implode(',', $itmGrp) : null;

        $endDate1 = $filters['end_date']['end_date_1'] ?? null;
        $endDate2 = $filters['end_date']['end_date_2'] ?? null;

        $procedure = $this->getStoredProcedureName();

        $rows = DB::select(
            "CALL {$procedure}(?, ?, ?, ?, ?)",
            [$woNo, $itemCode, $itmGrp, $endDate1, $endDate2]
        );

        return new EloquentCollection(
            collect($rows)->map(fn ($row) =>
                new class((array) $row) extends Model {
                    protected $guarded = [];
                    public $timestamps = false;
                }
            )
        );
    }

    /* -------------------------------------------------
       UNIQUE ROW KEY
    ------------------------------------------------- */
    public function getTableRecordKey($record): string
    {
        return spl_object_hash($record);
    }

    /* -------------------------------------------------
       FILTERS (unchanged)
    ------------------------------------------------- */
    protected function getTableFilters(): array
    {
        return [
            SelectFilter::make('wo_no')
                ->label('Work Order')
                ->options(
                    DB::table('wo_tbl')
                        ->orderBy('wo_no')
                        ->pluck('wo_no', 'wo_no')
                        ->toArray()
                )
                ->searchable(),

            SelectFilter::make('itm_cd')
                ->label('Part No')
                ->options(
                    DB::table('itm_tbl')
                        ->orderBy('itm_cd')
                        ->pluck('itm_cd', 'itm_cd')
                        ->toArray()
                )
                ->searchable(),

            SelectFilter::make('itm_grp')
                ->label('Item Group')
                ->multiple()
                ->options(
                    DB::table('itmgrp_tbl')
                        ->whereNotNull('itm_grp')
                        ->where('itm_grp', '<>', '')
                        ->distinct()
                        ->orderBy('itm_grp')
                        ->pluck('itm_grp', 'itm_grp')
                        ->toArray()
                )
                ->searchable(),

            Filter::make('end_date')
                ->form([
                    DatePicker::make('end_date_1')->label('End Date From'),
                    DatePicker::make('end_date_2')->label('End Date To'),
                ])
                ->indicateUsing(function (array $data): array {
                    $indicators = [];

                    if ($data['end_date_1'] ?? null) {
                        $indicators[] = 'End Date From ' . $data['end_date_1'];
                    }

                    if ($data['end_date_2'] ?? null) {
                        $indicators[] = 'End Date To ' . $data['end_date_2'];
                    }

                    return $indicators;
                }),
        ];
    }

    protected function exportExcel()
    {
        $records     = $this->getTableRecords();
        $reportGroup = strtoupper($this->appliedCategory);
        $reportType  = strtoupper($this->appliedType);
        $reportTitle = 'REWORK DETAIL GROUP BY ' . $reportGroup . ' - Start From Process : ' . $reportType;

        // Same source the table uses (live filter state)
        $filters  = $this->tableFilters ?? [];
        $dateFrom = $filters['end_date']['end_date_1'] ?? null;
        $dateTo   = $filters['end_date']['end_date_2'] ?? null;

        $filename = 'RWKDetailByGroup_'
            . $reportGroup . '_'
            . $reportType . '_'
            . now()->format('Ymd_His')
            . '.xlsx';

        return Excel::download(
            new \App\Exports\RWKDetailPivotReportExcel(
                $records,
                $reportTitle,
                $reportGroup,
                $dateFrom,
                $dateTo
            ),
            $filename,
            \Maatwebsite\Excel\Excel::XLSX,
            ['charts' => true]
        );
    }   

    protected function exportPdf()
    {
        $records        = $this->getTableRecords();
        $reportGroup = strtoupper($this->appliedCategory);
        $reportType     = strtoupper($this->appliedType);
        $filename       = 'RWKDetailByGroup_'
            . $reportGroup . '_'
            . $reportType . '_'
            . now()->format('Ymd_His')
            . '.pdf';

        $pdf = Pdf::loadView('pdf.rwk-detail-pivot-report', [
            'data'           => $records,
            'reportGroup' => $reportGroup,
            'reportType'     => $reportType,
        ])->setPaper('a3', 'landscape');

        return response()->streamDownload(
            fn () => print($pdf->output()),
            $filename
        );
    }
}