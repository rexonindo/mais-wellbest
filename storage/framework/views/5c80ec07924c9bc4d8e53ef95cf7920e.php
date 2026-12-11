<?php if (isset($component)) { $__componentOriginalbe23554f7bded3778895289146189db7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbe23554f7bded3778895289146189db7 = $attributes; } ?>
<?php $component = Filament\View\LegacyComponents\Page::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::page'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Filament\View\LegacyComponents\Page::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>

    <style>
        /* ===== Page: fits one screen ===== */
        .cd-wrap {
            height: calc(100vh - 1.5rem);   /* topbar is hidden for the dashboard role */
            display: flex; flex-direction: column; gap: 8px;
            padding: 0 8px; margin-top: -10px; overflow: hidden;
        }

        /* ===== Main title ===== */
        .cd-heading { flex: 0 0 auto; }
        .cd-main-title {
            text-align: center; font-size: clamp(16px, 2.8vh, 26px); font-weight: 800;
            letter-spacing: 1.2px; text-transform: uppercase;
            background: linear-gradient(90deg, #1e40af 0%, #2563eb 45%, #0891b2 100%);
            -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;
            padding: 2px 0 6px; margin: 0 0 4px;
            filter: drop-shadow(0 2px 2px rgba(37, 99, 235, .15));
        }
        .cd-main-title::after {
            content: ""; display: block; width: 150px; height: 3px; margin: 5px auto 0; border-radius: 10px;
            background: linear-gradient(90deg, #2563eb, #06b6d4); box-shadow: 0 2px 8px rgba(37, 99, 235, .25);
        }
        .cd-main-subtitle {
            text-align: center; font-size: clamp(9px, 1.3vh, 12px); font-weight: 600;
            letter-spacing: 2px; color: #64748b; margin-top: -2px;
        }
        .dark .cd-main-subtitle { color: #94a3b8; }

        /* ===== Cards ===== */
        .cd-card { background: #fff; border: 1px solid #e5e7eb; border-radius: .75rem; padding: .4rem .75rem; }
        .dark .cd-card { background: #18181b; border-color: #27272a; }

        /* ===== KPI row: natural height ===== */
        .cd-kpis { flex: 0 0 auto; display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 8px; }
        .cd-label { font-size: clamp(.6rem, 1.3vh, .75rem); text-transform: uppercase; letter-spacing: .04em; color: #6b7280; margin-bottom: 2px; }
        .cd-value { font-size: clamp(1.1rem, 3.4vh, 1.9rem); font-weight: 700; line-height: 1.1; }
        .cd-sub   { font-size: clamp(.55rem, 1.2vh, .75rem); color: #6b7280; }
        .cd-bad { color: #dc2626; }
        .cd-ok  { color: #16a34a; }

        /* ===== Chart card: takes the remaining height ===== */
        .cd-chart-card { flex: 1 1 0; min-height: 0; display: flex; flex-direction: column; padding: .5rem .75rem; }
        .cd-title { flex: 0 0 auto; font-size: clamp(.8rem, 1.8vh, 1rem); font-weight: 600; margin-bottom: .25rem; }
        .cd-chart { flex: 1 1 0; min-height: 0; position: relative; }

        /* ===== Phones: normal scrolling ===== */
        @media (max-width: 768px) {
            .cd-wrap { height: auto; overflow: visible; }
            .cd-main-title { letter-spacing: .5px; }
            .cd-main-title::after { width: 100px; }
            .cd-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .cd-chart-card { flex: none; }
            .cd-chart { flex: none; height: 300px; }
        }
    </style>

    <?php if (! $__env->hasRenderedOnce('53cbf8a4-98a6-4147-9a08-11719546d50f')): $__env->markAsRenderedOnce('53cbf8a4-98a6-4147-9a08-11719546d50f'); ?>
        <script src="<?php echo e(asset('js/chart.umd.min.js')); ?>"></script>
    <?php endif; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Collapse the sidebar
            setTimeout(() => {
                if (window.Alpine && Alpine.store('sidebar')) {
                    Alpine.store('sidebar').isOpen = false;
                }
            }, 200);

            // Rotate dashboard pages (only for users with the "dashboard" role)
            if (!<?php echo json_encode(auth()->user()?->hasRole('dashboard') ?? false, 15, 512) ?>) return;

            const pages = [
                '/wellbest/company-dashboard-a',
                '/wellbest/company-dashboard-b',
                '/wellbest/company-dashboard-c',
                '/wellbest/company-dashboard-d',
                '/wellbest/company-dashboard-e',
                '/wellbest/company-dashboard-f',
            ];
            const SWITCH_MS = 30 * 1000;

            const index = pages.indexOf(window.location.pathname.replace(/\/+$/, ''));
            if (index === -1) return;

            setTimeout(() => {
                window.location.href = pages[(index + 1) % pages.length];
            }, SWITCH_MS);
        });

        window.cdCharts = function (initial) {
            const render = (d) => {
                const el = document.getElementById('cdDaily');
                if (!el) return;
                Chart.getChart(el)?.destroy();   // never reuse a busy canvas

                new Chart(el, {
                    type: 'bar',
                    data: {
                        labels: d.daily.labels,
                        datasets: [
                            { type: 'bar',  label: 'Output (pcs)', data: d.daily.output,   backgroundColor: '#3b82f6', yAxisID: 'y', order: 2 },
                            { type: 'line', label: 'NG rate (%)',  data: d.daily.rate,     borderColor: '#dc2626', backgroundColor: '#dc2626', yAxisID: 'y1', tension: .3, order: 1 },
                            { type: 'line', label: 'RWK rate (%)', data: d.daily.rwk_rate, borderColor: '#f59e0b', backgroundColor: '#f59e0b', yAxisID: 'y1', tension: .3, order: 1 },
                        ],
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        scales: {
                            y:  { beginAtZero: true, title: { display: true, text: 'pcs' } },
                            y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false }, title: { display: true, text: 'NG / RWK %' } },
                        },
                    },
                });
            };

            return {
                init() {
                    const start = () => (window.Chart ? render(initial) : setTimeout(start, 100));
                    start();
                },
                update(d) { if (window.Chart) render(d); },
            };
        };
    </script>

    <?php
        $kpiCards = [
            ['Factory Output',       number_format($kpi['output']),          '',  'pcs, at last process of each Part Number'],
            ['Avg Daily Output',     number_format($kpi['avg_daily']),       '',  'pcs per production day'],
            ['Total NG',             number_format($kpi['ng']),              'cd-bad', 'pcs, all processes'],
            ['NG Rate',              number_format($kpi['ng_rate'], 2) . '%',
                                     $kpi['ng_rate'] > $kpi['alert_pct'] ? 'cd-bad' : 'cd-ok',
                                     'NG ÷ input, target ≤ ' . $kpi['alert_pct'] . '%'],
            ['Part Number Produced', $kpi['items'],                          '',  'in selected period'],
        ];
    ?>

    <div class="cd-wrap" x-data="cdCharts(<?php echo \Illuminate\Support\Js::from($charts)->toHtml() ?>)" x-init="init()" @dashboard-updated.window="update($event.detail.charts)">
        <div class="cd-heading">
            <h2 class="cd-main-title">PRODUCTION DAILY OUTPUT, NG AND REWORK</h2>
            <div class="cd-main-subtitle">CURRENT MONTH PRODUCTION MONITORING</div>
        </div>

        
        <div class="cd-kpis">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $kpiCards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $class, $sub]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="cd-card">
                    <div class="cd-label"><?php echo e($label); ?></div>
                    <div class="cd-value <?php echo e($class); ?>"><?php echo e($value); ?></div>
                    <div class="cd-sub"><?php echo e($sub); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <div class="cd-card cd-chart-card">
            <div class="cd-title">Daily Output, NG and Rework Rate</div>
            <div class="cd-chart" wire:ignore><canvas id="cdDaily"></canvas></div>
        </div>
    </div>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbe23554f7bded3778895289146189db7)): ?>
<?php $attributes = $__attributesOriginalbe23554f7bded3778895289146189db7; ?>
<?php unset($__attributesOriginalbe23554f7bded3778895289146189db7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbe23554f7bded3778895289146189db7)): ?>
<?php $component = $__componentOriginalbe23554f7bded3778895289146189db7; ?>
<?php unset($__componentOriginalbe23554f7bded3778895289146189db7); ?>
<?php endif; ?><?php /**PATH D:\website\mais-wellbest\resources\views/filament/pages/company-dashboard-b.blade.php ENDPATH**/ ?>