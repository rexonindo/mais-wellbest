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
        .cd-wrap { padding: 0 8px 5px; margin-top: -10px; }

        /* ===== Block title ===== */
        .cd-heading { margin-bottom: 10px; }
        .cd-main-title {
            text-align: center; font-size: 24px; font-weight: 800;
            letter-spacing: 1.2px; text-transform: uppercase;
            background: linear-gradient(90deg, #1e40af 0%, #2563eb 45%, #0891b2 100%);
            -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;
            padding: 8px 0 12px; margin: 0 0 6px;
            filter: drop-shadow(0 2px 2px rgba(37, 99, 235, .15));
        }
        .cd-main-title::after {
            content: ""; display: block; width: 150px; height: 4px; margin: 9px auto 0; border-radius: 10px;
            background: linear-gradient(90deg, #2563eb, #06b6d4); box-shadow: 0 2px 8px rgba(37, 99, 235, .25);
        }
        .cd-main-subtitle {
            text-align: center; font-size: 11px; font-weight: 600;
            letter-spacing: 2px; color: #64748b;
        }
        .dark .cd-main-subtitle { color: #94a3b8; }

        /* Divider between the two blocks */
        .cd-block + .cd-block { margin-top: 40px; padding-top: 24px; border-top: 1px solid #e5e7eb; }
        .dark .cd-block + .cd-block { border-top-color: #27272a; }

        /* ===== Cards: 2 per row ===== */
        .cd-grid { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fit, minmax(420px, 1fr)); align-items: start; }
        .cd-card { background: #fff; border: 1px solid #e5e7eb; border-radius: .75rem; padding: 1rem 1.25rem; }
        .dark .cd-card { background: #18181b; border-color: #27272a; }
        .cd-title { font-weight: 600; margin-bottom: .75rem; }
        .cd-chart { position: relative; height: 300px; }

        /* ===== Tables ===== */
        .cd-table { width: 100%; border-collapse: collapse; font-size: .85rem; }
        .cd-table th { text-align: left; color: #6b7280; font-weight: 600; padding: .4rem .5rem; border-bottom: 1px solid #e5e7eb; }
        .cd-table td { padding: .4rem .5rem; border-bottom: 1px solid #f3f4f6; }
        .dark .cd-table td { border-color: #27272a; }
        .cd-table .num { text-align: right; font-variant-numeric: tabular-nums; }
        .cd-row-alert { background: rgba(220, 38, 38, .08); }

        /* ===== Phones ===== */
        @media (max-width: 768px) {
            .cd-main-title { font-size: 18px; letter-spacing: .5px; }
            .cd-main-title::after { width: 100px; }
            .cd-grid { grid-template-columns: 1fr; }
        }
    </style>

    <?php if (! $__env->hasRenderedOnce('926c398d-a9b7-4d95-9f9a-4081398cac67')): $__env->markAsRenderedOnce('926c398d-a9b7-4d95-9f9a-4081398cac67'); ?>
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

            const STEP_PX      = 40;      // pixels per tick
            const TICK_MS      = 1000;    // scroll every 1 second
            const START_DELAY  = 1500;    // wait for charts to render
            const END_PAUSE_MS = 3000;    // pause at the bottom before switching
            const FIT_DWELL_MS = 30000;   // time on a page that fits on screen
            const MAX_PAGE_MS  = 120000;  // safety: always switch after this long

            const index = pages.indexOf(window.location.pathname.replace(/\/+$/, ''));
            if (index === -1) return;

            const goNext = () => { window.location.href = pages[(index + 1) % pages.length]; };
            setTimeout(goNext, MAX_PAGE_MS);   // never get stuck on one page

            const getScroller = () => {
                const root = document.scrollingElement || document.documentElement;
                if (root.scrollHeight > root.clientHeight + 1) return root;

                for (const el of document.querySelectorAll('.fi-layout, .fi-main, .fi-main-ctn, .fi-page, main')) {
                    const oy = getComputedStyle(el).overflowY;
                    if ((oy === 'auto' || oy === 'scroll') && el.scrollHeight > el.clientHeight + 1) return el;
                }
                return root;
            };

            const tick = () => {
                const el = getScroller();
                const maxScroll = el.scrollHeight - el.clientHeight;

                if (maxScroll <= 1) return setTimeout(goNext, FIT_DWELL_MS);                // fits on screen
                if (el.scrollTop >= maxScroll - 2) return setTimeout(goNext, END_PAUSE_MS); // reached bottom

                el.scrollBy({ top: STEP_PX, behavior: 'smooth' });
                setTimeout(tick, TICK_MS);
            };

            setTimeout(tick, START_DELAY);
        });

        window.cdCharts = function (initial) {
            const render = (d) => {
                const el = document.getElementById('cdCustomer');
                if (!el) return;
                Chart.getChart(el)?.destroy();   // never reuse a busy canvas

                new Chart(el, {
                    type: 'bar',
                    data: {
                        labels: d.customer.labels,
                        datasets: [
                            { type: 'bar',  label: 'Output (pcs)', data: d.customer.output, backgroundColor: '#6366f1', yAxisID: 'y' },
                            { type: 'line', label: 'NG rate (%)',  data: d.customer.rate,   borderColor: '#dc2626', backgroundColor: '#dc2626', yAxisID: 'y1' },
                        ],
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        scales: {
                            y:  { beginAtZero: true },
                            y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false } },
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
        $alert = $kpi['alert_pct'];
    ?>

    <div class="cd-wrap" x-data="cdCharts(<?php echo \Illuminate\Support\Js::from($charts)->toHtml() ?>)" x-init="init()" @dashboard-updated.window="update($event.detail.charts)">

        
        <div class="cd-block">
            <div class="cd-heading">
                <h2 class="cd-main-title">PRODUCTION OUTPUT BY CUSTOMER</h2>
                <div class="cd-main-subtitle">CURRENT MONTH PRODUCTION MONITORING</div>
            </div>

            <div class="cd-grid">
                <div class="cd-card">
                    <div class="cd-title">Output &amp; NG Rate by Customer</div>
                    <div class="cd-chart" wire:ignore><canvas id="cdCustomer"></canvas></div>
                </div>

                <div class="cd-card">
                    <div class="cd-title">Customer Summary</div>
                    <table class="cd-table">
                        <thead><tr><th>Customer</th><th class="num">Part Number</th><th class="num">Output</th><th class="num">NG</th><th class="num">NG %</th></tr></thead>
                        <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $customerRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="<?php echo \Illuminate\Support\Arr::toCssClasses(['cd-row-alert' => $r['ng_rate'] > $alert]); ?>">
                                <td><?php echo e($r['name']); ?></td>
                                <td class="num"><?php echo e($r['products']); ?></td>
                                <td class="num"><?php echo e(number_format($r['output'])); ?></td>
                                <td class="num"><?php echo e(number_format($r['ng'])); ?></td>
                                <td class="num"><?php echo e(number_format($r['ng_rate'], 2)); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="5">No data in this period.</td></tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        
        <div class="cd-block">
            <div class="cd-heading">
                <h2 class="cd-main-title">PART NUMBER AND PROCESS SUMMARY</h2>
                <div class="cd-main-subtitle">CURRENT MONTH PRODUCTION MONITORING</div>
            </div>

            <div class="cd-grid">
                <div class="cd-card">
                    <div class="cd-title">Part Number Summary</div>
                    <table class="cd-table">
                        <thead><tr><th>Part Number</th><th>Last process</th><th class="num">Output</th><th class="num">NG</th><th class="num">NG %</th></tr></thead>
                        <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $itemRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="<?php echo \Illuminate\Support\Arr::toCssClasses(['cd-row-alert' => $r['ng_rate'] > $alert]); ?>">
                                <td><?php echo e($r['name']); ?></td>
                                <td><?php echo e($r['final']); ?></td>
                                <td class="num"><?php echo e(number_format($r['output'])); ?></td>
                                <td class="num"><?php echo e(number_format($r['ng'])); ?></td>
                                <td class="num"><?php echo e(number_format($r['ng_rate'], 2)); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="5">No data in this period.</td></tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="cd-card">
                    <div class="cd-title">Process Summary</div>
                    <table class="cd-table">
                        <thead><tr><th>Process</th><th class="num">Input</th><th class="num">Output</th><th class="num">NG</th><th class="num">NG %</th></tr></thead>
                        <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $processRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="<?php echo \Illuminate\Support\Arr::toCssClasses(['cd-row-alert' => $r['ng_rate'] > $alert]); ?>">
                                <td><?php echo e($r['code']); ?> <?php echo e($r['name']); ?></td>
                                <td class="num"><?php echo e(number_format($r['in'])); ?></td>
                                <td class="num"><?php echo e(number_format($r['out'])); ?></td>
                                <td class="num"><?php echo e(number_format($r['ng'])); ?></td>
                                <td class="num"><?php echo e(number_format($r['ng_rate'], 2)); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="5">No data in this period.</td></tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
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
<?php endif; ?><?php /**PATH D:\website\mais-wellbest\resources\views/filament/pages/company-dashboard-f.blade.php ENDPATH**/ ?>