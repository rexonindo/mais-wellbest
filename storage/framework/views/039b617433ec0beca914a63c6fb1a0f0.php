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
            display: flex; flex-direction: column;
            padding: 0 8px; margin-top: -10px; overflow: hidden;
        }

        /* ===== Main title ===== */
        .cd-heading { flex: 0 0 auto; margin-bottom: 4px; }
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
            letter-spacing: 2px; color: #64748b; margin: -2px 0 6px;
        }
        .dark .cd-main-subtitle { color: #94a3b8; }

        /* ===== Two chart cards side by side, taking the remaining height ===== */
        .cd-grid {
            flex: 1 1 0; min-height: 0; display: grid; gap: 8px;
            grid-template-columns: repeat(2, minmax(0, 1fr)); grid-template-rows: minmax(0, 1fr);
        }
        .cd-card {
            min-height: 0; display: flex; flex-direction: column;
            background: #fff; border: 1px solid #e5e7eb; border-radius: .75rem; padding: .5rem .75rem;
        }
        .dark .cd-card { background: #18181b; border-color: #27272a; }
        .cd-title { flex: 0 0 auto; font-size: clamp(.8rem, 1.8vh, 1rem); font-weight: 600; margin-bottom: .25rem; }
        .cd-chart { flex: 1 1 0; min-height: 0; position: relative; }

        /* ===== Phones: stacked, normal scrolling ===== */
        @media (max-width: 768px) {
            .cd-wrap { height: auto; overflow: visible; }
            .cd-main-title { letter-spacing: .5px; }
            .cd-main-title::after { width: 100px; }
            .cd-grid { grid-template-columns: 1fr; grid-template-rows: none; }
            .cd-chart { flex: none; height: 300px; }
        }
    </style>

    <?php if (! $__env->hasRenderedOnce('2799abd7-befb-4de7-8ad9-354c0ae9b380')): $__env->markAsRenderedOnce('2799abd7-befb-4de7-8ad9-354c0ae9b380'); ?>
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
            const make = (id, config) => {
                const el = document.getElementById(id);
                if (!el) return;
                Chart.getChart(el)?.destroy();   // never reuse a busy canvas
                new Chart(el, config);
            };

            const render = (d) => {
                // ---- Output by part number ----
                make('cdItems', {
                    type: 'bar',
                    data: {
                        labels: d.items.labels,
                        datasets: [{ label: 'Output (pcs)', data: d.items.output, backgroundColor: '#10b981' }],
                    },
                    options: {
                        indexAxis: 'y', responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                    },
                });

                // ---- NG share by part number ----
                make('cdNgItems', {
                    type: 'doughnut',
                    data: {
                        labels: d.ngItems.labels,
                        datasets: [{ data: d.ngItems.values, backgroundColor: ['#ef4444', '#f97316', '#eab308', '#8b5cf6', '#06b6d4', '#64748b'] }],
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { position: 'bottom' } },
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

    <div class="cd-wrap" x-data="cdCharts(<?php echo \Illuminate\Support\Js::from($charts)->toHtml() ?>)" x-init="init()" @dashboard-updated.window="update($event.detail.charts)">
        <div class="cd-heading">
            <h2 class="cd-main-title">PRODUCTION OUTPUT AND NG BY PART NUMBER</h2>
            <div class="cd-main-subtitle">CURRENT MONTH PRODUCTION MONITORING</div>
        </div>

        <div class="cd-grid">
            <div class="cd-card">
                <div class="cd-title">Output by Part Number</div>
                <div class="cd-chart" wire:ignore><canvas id="cdItems"></canvas></div>
            </div>
            <div class="cd-card">
                <div class="cd-title">NG Share by Part Number</div>
                <div class="cd-chart" wire:ignore><canvas id="cdNgItems"></canvas></div>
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
<?php endif; ?><?php /**PATH D:\website\mais-wellbest\resources\views/filament/pages/company-dashboard-d.blade.php ENDPATH**/ ?>