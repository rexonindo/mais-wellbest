<?php

namespace App\Filament\Pages;

use App\Exports\DivOutputReportExcel;
use App\Filament\Resources\FBasePageResource;
use App\Models\WorkOrder;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Forms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class DivOutputReport extends FBasePageResource implements HasTable, HasForms
{
    use Tables\Concerns\InteractsWithTable;
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationGroup = 'Reports';
    protected static ?string $navigationLabel = 'Division Output Report';
    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';
    protected static ?string $title = 'Division Output Report';
    protected static ?int $navigationSort = 6;
    protected static ?string $slug = 'div-output-report';
    protected static string $view = 'filament.pages.div-output-report';

    /* ---------------------------------
       COLUMNS (from output_division_view)
    --------------------------------- */
    protected const COLUMNS = [
        'division'    => 'DIVISION',
        'end_time'    => 'END TIME',
        'itm_cd'      => 'PART NO',
        'proc_cd'     => 'PROCESS CODE',
        'proc_nm'     => 'PROCESS NAME',
        'out_qty_pcs' => 'OUTPUT QTY (PCS)',
    ];

    /* ---------------------------------
       FORM STATE
    --------------------------------- */
    public ?string $division = null;
    public ?string $itm_cd = null;
    public ?string $date_from = null;
    public ?string $date_to = null;

    /* ---------------------------------
       FORM (FILTER UI)
    --------------------------------- */
    protected function getFormSchema(): array
    {
        return [
            Forms\Components\Grid::make(4)->schema([

                Forms\Components\Select::make('division')
                    ->label('Division')
                    ->options(
                        DB::table('proc_tbl')
                            ->whereNotNull('division')
                            ->groupBy('division')
                            ->orderBy('division')
                            ->pluck('division', 'division')
                    )
                    ->searchable(),

                Forms\Components\Select::make('itm_cd')
                    ->label('Part No')
                    ->options(
                        DB::table('itm_tbl')
                            ->orderBy('itm_cd')
                            ->pluck('itm_cd', 'itm_cd')
                    )
                    ->searchable(),

                Forms\Components\DatePicker::make('date_from')
                    ->label('End Date From'),

                Forms\Components\DatePicker::make('date_to')
                    ->label('End Date To'),
            ]),
        ];
    }

    protected function getFormStatePath(): string
    {
        return '';
    }

    protected function hasFilter(): bool
    {
        return filled($this->division)
            || filled($this->itm_cd)
            || filled($this->date_from)
            || filled($this->date_to);
    }

    /* ---------------------------------
       TABLE
    --------------------------------- */
    public function table(Table $table): Table
    {
        return $table
            ->headerActions([
                Tables\Actions\Action::make('search')
                    ->label('Search')
                    ->button()
                    ->action(fn () => $this->resetTable()),

                Tables\Actions\Action::make('exportExcel')
                    ->label('Export Excel')
                    ->color('success')
                    ->action('exportExcel'),

                Tables\Actions\Action::make('exportPdf')
                    ->label('Export PDF')
                    ->color('danger')
                    ->action('exportPdf'),
            ])
            // Dummy query; real rows come from getTableRecords()
            ->query(fn () => WorkOrder::query()->whereRaw('1=0'))
            ->columns([
                Tables\Columns\TextColumn::make('division')
                    ->label(self::COLUMNS['division'])
                    ->toggleable(),

                Tables\Columns\TextColumn::make('end_time')
                    ->label(self::COLUMNS['end_time'])
                    ->dateTime('Y-m-d H:i')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('itm_cd')
                    ->label(self::COLUMNS['itm_cd'])
                    ->toggleable(),

                Tables\Columns\TextColumn::make('proc_cd')
                    ->label(self::COLUMNS['proc_cd'])
                    ->toggleable(),

                Tables\Columns\TextColumn::make('proc_nm')
                    ->label(self::COLUMNS['proc_nm'])
                    ->toggleable(),

                Tables\Columns\TextColumn::make('out_qty_pcs')
                    ->label(self::COLUMNS['out_qty_pcs'])
                    ->numeric()
                    ->alignEnd()
                    ->toggleable(),
            ])
            ->paginated(false)
            ->emptyStateHeading('No data')
            ->emptyStateDescription('Please select filter');
    }

    /* ---------------------------------
       DATA
    --------------------------------- */
    protected function fetchRows()
    {
        return DB::table('output_division_view')
            ->select(array_keys(self::COLUMNS))
            ->when($this->division, fn ($q, $v) => $q->where('division', $v))
            ->when($this->itm_cd, fn ($q, $v) => $q->where('itm_cd', $v))
            ->when($this->date_from, fn ($q, $v) => $q->where('end_time', '>=', $v . ' 00:00:00'))
            ->when($this->date_to, fn ($q, $v) => $q->where('end_time', '<=', $v . ' 23:59:59'))
            ->orderBy('end_time')
            ->orderBy('division')
            ->orderBy('itm_cd')
            ->orderBy('proc_cd')
            ->get();
    }

    public function getTableRecordKey($record): string
    {
        return md5(json_encode($record->getAttributes()));
    }

    public function getTableRecords(): EloquentCollection
    {
        if (! $this->hasFilter()) {
            return new EloquentCollection([]);
        }

        return new EloquentCollection(
            $this->fetchRows()->map(function ($row) {
                $model = new class extends Model {
                    protected $guarded = [];
                    public $timestamps = false;
                };

                $model->forceFill((array) $row);

                return $model;
            })
        );
    }

    /* ---------------------------------
       EXPORT
    --------------------------------- */
    public function exportExcel()
    {
        $records = $this->getTableRecords();

        if ($records->isEmpty()) {
            return;
        }

        return Excel::download(
            new DivOutputReportExcel($records, self::COLUMNS, [
                'Division'  => $this->division,
                'Part No'   => $this->itm_cd,
                'Date From' => $this->date_from,
                'Date To'   => $this->date_to,
            ]),
            'DivisionOutput_' . now()->format('Ymd_His') . '.xlsx'
        );
    }

    public function exportPdf()
    {
        $records = $this->getTableRecords();

        if ($records->isEmpty()) {
            return;
        }

        $pdf = Pdf::loadView('pdf.div-output-report', [
            'data'    => $records,
            'columns' => self::COLUMNS,
            'filters' => [
                'Division'  => $this->division,
                'Part No'   => $this->itm_cd,
                'Date From' => $this->date_from,
                'Date To'   => $this->date_to,
            ],
        ])->setPaper('a4', 'landscape');

        return response()->streamDownload(
            fn () => print($pdf->output()),
            'DivisionOutput_' . now()->format('Ymd_His') . '.pdf'
        );
    }
}