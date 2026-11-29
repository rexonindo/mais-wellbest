<?php

namespace App\Filament\Pages;

use Carbon\Carbon;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;

class CompanyDashboard extends Page
{
    protected static ?string $title = 'Dashboard';
    protected static bool $shouldShowTitle = false;
    protected static ?string $navigationLabel = 'Dashboard';
    protected static string $view = 'filament.pages.company-dashboard';
    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-line';
    protected static ?string $slug = '/company-dashboard';
    protected static bool $shouldRegisterNavigation = true;
    protected static ?int $navigationSort = 2;

    /** Processes that are not production output (e.g. incoming material warehouse). */
    private const EXCLUDED_PROCESSES = ['P000'];

    /** NG rate (%) above which a row is highlighted red. */
    private const NG_ALERT_PCT = 1.0;

    /** Property/chart suffix => PCB group passed to the stored procedures ('' = ALL). */
    private const NG_GROUPS = [
        ''    => '',
        'DS'  => 'DOUBLE SIDE',
        'DSH' => 'DOUBLE SIDE HASL',
        'SSC' => 'SINGLE SIDE CARBON',
        'SSR' => 'SINGLE SIDE REGULAR',
        'OTH' => 'OTHER',
    ];

    public static function shouldRegisterNavigation(): bool
    {
        return ! (auth()->user()?->hasRole('dashboard') ?? false);
    }

    public static function canAccess(): bool
    {
        return ! (auth()->user()?->hasRole('dashboard') ?? false);
    }

    public function getTitle(): string
    {
        return '';
    }

    // ---- Summary cards ----
    public $ttlProductSINGLE;
    public $ttlMachineSINGLE;
    public $ttlPlanQtySINGLE;
    public $ttlInQtySINGLE;
    public $ttlOutQtySINGLE;
    public $ttlWIPQtySINGLE;
    public $ttlOSQtySINGLE;

    public $ttlProductDOUBLE;
    public $ttlMachineDOUBLE;
    public $ttlPlanQtyDOUBLE;
    public $ttlInQtyDOUBLE;
    public $ttlOutQtyDOUBLE;
    public $ttlWIPQtyDOUBLE;
    public $ttlOSQtyDOUBLE;

    public $ttlProductOTHER;
    public $ttlMachineOTHER;
    public $ttlPlanQtyOTHER;
    public $ttlInQtyOTHER;
    public $ttlOutQtyOTHER;
    public $ttlWIPQtyOTHER;
    public $ttlOSQtyOTHER;

    public $ttlPlanQtyWO;
    public $ttlInQtyWO;
    public $ttlOutQtyWO;
    public $ttlOSQtyWO;
    public $ttlNotInQtyWO;

    // ---- Filters ----
    public $dateFrom;
    public $dateTo;
    public $itemFilter = '';
    public $customerFilter = '';

    // ---- Data for the view ----
    public array $kpi = [];
    public array $charts = [];
    public array $itemRows = [];
    public array $processRows = [];
    public array $customerRows = [];
    public array $itemOptions = [];
    public array $customerOptions = [];
    public array $groupRows = [];

    public array $ngCatRows = [];
    public array $ngCatRowsDS = [];
    public array $ngCatRowsDSH = [];
    public array $ngCatRowsSSC = [];
    public array $ngCatRowsSSR = [];
    public array $ngCatRowsOTH = [];

    public array $ngCatSumRows = [];
    public array $ngCatSumRowsDS = [];
    public array $ngCatSumRowsDSH = [];
    public array $ngCatSumRowsSSC = [];
    public array $ngCatSumRowsSSR = [];
    public array $ngCatSumRowsOTH = [];

    public array $rwkCatRows = [];
    public array $rwkCatRowsDS = [];
    public array $rwkCatRowsDSH = [];
    public array $rwkCatRowsSSC = [];
    public array $rwkCatRowsSSR = [];
    public array $rwkCatRowsOTH = [];

    public array $rwkCatSumRows = [];
    public array $rwkCatSumRowsDS = [];
    public array $rwkCatSumRowsDSH = [];
    public array $rwkCatSumRowsSSC = [];
    public array $rwkCatSumRowsSSR = [];
    public array $rwkCatSumRowsOTH = [];

    public function mount(): void
    {
        // --- Filters ---
        $this->dateTo   = now()->toDateString();
        $this->dateFrom = now()->subDays(29)->toDateString();

        $this->itemOptions = DB::table('prod_yield_view')
            ->distinct()
            ->orderBy('itm_cd')
            ->pluck('itm_cd')
            ->map(fn ($c) => ['code' => $c, 'name' => $c])
            ->all();

        $this->customerOptions = DB::table('prod_yield_view')
            ->selectRaw("DISTINCT COALESCE(NULLIF(TRIM(cust_nm), ''), 'Unassigned') as cust")
            ->orderBy('cust')
            ->pluck('cust')
            ->all();

        $this->loadData();   // loads the surface cards and WO cards too
    }

    public function setRange(int $days): void
    {
        $this->dateTo   = now()->toDateString();
        $this->dateFrom = now()->subDays($days - 1)->toDateString();
        $this->refreshDashboard();
    }

    public function updated($property): void
    {
        if (in_array($property, ['dateFrom', 'dateTo', 'itemFilter', 'customerFilter'], true)) {
            $this->refreshDashboard();
        }
    }

    private function refreshDashboard(): void
    {
        $this->loadData();
        $this->dispatch('dashboard-updated', charts: $this->charts);
    }

    // =====================================================================
    // Stored procedure helpers
    // =====================================================================

    /** CALL a procedure with as many placeholders as there are arguments. */
    private function callProc(string $proc, array $args): array
    {
        $placeholders = implode(', ', array_fill(0, count($args), '?'));
        return DB::select("CALL {$proc}({$placeholders})", $args);
    }

    /** Detail rows: one row per defect name. $prefix = 'ng' or 'rwk'. */
    private function catDetail(string $proc, string $prefix, array $args): array
    {
        return collect($this->callProc($proc, $args))
            ->map(fn ($r) => [
                'cat'   => (string) $r->{"{$prefix}_cat"},
                'name'  => (string) $r->{"{$prefix}_nm"},
                'qty'   => (int) $r->{"{$prefix}_qty"},
                'ratio' => round(((float) ($r->{"{$prefix}_ratio"} ?? 0)) * 100, 2),
                'std'   => round(((float) ($r->{"{$prefix}_std"} ?? 0)) * 100, 2),
            ])->all();
    }

    /** Summary rows: one row per category. $prefix = 'ng' or 'rwk'. */
    private function catSum(string $proc, string $prefix, array $args): array
    {
        return collect($this->callProc($proc, $args))
            ->map(fn ($r) => [
                'cat'   => (string) $r->{"{$prefix}_cat"},
                'qty'   => (int) $r->{"{$prefix}_qty"},
                'ratio' => round(((float) ($r->{"{$prefix}_ratio"} ?? 0)) * 100, 2),
                'std'   => round(((float) ($r->{"{$prefix}_std"} ?? 0)) * 100, 2),
            ])->sortByDesc('qty')->values()->all();
    }

    private function detailChart(array $rows): array
    {
        $c = collect($rows);
        return [
            'labels' => $c->pluck('name')->all(),
            'cats'   => $c->pluck('cat')->all(),
            'qty'    => $c->pluck('qty')->all(),
            'ratio'  => $c->pluck('ratio')->all(),
            'std'    => $c->pluck('std')->all(),
        ];
    }

    private function sumChart(array $rows): array
    {
        $c = collect($rows);
        return [
            'labels' => $c->pluck('cat')->all(),
            'qty'    => $c->pluck('qty')->all(),
            'ratio'  => $c->pluck('ratio')->all(),
            'std'    => $c->pluck('std')->all(),
        ];
    }

    private function loadSurfaceCards(array $args): void
    {
        $rows = collect($this->callProc('production_total_grp_dash', $args))
            ->keyBy('itm_grp_surface');

        foreach (['SINGLE', 'DOUBLE', 'OTHER'] as $surface) {
            $r = $rows[$surface] ?? null;

            $this->{'ttlProduct' . $surface} = $r->ttl_product ?? 0;
            $this->{'ttlMachine' . $surface} = $r->ttl_machine ?? 0;
            $this->{'ttlPlanQty' . $surface} = $r->ttl_plan_qty ?? 0;
            $this->{'ttlInQty' . $surface}   = $r->ttl_in_qty ?? 0;
            $this->{'ttlOutQty' . $surface}  = $r->ttl_out_qty ?? 0;
            $this->{'ttlWIPQty' . $surface}  = $r->ttl_wip_qty ?? 0;
            $this->{'ttlOSQty' . $surface}   = $r->ttl_os_qty ?? 0;
        }
    }
    
    private function loadWoCards(array $args): void
    {
        $wo = $this->callProc('wo_total_qty_dash', $args)[0] ?? null;

        $this->ttlPlanQtyWO  = $wo->ttl_plan_qty ?? 0;
        $this->ttlInQtyWO    = $wo->ttl_in_qty ?? 0;
        $this->ttlOutQtyWO   = $wo->ttl_out_qty ?? 0;
        $this->ttlOSQtyWO    = $wo->ttl_os_qty ?? 0;
        $this->ttlNotInQtyWO = $wo->ttl_notin_qty ?? 0;
    }

    // =====================================================================
    // Main data load
    // =====================================================================

    private function loadData(): void
    {
        $from = Carbon::parse($this->dateFrom)->startOfDay();
        $to   = Carbon::parse($this->dateTo)->endOfDay();
        if ($to->lt($from)) {
            [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
        }

        $query = DB::table('prod_yield_view')
            ->select(
                DB::raw('DATE(end_time) as d'),
                'itm_cd',
                DB::raw("COALESCE(NULLIF(TRIM(itm_grp), ''), 'Unassigned') as grp"),
                DB::raw("COALESCE(NULLIF(TRIM(cust_nm), ''), 'Unassigned') as cust"),
                'proc_cd',
                'seq_no',
                DB::raw('MAX(TRIM(proc_nm)) as proc_nm'),
                DB::raw("MAX(COALESCE(NULLIF(TRIM(division), ''), 'Unassigned')) as division"),
                DB::raw('SUM(in_qty_pcs) as in_qty'),
                DB::raw('SUM(out_qty_pcs) as out_qty'),
                DB::raw('SUM(ng_qty_pcs) as ng_qty'),
                DB::raw('SUM(rwk_qty_pcs) as rwk_qty')
            )
            ->whereBetween('end_time', [$from, $to])
            ->whereNotIn('proc_cd', self::EXCLUDED_PROCESSES)
            ->groupBy(DB::raw('DATE(end_time)'), 'itm_cd', 'cust', 'grp', 'proc_cd', 'seq_no');

        if ($this->itemFilter !== '' && $this->itemFilter !== null) {
            $query->where('itm_cd', $this->itemFilter);
        }

        if ($this->customerFilter !== '' && $this->customerFilter !== null) {
            $query->whereRaw("COALESCE(NULLIF(TRIM(cust_nm), ''), 'Unassigned') = ?", [$this->customerFilter]);
        }

        $rows = $query->get();

        // Factory output = out qty of the LAST process (highest seq_no) each product reached
        // (summing every process would count the same pieces many times).
        $finalSeq  = $rows->groupBy('itm_cd')->map(fn ($g) => $g->max(fn ($r) => (int) $r->seq_no));
        $isFinal   = fn ($r) => (int) $r->seq_no === $finalSeq[$r->itm_cd];
        $finalRows = $rows->filter($isFinal);

        $totalOut = (int) $finalRows->sum('out_qty');
        $totalNg  = (int) $rows->sum('ng_qty');
        $totalIn  = (int) $rows->sum('in_qty');

        // ----- Daily trend -----
        $labels = $outByDay = $ngByDay = $ngRateByDay = $rwkRateByDay = [];
        $finalByDay = $finalRows->groupBy('d');
        $allByDay   = $rows->groupBy('d');
        $cursor     = $from->copy();
        $activeDays = 0;

        while ($cursor->lte($to)) {
            $key = $cursor->toDateString();
            $day = $allByDay[$key] ?? collect();
            $out = (int) ($finalByDay[$key] ?? collect())->sum('out_qty');
            $ng  = (int) $day->sum('ng_qty');
            $in  = (int) $day->sum('in_qty');
            $rwk = (int) $day->sum('rwk_qty');

            if ($out > 0) {
                $activeDays++;
            }

            $labels[]       = $cursor->format('d M');
            $outByDay[]     = $out;
            $ngByDay[]      = $ng;
            $ngRateByDay[]  = $in > 0 ? round($ng / $in * 100, 2) : 0;
            $rwkRateByDay[] = $in > 0 ? round($rwk / $in * 100, 2) : 0;
            $cursor->addDay();
        }

        // ----- Per item -----
        $this->itemRows = $rows->groupBy('itm_cd')->map(function ($g, $code) use ($isFinal) {
            $finalG = $g->filter($isFinal);
            $in = (int) $g->sum('in_qty');
            $ng = (int) $g->sum('ng_qty');
            return [
                'code'    => $code,
                'name'    => $code,
                'final'   => $finalG->first()->proc_nm ?? '-',
                'output'  => (int) $finalG->sum('out_qty'),
                'ng'      => $ng,
                'ng_rate' => $in > 0 ? round($ng / $in * 100, 2) : 0,
            ];
        })->sortByDesc('output')->values()->all();

        $ngItems = collect($this->itemRows)->where('ng', '>', 0)->values();

        $this->kpi = [
            'output'    => $totalOut,
            'avg_daily' => $activeDays > 0 ? (int) round($totalOut / $activeDays) : 0,
            'ng'        => $totalNg,
            'ng_rate'   => $totalIn > 0 ? round($totalNg / $totalIn * 100, 2) : 0,
            'items'     => count($this->itemRows),
            'alert_pct' => self::NG_ALERT_PCT,
        ];

        // ----- Per process -----

        // ----- Output by division (stacked by part number) -----
        // Division output = out qty at the LAST process each part reached inside that division
        $divItem = $rows->groupBy(fn ($r) => $r->division . '|' . $r->itm_cd)
            ->map(function ($g) {
                $last = $g->max(fn ($r) => (int) $r->seq_no);      // last step inside this division
                return [
                    'division' => $g->first()->division,
                    'itm_cd'   => (string) $g->first()->itm_cd,
                    'first'    => $g->min('proc_cd'),
                    'output'   => (int) $g->filter(fn ($r) => (int) $r->seq_no === $last)->sum('out_qty'),
                ];
            })->values();

        // Divisions in production flow order (by their first process code)
        $divisions = $divItem->groupBy('division')
            ->map(fn ($g) => $g->min('first'))
            ->sort()->keys()->map(fn ($k) => (string) $k)->all();

        // Part numbers ordered by total output (biggest at the bottom of the stack)
        $divItems = $divItem->groupBy('itm_cd')
            ->map(fn ($g) => $g->sum('output'))
            ->filter(fn ($v) => $v > 0)
            ->sortDesc()->keys()->map(fn ($k) => (string) $k)->all();

        $divLookup = $divItem->keyBy(fn ($r) => $r['division'] . '|' . $r['itm_cd']);

        $divisionChart = [
            'labels'   => $divisions,
            'totals'   => collect($divisions)->map(fn ($d) => (int) $divItem->where('division', $d)->sum('output'))->all(),
            'datasets' => collect($divItems)->map(fn ($itm) => [
                'label' => $itm,
                'data'  => collect($divisions)->map(fn ($d) => $divLookup[$d . '|' . $itm]['output'] ?? 0)->all(),
            ])->all(),
        ];

        // ----- Output Process by Detail -----
        $this->processRows = $rows->groupBy('proc_cd')->map(function ($g, $code) {
            $in  = (int) $g->sum('in_qty');
            $out = (int) $g->sum('out_qty');
            $ng  = (int) $g->sum('ng_qty');
            $rwk = (int) $g->sum('rwk_qty');
            return [
                'code'     => $code,
                'name'     => $g->first()->proc_nm,
                'in'       => $in,
                'out'      => $out,
                'ng'       => $ng,
                'rwk'      => $rwk,
                'ng_rate'  => $in > 0 ? round($ng / $in * 100, 2) : 0,
                'rwk_rate' => $in > 0 ? round($rwk / $in * 100, 2) : 0,
            ];
        })->sortKeys()->values()->all();

        // ----- Per customer -----
        $this->customerRows = $rows->groupBy('cust')->map(function ($g, $name) use ($isFinal) {
            $in  = (int) $g->sum('in_qty');
            $ng  = (int) $g->sum('ng_qty');
            $out = (int) $g->filter($isFinal)->sum('out_qty');
            return [
                'name'     => $name,
                'products' => $g->pluck('itm_cd')->unique()->count(),
                'output'   => $out,
                'ng'       => $ng,
                'ng_rate'  => $in > 0 ? round($ng / $in * 100, 2) : 0,
            ];
        })->sortByDesc('output')->values()->all();            

        // ----- Per PCB group -----
        $this->groupRows = $rows->groupBy('grp')->map(function ($g, $name) {
            $in  = (int) $g->sum('in_qty');
            $ng  = (int) $g->sum('ng_qty');
            $rwk = (int) $g->sum('rwk_qty');
            return [
                'name'     => $name,
                'ng'       => $ng,
                'ng_rate'  => $in > 0 ? round($ng / $in * 100, 2) : 0,
                'rwk_rate' => $in > 0 ? round($rwk / $in * 100, 2) : 0,
            ];
        })->sortByDesc('ng')->values()->all();

        // ----- NG / RWK ratio by category (stored procedures) -----
        $base = [
            $from->format('Y-m-d H:i:s'),
            $to->format('Y-m-d H:i:s'),
            (string) ($this->itemFilter ?? ''),
            (string) ($this->customerFilter ?? ''),
        ];

        $this->loadSurfaceCards($base);
        $this->loadWoCards($base);  

        foreach (self::NG_GROUPS as $suffix => $grp) {
            $this->{'ngCatRows' . $suffix}    = $this->catDetail('ng_detail_ratio_by_category_dash', 'ng', [...$base, $grp]);
            $this->{'ngCatSumRows' . $suffix} = $this->catSum('ng_detail_ratio_by_category_sum_dash', 'ng', [...$base, $grp]);

            $this->{'rwkCatRows' . $suffix}    = $this->catDetail('rwk_detail_ratio_by_category_dash', 'rwk', [...$base, $grp]);
            $this->{'rwkCatSumRows' . $suffix} = $this->catSum('rwk_detail_ratio_by_category_sum_dash', 'rwk', [...$base, $grp]);
        }


        // ----- Charts -----
        $this->charts = [
            'division' => $divisionChart,
            'daily' => [
                'labels'   => $labels,
                'output'   => $outByDay,
                'ng'       => $ngByDay,
                'rate'     => $ngRateByDay,
                'rwk_rate' => $rwkRateByDay,
            ],
            'items' => [
                'labels' => collect($this->itemRows)->pluck('name')->all(),
                'output' => collect($this->itemRows)->pluck('output')->all(),
            ],
            'process' => [
                'labels'   => collect($this->processRows)->map(fn ($p) => $p['code'] . ' ' . $p['name'])->all(),
                'ng'       => collect($this->processRows)->pluck('ng')->all(),
                'rate'     => collect($this->processRows)->pluck('ng_rate')->all(),
                'rwk_rate' => collect($this->processRows)->pluck('rwk_rate')->all(),
            ],
            'processOutput' => [
                'labels'   => collect($this->processRows)->map(fn ($p) => $p['code'] . ' ' . $p['name'])->all(),
                'in'       => collect($this->processRows)->pluck('in')->all(),
                'out'      => collect($this->processRows)->pluck('out')->all(),
                'ng_rate'  => collect($this->processRows)->pluck('ng_rate')->all(),
                'rwk_rate' => collect($this->processRows)->pluck('rwk_rate')->all(),
            ],
            'pcbGroup' => [
                'labels'   => collect($this->groupRows)->pluck('name')->all(),
                'ng'       => collect($this->groupRows)->pluck('ng')->all(),
                'rate'     => collect($this->groupRows)->pluck('ng_rate')->all(),
                'rwk_rate' => collect($this->groupRows)->pluck('rwk_rate')->all(),
            ],
            'ngItems' => [
                'labels' => $ngItems->pluck('name')->all(),
                'values' => $ngItems->pluck('ng')->all(),
            ],
            'customer' => [
                'labels' => collect($this->customerRows)->pluck('name')->all(),
                'output' => collect($this->customerRows)->pluck('output')->all(),
                'rate'   => collect($this->customerRows)->pluck('ng_rate')->all(),
            ],
        ];

        // ngCategory/rwkCategory + suffix, ngCategorySum/rwkCategorySum + suffix
        foreach (array_keys(self::NG_GROUPS) as $suffix) {
            $this->charts['ngCategory' . $suffix]     = $this->detailChart($this->{'ngCatRows' . $suffix});
            $this->charts['ngCategorySum' . $suffix]  = $this->sumChart($this->{'ngCatSumRows' . $suffix});
            $this->charts['rwkCategory' . $suffix]    = $this->detailChart($this->{'rwkCatRows' . $suffix});
            $this->charts['rwkCategorySum' . $suffix] = $this->sumChart($this->{'rwkCatSumRows' . $suffix});
        }
    }

}
