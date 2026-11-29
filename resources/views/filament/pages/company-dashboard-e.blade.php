<x-filament::page>

    <style>
        .cd-wrap { padding: 0 8px 5px; margin-top: -10px; }

        /* ===== Page title ===== */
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

        /* ===== Section heading (NG / Rework) ===== */
        .cd-block-title {
            font-size: 16px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase;
            color: #1d4ed8; border-left: 4px solid #2563eb; padding: 2px 0 2px 10px;
            margin: 20px 0 10px;
        }
        .dark .cd-block-title { color: #93c5fd; }

        /* ===== Chart cards: 2 per row ===== */
        .cd-grid { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fit, minmax(420px, 1fr)); margin-bottom: 1rem; }
        .cd-card { background: #fff; border: 1px solid #e5e7eb; border-radius: .75rem; padding: 1rem 1.25rem; }
        .dark .cd-card { background: #18181b; border-color: #27272a; }
        .cd-title { font-weight: 600; margin-bottom: .75rem; }
        .cd-chart { position: relative; height: 300px; }

        /* ===== Phones ===== */
        @media (max-width: 768px) {
            .cd-main-title { font-size: 18px; letter-spacing: .5px; }
            .cd-main-title::after { width: 100px; }
            .cd-grid { grid-template-columns: 1fr; }
        }
    </style>

    @once
        <script src="{{ asset('js/chart.umd.min.js') }}"></script>
    @endonce

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Collapse the sidebar
            setTimeout(() => {
                if (window.Alpine && Alpine.store('sidebar')) {
                    Alpine.store('sidebar').isOpen = false;
                }
            }, 200);

            // Rotate dashboard pages (only for users with the "dashboard" role)
            if (!@json(auth()->user()?->hasRole('dashboard') ?? false)) return;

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
            const NG_GROUPS  = ['', 'DS', 'DSH', 'SSC', 'SSR', 'OTH'];
            const catPalette = ['#3b82f6', '#f97316', '#10b981', '#8b5cf6', '#eab308', '#06b6d4', '#ef4444', '#64748b'];
            const pct        = { callback: v => v + '%' };

            const make = (id, config) => {
                const el = document.getElementById(id);
                if (!el) return;
                Chart.getChart(el)?.destroy();   // never reuse a busy canvas
                new Chart(el, config);
            };

            const standardLine = (src) => ({
                type: 'line', label: 'Standard', data: src.std,
                borderColor: '#dc2626', backgroundColor: '#dc2626',
                pointStyle: 'rect', pointRadius: 3, tension: 0, order: 1,
            });

            // Bar per defect name (coloured by category) + standard line
            const detailChart = (id, src, colorOf, label, qtyLabel) => {
                if (!src) return;
                make(id, {
                    type: 'bar',
                    data: {
                        labels: src.labels,
                        datasets: [
                            { type: 'bar', label: `${label} ratio (%)`, data: src.ratio,
                              backgroundColor: src.cats.map(colorOf), order: 2 },
                            standardLine(src),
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
                            standardLine(src),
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
                // Same category = same colour in every chart
                const catColor = {};
                const colorOf = (c) => {
                    if (!(c in catColor)) catColor[c] = catPalette[Object.keys(catColor).length % catPalette.length];
                    return catColor[c];
                };

                NG_GROUPS.forEach(s => {
                    detailChart('cdNgCategory' + s,     d['ngCategory' + s],     colorOf, 'NG',  'NG Qty');
                    sumChart   ('cdNgCategorySum' + s,  d['ngCategorySum' + s],  'NG',  'NG Qty');
                    detailChart('cdRwkCategory' + s,    d['rwkCategory' + s],    colorOf, 'RWK', 'RWK Qty');
                    sumChart   ('cdRwkCategorySum' + s, d['rwkCategorySum' + s], 'RWK', 'RWK Qty');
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

    @php
        $groups = [
            ''    => 'ALL',
            'DS'  => 'DOUBLE SIDE',
            'DSH' => 'DOUBLE SIDE HASL',
            'SSC' => 'SINGLE SIDE CARBON',
            'SSR' => 'SINGLE SIDE REGULAR',
            'OTH' => 'OTHER',
        ];
        $blocks = [
            'Ng'  => 'NG RATIO BY CATEGORY',
            'Rwk' => 'REWORK RATIO BY CATEGORY',
        ];
    @endphp

    <div class="cd-wrap" x-data="cdCharts(@js($charts))" x-init="init()" @dashboard-updated.window="update($event.detail.charts)">
        <div class="cd-heading">
            <h2 class="cd-main-title">NG AND REWORK RATIO BY CATEGORY</h2>
            <div class="cd-main-subtitle">CURRENT MONTH PRODUCTION MONITORING</div>
        </div>

        @foreach ($blocks as $prefix => $heading)
            <h3 class="cd-block-title">{{ $heading }}</h3>

            @foreach ($groups as $suffix => $groupName)
                <div class="cd-grid">
                    <div class="cd-card">
                        <div class="cd-title">{{ $groupName }} - Detail</div>
                        <div class="cd-chart" wire:ignore><canvas id="cd{{ $prefix }}Category{{ $suffix }}"></canvas></div>
                    </div>
                    <div class="cd-card">
                        <div class="cd-title">{{ $groupName }} - Summary</div>
                        <div class="cd-chart" wire:ignore><canvas id="cd{{ $prefix }}CategorySum{{ $suffix }}"></canvas></div>
                    </div>
                </div>
            @endforeach
        @endforeach
    </div>
    
</x-filament::page>