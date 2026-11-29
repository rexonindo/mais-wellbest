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

        /* ===== Two chart cards stacked, sharing the remaining height ===== */
        .cd-grid {
            flex: 1 1 0; min-height: 0; display: grid; gap: 8px;
            grid-template-rows: repeat(2, minmax(0, 1fr));
        }
        .cd-card {
            min-height: 0; display: flex; flex-direction: column;
            background: #fff; border: 1px solid #e5e7eb; border-radius: .75rem; padding: .5rem .75rem;
        }
        .dark .cd-card { background: #18181b; border-color: #27272a; }
        .cd-title { flex: 0 0 auto; font-size: clamp(.8rem, 1.8vh, 1rem); font-weight: 600; margin-bottom: .25rem; }
        .cd-chart { flex: 1 1 0; min-height: 0; position: relative; }
        /* ===== Division chart + part number legend side by side ===== */
        .cd-chart-row { flex: 1 1 0; min-height: 0; display: flex; gap: 8px; }
        .cd-chart-row .cd-chart { flex: 1 1 0; min-width: 0; }
        .cd-legend {
            flex: 0 0 clamp(200px, 24vw, 360px); overflow-y: auto;
            column-width: 160px; column-gap: 10px;
            font-size: clamp(.65rem, 1.2vh, .75rem); line-height: 1.25;
            border-left: 1px solid #e5e7eb; padding-left: 8px;
        }
        .dark .cd-legend { border-left-color: #27272a; }
        .cd-legend-item {
            display: flex; align-items: center; gap: 5px; padding: 1px 2px;
            break-inside: avoid; cursor: pointer; border-radius: 3px;
        }
        .cd-legend-item:hover { background: rgba(59, 130, 246, .08); }
        .cd-legend-item.off { opacity: .35; text-decoration: line-through; }
        .cd-legend-box { flex: 0 0 10px; height: 10px; border-radius: 2px; }
        .cd-legend-name { flex: 1 1 auto; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .cd-legend-qty { color: #6b7280; font-variant-numeric: tabular-nums; }

        /* ===== Phones: normal scrolling ===== */
        @media (max-width: 768px) {
            .cd-wrap { height: auto; overflow: visible; }
            .cd-main-title { letter-spacing: .5px; }
            .cd-main-title::after { width: 100px; }
            .cd-grid { grid-template-rows: none; }
            .cd-chart { flex: none; height: 300px; }
            .cd-chart-row { flex-direction: column; }
            .cd-legend { flex: none; max-height: 200px; border-left: 0; padding-left: 0; }            
        }
    </style>

    <?php if (! $__env->hasRenderedOnce('c6b8b939-9f32-4aaa-b174-94bba1155051')): $__env->markAsRenderedOnce('c6b8b939-9f32-4aaa-b174-94bba1155051'); ?>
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
            // Distinct colour for every part number (golden-angle hue steps, no repeats)
            const partColor = (i) => `hsl(${Math.round((i * 137.508) % 360)}, 65%, ${i % 2 ? 45 : 58}%)`;

            const make = (id, config) => {
                const el = document.getElementById(id);
                if (!el) return null;
                Chart.getChart(el)?.destroy();   // never reuse a busy canvas
                return new Chart(el, config);
            };

            // Scrollable HTML legend: colour, part number, total qty; click to hide/show
            const buildLegend = (chart, boxId) => {
                const box = document.getElementById(boxId);
                if (!box || !chart) return;
                box.innerHTML = '';

                chart.data.datasets.forEach((ds, i) => {
                    const total = ds.data.reduce((a, b) => a + (Number(b) || 0), 0);
                    const item  = document.createElement('div');
                    item.className = 'cd-legend-item';
                    item.title = `${ds.label}: ${total.toLocaleString()} pcs`;
                    item.innerHTML =
                        `<span class="cd-legend-box" style="background:${ds.backgroundColor}"></span>` +
                        `<span class="cd-legend-name"></span>` +
                        `<span class="cd-legend-qty">${total.toLocaleString()}</span>`;
                    item.querySelector('.cd-legend-name').textContent = ds.label;   // safe text

                    item.onclick = () => {
                        const visible = chart.isDatasetVisible(i);
                        chart.setDatasetVisibility(i, !visible);
                        item.classList.toggle('off', visible);
                        chart.update();
                    };
                    box.appendChild(item);
                });
            };

            const render = (d) => {
                // ---- Output by division (stacked by part number) ----
                if (d.division) {
                    const chart = make('cdDivision', {
                        type: 'bar',
                        data: {
                            labels: d.division.labels,
                            datasets: d.division.datasets.map((ds, i) => ({
                                ...ds, stack: 'out', backgroundColor: partColor(i),
                            })),
                        },
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            interaction: { mode: 'index', intersect: false },
                            plugins: {
                                legend: { display: false },          // replaced by the HTML legend
                                tooltip: {
                                    filter: (i) => i.parsed.y > 0,
                                    itemSort: (a, b) => b.parsed.y - a.parsed.y,
                                    callbacks: {
                                        label: (c) => `${c.dataset.label}: ${Number(c.parsed.y).toLocaleString()} pcs`,
                                        footer: (items) => items.length
                                            ? `Division total: ${Number(d.division.totals[items[0].dataIndex]).toLocaleString()} pcs` : '',
                                    },
                                },
                            },
                            scales: {
                                x: { stacked: true },
                                y: { stacked: true, beginAtZero: true, title: { display: true, text: 'pcs' } },
                            },
                        },
                    });
                    buildLegend(chart, 'cdDivisionLegend');
                } 
                else {
                    console.warn('charts.division is missing: add it in the page class');
                }

                // ---- Output by all process ----
                if (d.processOutput) {
                    make('cdProcessOutput', {
                        type: 'bar',
                        data: {
                            labels: d.processOutput.labels,
                            datasets: [
                                { type: 'bar',  label: 'Out Qty (pcs)', data: d.processOutput.out,      backgroundColor: '#60a5fa', yAxisID: 'y', order: 3 },
                                { type: 'line', label: 'NG ratio (%)',  data: d.processOutput.ng_rate,  borderColor: '#dc2626', backgroundColor: '#dc2626', yAxisID: 'y1', tension: .3, order: 1 },
                                { type: 'line', label: 'RWK ratio (%)', data: d.processOutput.rwk_rate, borderColor: '#f59e0b', backgroundColor: '#f59e0b', yAxisID: 'y1', tension: .3, order: 1 },
                            ],
                        },
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            interaction: { mode: 'index', intersect: false },
                            plugins: { legend: { position: 'right' } },
                            scales: {
                                y:  { beginAtZero: true, title: { display: true, text: 'pcs' } },
                                y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false }, title: { display: true, text: 'Ratio %' } },
                            },
                        },
                    });
                } else {
                    console.warn('charts.processOutput is missing: add it in the page class');
                }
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
            <h2 class="cd-main-title">PRODUCTION OUTPUT BY DIVISION AND PROCESS</h2>
            <div class="cd-main-subtitle">CURRENT MONTH PRODUCTION MONITORING</div>
        </div>

        <div class="cd-grid">
            <div class="cd-card">
                <div class="cd-title">Output Qty by Division and Part Number</div>
                <div class="cd-chart-row">
                    <div class="cd-chart" wire:ignore><canvas id="cdDivision"></canvas></div>
                    <div class="cd-legend" id="cdDivisionLegend" wire:ignore></div>
                </div>
            </div>
            <div class="cd-card">
                <div class="cd-title">Output by All Process</div>
                <div class="cd-chart" wire:ignore><canvas id="cdProcessOutput"></canvas></div>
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
<?php endif; ?><?php /**PATH D:\website\mais-wellbest\resources\views/filament/pages/company-dashboard-c.blade.php ENDPATH**/ ?>