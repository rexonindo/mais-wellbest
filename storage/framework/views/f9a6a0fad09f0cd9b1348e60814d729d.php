<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Division Output Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; }

        .title { font-size: 16px; font-weight: bold; text-align: center; margin: 0 0 10px; }

        table.info { border-collapse: collapse; margin-bottom: 12px; }
        table.info td { border: none; padding: 1px 6px 1px 0; }
        table.info td.label { font-weight: bold; width: 80px; }

        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #999; padding: 3px 5px; }
        table.data thead th { background: #e5e7eb; }
        table.data thead { display: table-header-group; } /* repeat header on each page */
        table.data tr { page-break-inside: avoid; }
        .num { text-align: right; }
        table.data tfoot td { font-weight: bold; background: #f3f4f6; }
    </style>
</head>
<body>
    <div class="title">DIVISION OUTPUT REPORT</div>

    <table class="info">
        <tr>
            <td class="label">Printed</td>
            <td>: <?php echo e(now()->format('Y-m-d H:i')); ?></td>
        </tr>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $filters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td class="label"><?php echo e($label); ?></td>
                <td>: <?php echo e(filled($value) ? $value : 'All'); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </table>

    <table class="data">
        <thead>
            <tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $columns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $heading): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th><?php echo e($heading); ?></th>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = array_keys($columns); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($field === 'out_qty_pcs'): ?>
                            <td class="num"><?php echo e(number_format((float) $row->{$field})); ?></td>
                        <?php else: ?>
                            <td><?php echo e($row->{$field}); ?></td>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="<?php echo e(count($columns) - 1); ?>">TOTAL</td>
                <td class="num"><?php echo e(number_format($data->sum(fn ($r) => (float) $r->out_qty_pcs))); ?></td>
            </tr>
        </tfoot>
    </table>
</body>
</html><?php /**PATH D:\website\mais-wellbest\resources\views/pdf/div-output-report.blade.php ENDPATH**/ ?>