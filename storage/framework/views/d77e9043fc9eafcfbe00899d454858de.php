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
        /* ===== Layout & spacing ===== */
        .cd-wrap { padding: 0 8px 5px; margin-top: -10px; }
        .cd-dashboard-heading { margin: 0 0 5px; }
        .cd-heading-gap { margin-top: 20px; padding-top: 12px; }   /* same gap before every section */

        /* ===== Page header (hero) ===== */
        .cd-hero {
            position: relative; overflow: hidden;
            border-radius: 14px; padding: 22px 26px; margin-bottom: 16px;
            background: linear-gradient(120deg, #1e3a8a 0%, #1d4ed8 55%, #0891b2 100%);
            color: #fff; box-shadow: 0 10px 28px rgba(30, 64, 175, .25);
        }
        .dark .cd-hero {
            background: linear-gradient(120deg, #172554 0%, #1e3a8a 55%, #155e75 100%);
            box-shadow: 0 10px 28px rgba(0, 0, 0, .35);
        }
        .cd-hero::before, .cd-hero::after {
            content: ""; position: absolute; border-radius: 50%;
            background: rgba(255, 255, 255, .08); pointer-events: none;
        }
        .cd-hero::before { width: 260px; height: 260px; right: -60px; top: -120px; }
        .cd-hero::after  { width: 160px; height: 160px; right: 140px; bottom: -110px; }

        .cd-hero-inner { position: relative; z-index: 1; display: flex; align-items: center; justify-content: space-between; gap: 18px; flex-wrap: wrap; }
        .cd-hero-left  { display: flex; align-items: center; gap: 16px; min-width: 0; }
        .cd-hero-icon  {
            flex-shrink: 0; width: 54px; height: 54px; display: grid; place-items: center;
            border-radius: 12px; background: rgba(255, 255, 255, .15); border: 1px solid rgba(255, 255, 255, .25);
        }
        .cd-hero-icon svg  { width: 30px; height: 30px; color: #fff; }
        .cd-hero-eyebrow   { font-size: 11px; font-weight: 600; letter-spacing: 2.5px; text-transform: uppercase; color: #bfdbfe; margin-bottom: 4px; }
        .cd-hero-title     { margin: 0; font-size: 26px; font-weight: 800; letter-spacing: .6px; line-height: 1.2; text-transform: uppercase; color: #fff; }
        .cd-hero-title span { color: #fde68a; }
        .cd-hero-meta      { display: flex; flex-wrap: wrap; gap: 8px; }
        .cd-chip {
            display: inline-flex; align-items: center; gap: 6px; white-space: nowrap;
            font-size: 12px; font-weight: 600; padding: 6px 12px; border-radius: 999px;
            background: rgba(255, 255, 255, .14); border: 1px solid rgba(255, 255, 255, .25); color: #fff;
        }
        .cd-chip-label { opacity: .75; font-weight: 500; }

        /* ===== Section title ===== */
        .cd-main-title {
            text-align: center; font-size: 24px; font-weight: 800; letter-spacing: 1.2px; text-transform: uppercase;
            background: linear-gradient(90deg, #1e40af 0%, #2563eb 45%, #0891b2 100%);
            -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;
            padding: 8px 0 12px; margin: 0 0 14px;
            filter: drop-shadow(0 2px 2px rgba(37, 99, 235, .15));
        }
        .cd-main-title::after {
            content: ""; display: block; width: 150px; height: 4px; margin: 9px auto 0; border-radius: 10px;
            background: linear-gradient(90deg, #2563eb, #06b6d4); box-shadow: 0 2px 8px rgba(37, 99, 235, .25);
        }

        /* ===== Coloured sections (Single / Double / Other / WO) ===== */
        .cd-section {
            background: var(--section-bg); border: 1px solid var(--card-border);
            border-left: 4px solid var(--section-color); border-radius: 10px;
            padding: 10px 12px; margin-bottom: 10px;
        }
        .cd-section-header  { margin-bottom: 5px; padding-bottom: 4px; border-bottom: 1px solid #e5e7eb; }
        .cd-section-title   { font-size: 14px; font-weight: 700; letter-spacing: .04em; color: var(--section-color); }
        .cd-section-caption { font-size: 11px; color: #6b7280; margin-top: 2px; }
        .cd-section .cd-card {
            background: var(--card-bg); border-color: var(--card-border); border-radius: 8px;
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .cd-section .cd-card:hover { transform: translateY(-2px); box-shadow: 0 3px 8px rgba(0, 0, 0, .08); }
        .cd-section .cd-value { color: var(--value-color); }
        .dark .cd-section .cd-label { color: #e5e7eb; }

        .cd-section-single { --section-color: #2563eb; --section-bg: #eff6ff; --card-bg: #f8fbff; --card-border: #bfdbfe; --value-color: #1d4ed8; }
        .cd-section-double { --section-color: #059669; --section-bg: #ecfdf5; --card-bg: #f6fef9; --card-border: #a7f3d0; --value-color: #047857; }
        .cd-section-other  { --section-color: #7c3aed; --section-bg: #f5f3ff; --card-bg: #faf9ff; --card-border: #ddd6fe; --value-color: #6d28d9; }
        .cd-section-wo     { --section-color: #d97706; --section-bg: #fffbeb; --card-bg: #fffdf5; --card-border: #fde68a; --value-color: #b45309; }
        .dark .cd-section-single { --section-bg: #172554; --card-bg: #1e293b; --card-border: #1e40af; }
        .dark .cd-section-double { --section-bg: #022c22; --card-bg: #12352c; --card-border: #047857; }
        .dark .cd-section-other  { --section-bg: #2e1065; --card-bg: #3b1f6e; --card-border: #6d28d9; }
        .dark .cd-section-wo     { --section-bg: #422006; --card-bg: #3b2a12; --card-border: #92400e; }

        /* ===== Grid ===== */
        .cd-grid { display: grid; gap: 1rem; }
        .cd-g2   { grid-template-columns: repeat(auto-fit, minmax(420px, 1fr)); margin-bottom: 1rem; }
        .cd-g5   { grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 8px; }

        /* ===== Cards ===== */
        .cd-card { background: #fff; border: 1px solid #e5e7eb; border-radius: .75rem; padding: 1rem 1.25rem; min-height: 65px; }
        .dark .cd-card { background: #18181b; border-color: #27272a; }
        .cd-label { font-size: .75rem; text-transform: uppercase; letter-spacing: .04em; color: #6b7280; margin-bottom: 4px; }
        .cd-value { font-size: 1.75rem; font-weight: 700; margin-top: .25rem; }
        .cd-sub   { font-size: .75rem; color: #6b7280; margin-top: .15rem; }
        .cd-title { font-weight: 600; margin-bottom: .75rem; }
        .cd-chart { position: relative; height: 300px; }
        .cd-bad   { color: #dc2626; }
        .cd-ok    { color: #16a34a; }

        /* ===== Filters ===== */
        .cd-filters { display: flex; flex-wrap: wrap; gap: .75rem; align-items: end; }
        .cd-filters label { display: block; font-size: .75rem; color: #6b7280; margin-bottom: .2rem; }
        .cd-filters input, .cd-filters select, .cd-btn {
            border: 1px solid #d1d5db; border-radius: .5rem; background: transparent;
        }
        .cd-filters input, .cd-filters select { padding: .35rem .6rem; font-size: .875rem; }
        .cd-btn-row { flex-basis: 100%; display: flex; flex-wrap: wrap; gap: .75rem; }
        .cd-btn { padding: .35rem .8rem; font-size: .8rem; cursor: pointer; }
        .cd-btn:hover { background: rgba(59, 130, 246, .1); }

        /* ===== Tables ===== */
        .cd-table { width: 100%; border-collapse: collapse; font-size: .85rem; }
        .cd-table th { text-align: left; color: #6b7280; font-weight: 600; padding: .4rem .5rem; border-bottom: 1px solid #e5e7eb; }
        .cd-table td { padding: .4rem .5rem; border-bottom: 1px solid #f3f4f6; }
        .dark .cd-table td { border-color: #27272a; }
        .cd-table .num { text-align: right; font-variant-numeric: tabular-nums; }
        .cd-row-alert { background: rgba(220, 38, 38, .08); }

        /* ===== Division chart + part number legend side by side ===== */
        .cd-chart-row { display: flex; gap: 8px; height: 380px; }
        .cd-chart-row .cd-chart { flex: 1 1 0; min-width: 0; height: 100%; }
        .cd-legend {
            flex: 0 0 clamp(200px, 24vw, 360px); overflow-y: auto;
            column-width: 160px; column-gap: 10px;
            font-size: .75rem; line-height: 1.25;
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

        /* ===== Small screens ===== */
        @media (max-width: 768px) {
            .cd-hero { padding: 18px; }
            .cd-hero-title { font-size: 19px; }
            .cd-hero-icon { width: 44px; height: 44px; }
            .cd-main-title { font-size: 18px; letter-spacing: .5px; }
            .cd-main-title::after { width: 100px; }
            .cd-g5 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .cd-g2 { grid-template-columns: 1fr; }
            .cd-chart-row { flex-direction: column; height: auto; }
            .cd-chart-row .cd-chart { flex: none; height: 300px; }
            .cd-legend { flex: none; max-height: 200px; border-left: 0; padding-left: 0; }            
        }
    </style>

    <?php if (! $__env->hasRenderedOnce('85077b57-9dd1-47de-b4eb-1d9256735471')): $__env->markAsRenderedOnce('85077b57-9dd1-47de-b4eb-1d9256735471'); ?>
        <link rel="stylesheet" href="<?php echo e(asset('css/flatpickr.min.css')); ?>">
        <script src="<?php echo e(asset('js/flatpickr.min.js')); ?>"></script>
        <script src="<?php echo e(asset('js/chart.umd.min.js')); ?>"></script>
    <?php endif; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            setTimeout(() => {
                if (window.Alpine && Alpine.store('sidebar')) {
                    Alpine.store('sidebar').isOpen = false;
                }
            }, 200);
        });

        window.cdCharts = function (initial) {
            const charts = {}; // kept outside Alpine reactivity on purpose
            const NG_GROUPS = ['', 'DS', 'DSH', 'SSC', 'SSR', 'OTH'];
            const catPalette = ['#3b82f6', '#f97316', '#10b981', '#8b5cf6', '#eab308', '#06b6d4', '#ef4444', '#64748b'];

            const make = (id, config) => {
                const el = document.getElementById(id);
                if (!el) return null;
                Chart.getChart(el)?.destroy();   // never reuse a busy canvas
                return (charts[id] = new Chart(el, config));                
            };

            // Distinct colour for every part number (golden-angle hue steps, no repeats)
            const partColor = (i) => `hsl(${Math.round((i * 137.508) % 360)}, 65%, ${i % 2 ? 45 : 58}%)`;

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

            const pct = { callback: v => v + '%' };

            // Bar per defect name (coloured by category) + standard line
            const detailChart = (id, src, colorOf, label, qtyLabel) => {
                if (!src) return;
                make(id, {
                    type: 'bar',
                    data: {
                        labels: src.labels,
                        datasets: [
                            { type: 'bar', label: `${label} ratio (%)`, data: src.ratio,
                              backgroundColor: src.cats.map(c => colorOf(c)), order: 2 },
                            { type: 'line', label: 'Standard', data: src.std,
                              borderColor: '#dc2626', backgroundColor: '#dc2626',
                              pointStyle: 'rect', pointRadius: 3, tension: 0, order: 1 },
                        ],
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: { position: 'bottom' },
                            tooltip: { callbacks: {
                                title: (items) => `${src.cats[items[0].dataIndex]} - ${items[0].label}`,
                                label: (c) => `${c.dataset.label}: ${Number(c.parsed.y).toFixed(2)}%`,
                                afterLabel: (c) => c.datasetIndex === 0
                                    ? `${qtyLabel}: ${Number(src.qty[c.dataIndex]).toLocaleString()}` : '',
                            } },
                        },
                        scales: {
                            x: { ticks: { autoSkip: false, maxRotation: 60, minRotation: 30 } },
                            y: { beginAtZero: true, title: { display: true, text: `${label} ratio %` }, ticks: pct },
                        },
                    },
                });
            };

            // Bar per category + standard line
            const sumChart = (id, src, label, qtyLabel) => {
                if (!src) return;
                make(id, {
                    type: 'bar',
                    data: {
                        labels: src.labels,
                        datasets: [
                            { type: 'bar', label: `${label} ratio (%)`, data: src.ratio, backgroundColor: '#3b82f6', order: 2 },
                            { type: 'line', label: 'Standard', data: src.std,
                              borderColor: '#dc2626', backgroundColor: '#dc2626',
                              pointStyle: 'rect', pointRadius: 3, tension: 0, order: 1 },
                        ],
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: { position: 'bottom' },
                            tooltip: { callbacks: {
                                label: (c) => `${c.dataset.label}: ${Number(c.parsed.y).toFixed(2)}%`,
                                afterLabel: (c) => c.datasetIndex === 0
                                    ? `${qtyLabel}: ${Number(src.qty[c.dataIndex]).toLocaleString()}` : '',
                            } },
                        },
                        scales: {
                            y: { beginAtZero: true, title: { display: true, text: `${label} ratio %` }, ticks: pct },
                        },
                    },
                });
            };

            const render = (d) => {
                // ---- Daily ----                
                make('cdDaily', {
                    type: 'bar',
                    data: {
                        labels: d.daily.labels,
                        datasets: [
                            { type: 'bar',  label: 'Output (pcs)', data: d.daily.output, backgroundColor: '#3b82f6', yAxisID: 'y', order: 2 },
                            { type: 'line', label: 'NG rate (%)',  data: d.daily.rate, borderColor: '#dc2626', backgroundColor: '#dc2626', yAxisID: 'y1', tension: .3, order: 1 },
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

                // ---- Output by division (stacked by part number) ----
                if (d.division) {
                    const divChart = make('cdDivision', {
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
                    buildLegend(divChart, 'cdDivisionLegend');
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

                // ---- Output by part number ----
                make('cdItems', {
                    type: 'bar',
                    data: { labels: d.items.labels, datasets: [{ label: 'Output (pcs)', data: d.items.output, backgroundColor: '#10b981' }] },
                    options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } },
                });

                // ---- NG share by part number ----
                make('cdNgItems', {
                    type: 'doughnut',
                    data: {
                        labels: d.ngItems.labels,
                        datasets: [{ data: d.ngItems.values, backgroundColor: ['#ef4444', '#f97316', '#eab308', '#8b5cf6', '#06b6d4', '#64748b'] }],
                    },
                    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } },
                });

                // ---- Category colours: same category = same colour in every chart ----
                const catColor = {};
                const colorOf = (c) => {
                    if (!(c in catColor)) catColor[c] = catPalette[Object.keys(catColor).length % catPalette.length];
                    return catColor[c];
                };

                // ---- NG ratio by category (ALL, DS, DSH, SSC, SSR, OTH) ----
                NG_GROUPS.forEach(s => {
                    detailChart('cdNgCategory' + s,    d['ngCategory' + s],    colorOf, 'NG', 'NG Qty');
                    sumChart   ('cdNgCategorySum' + s, d['ngCategorySum' + s], 'NG', 'NG Qty');
                });

                // ---- RWK ratio by category (ALL, DS, DSH, SSC, SSR, OTH) ----
                NG_GROUPS.forEach(s => {
                    detailChart('cdRwkCategory' + s,    d['rwkCategory' + s],    colorOf, 'RWK', 'RWK Qty');
                    sumChart   ('cdRwkCategorySum' + s, d['rwkCategorySum' + s], 'RWK', 'RWK Qty');
                });

                // ---- Customer ----
                make('cdCustomer', {
                    type: 'bar',
                    data: {
                        labels: d.customer.labels,
                        datasets: [
                            { type: 'bar',  label: 'Output (pcs)', data: d.customer.output, backgroundColor: '#6366f1', yAxisID: 'y' },
                            { type: 'line', label: 'NG rate (%)',  data: d.customer.rate, borderColor: '#dc2626', backgroundColor: '#dc2626', yAxisID: 'y1' },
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

        window.cdDatePicker = function (initial) {
            return {
                value: initial,
                fp: null,
                init() {
                    const start = () => {
                        if (!window.flatpickr) { return setTimeout(start, 100); }
                        this.fp = flatpickr(this.$refs.input, {
                            dateFormat: 'Y-m-d',   // value sent to Livewire
                            altInput: true,
                            altFormat: 'd-M-Y',    // what the user sees
                            allowInput: false,
                            defaultDate: this.value || null,
                            onChange: (dates, str) => { this.value = str; },
                        });
                        // keeps the picker in sync when setRange() changes the value
                        this.$watch('value', v => this.fp.setDate(v || null, false));
                    };
                    start();
                },
            };
        };
    </script>

    
    <div x-data="cdCharts(<?php echo \Illuminate\Support\Js::from($charts)->toHtml() ?>)" x-init="init()" @dashboard-updated.window="update($event.detail.charts)">

        
        <div class="cd-wrap">
            <div class="cd-hero">
                <div class="cd-hero-inner">
                    <div class="cd-hero-left">
                        <div class="cd-hero-icon">
                            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-presentation-chart-line'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                        </div>
                        <div>
                            <div class="cd-hero-eyebrow">Manufacturing Analytics</div>
                            <h1 class="cd-hero-title">
                                Production Output, <span>NG</span> and <span>Rework</span> Analysis Dashboard
                            </h1>
                        </div>
                    </div>

                    <div class="cd-hero-meta">
                        <span class="cd-chip">
                            <span class="cd-chip-label">Period</span>
                            <?php echo e(\Carbon\Carbon::parse($dateFrom)->format('d M Y')); ?> – <?php echo e(\Carbon\Carbon::parse($dateTo)->format('d M Y')); ?>

                        </span>
                        <span class="cd-chip">
                            <span class="cd-chip-label">Part</span>
                            <?php echo e($itemFilter ?: 'All'); ?>

                        </span>
                        <span class="cd-chip">
                            <span class="cd-chip-label">Customer</span>
                            <?php echo e($customerFilter ?: 'All'); ?>

                        </span>
                    </div>
                </div>
            </div>

            
            <div class="cd-card">
                <div class="cd-filters">
                    <div wire:ignore x-data="cdDatePicker(<?php if ((object) ('dateFrom') instanceof \Livewire\WireDirective) : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('dateFrom'->value()); ?>')<?php echo e('dateFrom'->hasModifier('live') ? '.live' : ''); ?><?php else : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('dateFrom'); ?>')<?php endif; ?>.live)" x-init="init()">
                        <label>From</label>
                        <input type="text" x-ref="input">
                    </div>
                    <div wire:ignore x-data="cdDatePicker(<?php if ((object) ('dateTo') instanceof \Livewire\WireDirective) : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('dateTo'->value()); ?>')<?php echo e('dateTo'->hasModifier('live') ? '.live' : ''); ?><?php else : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('dateTo'); ?>')<?php endif; ?>.live)" x-init="init()">
                        <label>To</label>
                        <input type="text" x-ref="input">
                    </div>
                    <div>
                        <label>Part Number</label>
                        <select wire:model.live="itemFilter">
                            <option value="">All Part Number</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $itemOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($opt['code']); ?>"><?php echo e($opt['name']); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </select>
                    </div>
                    <div>
                        <label>Customer</label>
                        <select wire:model.live="customerFilter">
                            <option value="">All customers</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $customerOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($c); ?>"><?php echo e($c); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </select>
                    </div>
                    <div class="cd-btn-row">
                        <button type="button" class="cd-btn" wire:click="setRange(1)">Today</button>
                        <button type="button" class="cd-btn" wire:click="setRange(7)">7 days</button>
                        <button type="button" class="cd-btn" wire:click="setRange(30)">30 days</button>
                        <button type="button" class="cd-btn" wire:click="setRange(90)">90 days</button>
                    </div>
                </div>
            </div>

            
            <div>
                <div class="cd-dashboard-heading cd-heading-gap">
                    <h2 class="cd-main-title">PRODUCTION OUTPUT AND WORK ORDER</h2>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                    ['SINGLE', 'single', 'SINGLE SIDE PRODUCTION', 'Single Side PCB'],
                    ['DOUBLE', 'double', 'DOUBLE SIDE PRODUCTION', 'Double Side PCB'],
                    ['OTHER',  'other',  'OTHER TYPE PRODUCTION',  'Other Type PCB'],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$key, $theme, $title, $caption]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="cd-section cd-section-<?php echo e($theme); ?>">
                        <div class="cd-section-header">
                            <div class="cd-section-title"><?php echo e($title); ?></div>
                            <div class="cd-section-caption">Production performance and work order summary for <?php echo e($caption); ?></div>
                        </div>
                        <div class="cd-grid cd-g5">
                            <div class="cd-card">
                                <div class="cd-label">Running Part No</div>
                                <div class="cd-value"><?php echo e(number_format($this->{'ttlProduct' . $key} ?? 0)); ?></div>
                            </div>
                            <div class="cd-card">
                                <div class="cd-label">Running Machine</div>
                                <div class="cd-value"><?php echo e(number_format($this->{'ttlMachine' . $key} ?? 0)); ?></div>
                            </div>
                            <div class="cd-card">
                                <div class="cd-label">Input Qty</div>
                                <div class="cd-value"><?php echo e(number_format($this->{'ttlInQty' . $key} ?? 0)); ?></div>
                            </div>
                            <div class="cd-card">
                                <div class="cd-label">Delivery Qty</div>
                                <div class="cd-value"><?php echo e(number_format($this->{'ttlOutQty' . $key} ?? 0)); ?></div>
                            </div>
                            <div class="cd-card">
                                <div class="cd-label">WIP Qty</div>
                                <div class="cd-value"><?php echo e(number_format($this->{'ttlWIPQty' . $key} ?? 0)); ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="cd-section cd-section-wo">
                    <div class="cd-section-header">
                        <div class="cd-section-title">WORK ORDER PROGRESS</div>
                        <div class="cd-section-caption">Work Order real-time tracking performance</div>
                    </div>
                    <div class="cd-grid cd-g5">
                        <div class="cd-card">
                            <div class="cd-label">Plan WO Qty</div>
                            <div class="cd-value"><?php echo e(number_format($ttlPlanQtyWO ?? 0)); ?></div>
                        </div>
                        <div class="cd-card">
                            <div class="cd-label">Input Qty</div>
                            <div class="cd-value"><?php echo e(number_format($ttlInQtyWO ?? 0)); ?></div>
                        </div>
                        <div class="cd-card">
                            <div class="cd-label">Delivery Qty</div>
                            <div class="cd-value"><?php echo e(number_format($ttlOutQtyWO ?? 0)); ?></div>
                        </div>
                        <div class="cd-card">
                            <div class="cd-label">Outstanding WO Qty</div>
                            <div class="cd-value"><?php echo e(number_format($ttlOSQtyWO ?? 0)); ?></div>
                        </div>
                        <div class="cd-card">
                            <div class="cd-label">Not yet Input Qty</div>
                            <div class="cd-value"><?php echo e(number_format($ttlNotInQtyWO ?? 0)); ?></div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="cd-dashboard-heading cd-heading-gap">
                <h2 class="cd-main-title">PRODUCTION, NG and KPIs</h2>
            </div>
            <div class="cd-grid cd-g5">
                <div class="cd-card">
                    <div class="cd-label">Factory Output</div>
                    <div class="cd-value"><?php echo e(number_format($kpi['output'])); ?></div>
                    <div class="cd-sub">pcs, at last process of each Part Number</div>
                </div>
                <div class="cd-card">
                    <div class="cd-label">Avg Daily Output</div>
                    <div class="cd-value"><?php echo e(number_format($kpi['avg_daily'])); ?></div>
                    <div class="cd-sub">pcs per production day</div>
                </div>
                <div class="cd-card">
                    <div class="cd-label">Total NG</div>
                    <div class="cd-value cd-bad"><?php echo e(number_format($kpi['ng'])); ?></div>
                    <div class="cd-sub">pcs, all processes</div>
                </div>
                <div class="cd-card">
                    <div class="cd-label">NG Rate</div>
                    <div class="cd-value <?php echo e($kpi['ng_rate'] > $kpi['alert_pct'] ? 'cd-bad' : 'cd-ok'); ?>"><?php echo e(number_format($kpi['ng_rate'], 2)); ?>%</div>
                    <div class="cd-sub">NG ÷ input, target ≤ <?php echo e($kpi['alert_pct']); ?>%</div>
                </div>
                <div class="cd-card">
                    <div class="cd-label">Part Number Produced</div>
                    <div class="cd-value"><?php echo e($kpi['items']); ?></div>
                    <div class="cd-sub">in selected period</div>
                </div>
            </div>

            
            <div class="cd-dashboard-heading cd-heading-gap">
                <h2 class="cd-main-title">DAILY OUTPUT, NG AND REWORK RATE</h2>
            </div>
            <div class="cd-card">
                <div class="cd-title">Detail</div>
                <div class="cd-chart" wire:ignore><canvas id="cdDaily"></canvas></div>
            </div>

            
            
            <div class="cd-dashboard-heading cd-heading-gap">
                <h2 class="cd-main-title">OUTPUT BY DIVISION</h2>
            </div>
            <div class="cd-card">
                <div class="cd-title">Output Qty by Division and Part Number</div>
                <div class="cd-chart-row">
                    <div class="cd-chart" wire:ignore><canvas id="cdDivision"></canvas></div>
                    <div class="cd-legend" id="cdDivisionLegend" wire:ignore></div>
                </div>
            </div>

            
            <div class="cd-dashboard-heading cd-heading-gap">
                <h2 class="cd-main-title">OUTPUT BY ALL PROCESS</h2>
            </div>
            <div class="cd-card">
                <div class="cd-title">Detail</div>
                <div class="cd-chart" wire:ignore><canvas id="cdProcessOutput"></canvas></div>
            </div>

            
            <div class="cd-dashboard-heading cd-heading-gap">
                <h2 class="cd-main-title">OUTPUT AND NG SHARE BY PART NUMBER</h2>
            </div>
            <div class="cd-grid cd-g2">
                <div class="cd-card">
                    <div class="cd-title">Output by Part Number</div>
                    <div class="cd-chart" wire:ignore><canvas id="cdItems"></canvas></div>
                </div>
                <div class="cd-card">
                    <div class="cd-title">NG Share by Part Number</div>
                    <div class="cd-chart" wire:ignore><canvas id="cdNgItems"></canvas></div>
                </div>
            </div>

            
            <div class="cd-dashboard-heading cd-heading-gap">
                <h2 class="cd-main-title">NG RATIO BY CATEGORY</h2>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                ''    => 'ALL',
                'DS'  => 'DOUBLE SIDE',
                'DSH' => 'DOUBLE SIDE HASL',
                'SSC' => 'SINGLE SIDE CARBON',
                'SSR' => 'SINGLE SIDE REGULAR',
                'OTH' => 'OTHER',
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $suffix => $groupName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="cd-grid cd-g2">
                    <div class="cd-card">
                        <div class="cd-title"><?php echo e($groupName); ?> - Detail</div>
                        <div class="cd-chart" wire:ignore><canvas id="cdNgCategory<?php echo e($suffix); ?>"></canvas></div>
                    </div>
                    <div class="cd-card">
                        <div class="cd-title"><?php echo e($groupName); ?> - Summary</div>
                        <div class="cd-chart" wire:ignore><canvas id="cdNgCategorySum<?php echo e($suffix); ?>"></canvas></div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <div class="cd-dashboard-heading cd-heading-gap">
                <h2 class="cd-main-title">REWORK RATIO BY CATEGORY</h2>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                ''    => 'ALL',
                'DS'  => 'DOUBLE SIDE',
                'DSH' => 'DOUBLE SIDE HASL',
                'SSC' => 'SINGLE SIDE CARBON',
                'SSR' => 'SINGLE SIDE REGULAR',
                'OTH' => 'OTHER',
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $suffix => $groupName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="cd-grid cd-g2">
                    <div class="cd-card">
                        <div class="cd-title"><?php echo e($groupName); ?> - Detail</div>
                        <div class="cd-chart" wire:ignore><canvas id="cdRwkCategory<?php echo e($suffix); ?>"></canvas></div>
                    </div>
                    <div class="cd-card">
                        <div class="cd-title"><?php echo e($groupName); ?> - Summary</div>
                        <div class="cd-chart" wire:ignore><canvas id="cdRwkCategorySum<?php echo e($suffix); ?>"></canvas></div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <div class="cd-dashboard-heading cd-heading-gap">
                <h2 class="cd-main-title">PRODUCTION OUTPUT BY CUSTOMER</h2>
            </div>
            <div class="cd-grid cd-g2">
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
                            <tr class="<?php echo e($r['ng_rate'] > $kpi['alert_pct'] ? 'cd-row-alert' : ''); ?>">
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

            
            <div class="cd-dashboard-heading cd-heading-gap">
                <h2 class="cd-main-title">PRODUCTION OUTPUT BY PART NUMBER</h2>
            </div>
            <div class="cd-grid cd-g2">
                <div class="cd-card">
                    <div class="cd-title">Part Number Summary</div>
                    <table class="cd-table">
                        <thead><tr><th>Part Number</th><th>Last process</th><th class="num">Output</th><th class="num">NG</th><th class="num">NG %</th></tr></thead>
                        <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $itemRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="<?php echo e($r['ng_rate'] > $kpi['alert_pct'] ? 'cd-row-alert' : ''); ?>">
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
                            <tr class="<?php echo e($r['ng_rate'] > $kpi['alert_pct'] ? 'cd-row-alert' : ''); ?>">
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
<?php endif; ?>
<?php /**PATH D:\website\mais-wellbest\resources\views/filament/pages/company-dashboard.blade.php ENDPATH**/ ?>