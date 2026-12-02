<?php

namespace App\Filament\Pages;

use Carbon\Carbon;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;

class CompanyDashboardE extends Page
{
    protected static ?string $title = 'Dashboard E';
    protected static bool $shouldShowTitle = false;
    protected static ?string $navigationLabel = 'Dashboard E';
    protected static string $view = 'filament.pages.company-dashboard-e';
    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-line';
    protected static ?string $slug = '/company-dashboard-e';
    protected static bool $shouldRegisterNavigation = true;
    protected static ?int $navigationSort = 2;    

    /** Processes that are not production output (e.g. incoming material warehouse). */
    private const EXCLUDED_PROCESSES = ['P000'];

    /** NG rate (%) above which a row is highlighted red. */
    private const NG_ALERT_PCT = 1.0;

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->hasRole(['dashboard', 'admin']) ?? false;
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole(['dashboard', 'admin']) ?? false;
    }

    public function getTitle(): string
    {
        return '';
    }    

    // Filters
    public $dateFrom;
    public $dateTo;
    public $itemFilter = '';
    public $customerFilter = '';

    // Data for the view
    public array $kpi = [];
    public array $charts = [];
    public array $itemRows = [];
    public array $processRows = [];
    public array $customerRows = [];
    public array $itemOptions = [];
    public array $customerOptions = [];
    public array $groupRows = [];
    public array $ngCatRows = [];
    public array $ngCatSumRows = [];    

    /** Property/chart suffix => PCB group passed to the stored procedures ('' = ALL). */
    private const NG_GROUPS = [
        ''    => '',
        'DS'  => 'DOUBLE SIDE',
        'DSH' => 'DOUBLE SIDE HASL',
        'SSC' => 'SINGLE SIDE CARBON',
        'SSR' => 'SINGLE SIDE REGULAR',
        'OTH' => 'OTHER',
    ];

    public function mount()
    {
        // Default filter: current month and year (1st of this month up to today)
        $this->dateFrom = now()->startOfMonth()->toDateString();
        $this->dateTo   = now()->toDateString();
        $this->loadData();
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

    private function loadData(): void
    {
        $from = Carbon::parse($this->dateFrom)->startOfDay();
        $to   = Carbon::parse($this->dateTo)->endOfDay();
        if ($to->lt($from)) {
            [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
        }
        
        // ----- NG / RWK ratio by category (stored procedures) -------------------------------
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

        // ngCategory/rwkCategory + suffix, ngCategorySum/rwkCategorySum + suffix
        foreach (array_keys(self::NG_GROUPS) as $suffix) {
            $this->charts['ngCategory' . $suffix]     = $this->detailChart($this->{'ngCatRows' . $suffix});
            $this->charts['ngCategorySum' . $suffix]  = $this->sumChart($this->{'ngCatSumRows' . $suffix});
            $this->charts['rwkCategory' . $suffix]    = $this->detailChart($this->{'rwkCatRows' . $suffix});
            $this->charts['rwkCategorySum' . $suffix] = $this->sumChart($this->{'rwkCatSumRows' . $suffix});
        }
    }
}