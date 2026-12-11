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
            height: calc(100vh - 5rem);   /* 5rem ≈ Filament topbar + page padding */
            display: flex; flex-direction: column;
            padding: 0 8px; margin-top: -10px; overflow: hidden;
        }

        /* ===== Main title ===== */
        .cd-heading { flex: 0 0 auto; margin: 0 0 4px; }
        .cd-main-title {
            text-align: center; font-size: clamp(16px, 2.6vh, 24px); font-weight: 800;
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
            text-align: center; font-size: clamp(9px, 1.2vh, 11px); font-weight: 600;
            letter-spacing: 2px; color: #64748b; margin: -2px 0 4px;
        }
        .dark .cd-main-subtitle { color: #94a3b8; }

        /* ===== Date (top-right, same row as the title) ===== */
        .cd-heading { position: relative; }
        .cd-date {
            position: absolute;
            top: 2px;
            right: 8px;
            font-size: clamp(11px, 1.7vh, 15px);   /* smaller than the title */
            font-weight: 700;
            letter-spacing: .06em;
            color: #1e40af;
            white-space: nowrap;
        }
        .dark .cd-date { color: #93c5fd; }

        @media (max-width: 768px) {
            .cd-date { position: static; text-align: right; margin-bottom: 2px; }
        }        

        /* ===== Sections: share the remaining height equally ===== */
        .cd-section {
            flex: 1 1 0; min-height: 0; display: flex; flex-direction: column;
            background: var(--section-bg); border: 1px solid var(--card-border);
            border-left: 4px solid var(--section-color); border-radius: 10px;
            padding: 6px 10px; margin-bottom: 6px;
        }
        .cd-section:last-child { margin-bottom: 0; }
        .cd-section-header { flex: 0 0 auto; margin-bottom: 4px; padding-bottom: 2px; border-bottom: 1px solid #e5e7eb; }
        .cd-section-title   { font-size: clamp(11px, 1.7vh, 14px); font-weight: 700; letter-spacing: .04em; color: var(--section-color); }
        .cd-section-caption { font-size: clamp(9px, 1.2vh, 11px); color: #6b7280; }

        /* ===== Cards: fill the section height ===== */
        .cd-grid { flex: 1 1 0; min-height: 0; display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 8px; }
        .cd-card {
            display: flex; flex-direction: column; justify-content: center;
            background: var(--card-bg); border: 1px solid var(--card-border); border-radius: 8px;
            padding: .25rem .75rem; transition: transform .2s ease, box-shadow .2s ease;
        }
        .cd-card:hover { transform: translateY(-2px); box-shadow: 0 3px 8px rgba(0, 0, 0, .08); }
        .cd-label { font-size: clamp(.6rem, 1.3vh, .75rem); text-transform: uppercase; letter-spacing: .04em; color: #6b7280; margin-bottom: 2px; }
        .cd-value { font-size: clamp(1.1rem, 3.4vh, 1.9rem); font-weight: 700; line-height: 1.1; color: var(--value-color); }
        .dark .cd-label { color: #e5e7eb; }

        /* ===== Themes ===== */
        .cd-section-single { --section-color: #2563eb; --section-bg: #eff6ff; --card-bg: #f8fbff; --card-border: #bfdbfe; --value-color: #1d4ed8; }
        .cd-section-double { --section-color: #059669; --section-bg: #ecfdf5; --card-bg: #f6fef9; --card-border: #a7f3d0; --value-color: #047857; }
        .cd-section-other  { --section-color: #7c3aed; --section-bg: #f5f3ff; --card-bg: #faf9ff; --card-border: #ddd6fe; --value-color: #6d28d9; }
        .cd-section-wo     { --section-color: #d97706; --section-bg: #fffbeb; --card-bg: #fffdf5; --card-border: #fde68a; --value-color: #b45309; }
        .dark .cd-section-single { --section-bg: #172554; --card-bg: #1e293b; --card-border: #1e40af; }
        .dark .cd-section-double { --section-bg: #022c22; --card-bg: #12352c; --card-border: #047857; }
        .dark .cd-section-other  { --section-bg: #2e1065; --card-bg: #3b1f6e; --card-border: #6d28d9; }
        .dark .cd-section-wo     { --section-bg: #422006; --card-bg: #3b2a12; --card-border: #92400e; }

        /* ===== Short screens: hide captions ===== */
        @media (max-height: 800px) {
            .cd-section-caption { display: none; }
        }

        /* ===== Phones: normal scrolling ===== */
        @media (max-width: 768px) {
            .cd-wrap { height: auto; overflow: visible; }
            .cd-section { flex: none; }
            .cd-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .cd-main-title { letter-spacing: .5px; }
            .cd-main-title::after { width: 100px; }
        }
    </style>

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
                '/wellbest/company-dashboard-e',
                '/wellbest/company-dashboard-e',
                '/wellbest/company-dashboard-e',
                '/wellbest/company-dashboard-e',
                '/wellbest/company-dashboard-e',
                '/wellbest/company-dashboard-e',
            ];
            const SWITCH_MS = 30 * 1000;

            const index = pages.indexOf(window.location.pathname.replace(/\/+$/, ''));
            if (index === -1) return;

            setTimeout(() => {
                window.location.href = pages[(index + 1) % pages.length];
            }, SWITCH_MS);
        });
    </script>

    <?php
        $sections = [
            ['single', 'SINGLE SIDE PRODUCTION', 'Production performance and work order summary for Single Side PCB', [
                'Running Part No' => $ttlProductSINGLE,
                'Running Machine' => $ttlMachineSINGLE,
                'Input Qty'       => $ttlInQtySINGLE,
                'Delivery Qty'    => $ttlOutQtySINGLE,
                'WIP Qty'         => $ttlWIPQtySINGLE,
            ]],
            ['double', 'DOUBLE SIDE PRODUCTION', 'Production performance and work order summary for Double Side PCB', [
                'Running Part No' => $ttlProductDOUBLE,
                'Running Machine' => $ttlMachineDOUBLE,
                'Input Qty'       => $ttlInQtyDOUBLE,
                'Delivery Qty'    => $ttlOutQtyDOUBLE,
                'WIP Qty'         => $ttlWIPQtyDOUBLE,
            ]],
            ['other', 'OTHER TYPE PRODUCTION', 'Production performance and work order summary for Other Type PCB', [
                'Running Part No' => $ttlProductOTHER,
                'Running Machine' => $ttlMachineOTHER,
                'Input Qty'       => $ttlInQtyOTHER,
                'Delivery Qty'    => $ttlOutQtyOTHER,
                'WIP Qty'         => $ttlWIPQtyOTHER,
            ]],
            ['wo', 'WORK ORDER PROGRESS', 'Work Order real-time tracking performance', [
                'Plan WO Qty'        => $ttlPlanQtyWO,
                'Input Qty'          => $ttlInQtyWO,
                'Delivery Qty'       => $ttlOutQtyWO,
                'Outstanding WO Qty' => $ttlOSQtyWO,
                'Not yet Input Qty'  => $ttlNotInQtyWO,
            ]],
        ];
    ?>

    <div class="cd-wrap">
        <div class="cd-heading">
            <div class="cd-date"><?php echo e(now()->format('d M Y')); ?></div>
            <h2 class="cd-main-title">PRODUCTION OUTPUT AND WORK ORDER</h2>
            <div class="cd-main-subtitle">CURRENT MONTH PRODUCTION MONITORING</div>
        </div>        

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$theme, $title, $caption, $cards]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="cd-section cd-section-<?php echo e($theme); ?>">
                <div class="cd-section-header">
                    <div class="cd-section-title"><?php echo e($title); ?></div>
                    <div class="cd-section-caption"><?php echo e($caption); ?></div>
                </div>
                <div class="cd-grid">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="cd-card">
                            <div class="cd-label"><?php echo e($label); ?></div>
                            <div class="cd-value"><?php echo e(number_format($value ?? 0)); ?></div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<?php endif; ?><?php /**PATH D:\website\mais-wellbest\resources\views/filament/pages/company-dashboard-a.blade.php ENDPATH**/ ?>