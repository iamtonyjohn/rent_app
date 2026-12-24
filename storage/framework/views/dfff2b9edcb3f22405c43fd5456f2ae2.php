<?php $__env->startSection('content'); ?>
<h1>House <?php echo e($house->name); ?>: Rent Report</h1>
<div class="muted"><?php echo e($house->address); ?> · Owner: <?php echo e($house->owner->name ?? '-'); ?> · Period: <?php echo e($from); ?> to <?php echo e($to); ?></div>

<h2>Member summary</h2>
<table>
    <thead><tr><th>Member</th><th class="r">Opening balance</th><th class="r">Dues</th><th class="r">Paid</th><th class="r">Closing balance</th></tr></thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr><td><?php echo e($r['name']); ?></td><td class="r">₹<?php echo e(number_format($r['opening'])); ?></td><td class="r">₹<?php echo e(number_format($r['dueTotal'])); ?></td><td class="r">₹<?php echo e(number_format($r['paidTotal'])); ?></td><td class="r">₹<?php echo e(number_format($r['closing'])); ?></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5">No records.</td></tr>
        <?php endif; ?>
        <tr><th>Total</th><th class="r">₹<?php echo e(number_format($total['opening'])); ?></th><th class="r">₹<?php echo e(number_format($total['dueTotal'])); ?></th><th class="r">₹<?php echo e(number_format($total['paidTotal'])); ?></th><th class="r">₹<?php echo e(number_format($total['closing'])); ?></th></tr>
    </tbody>
</table>

<h2>Payments in this period</h2>
<table>
    <thead><tr><th>Date</th><th>Member</th><th>Mode</th><th>Note</th><th class="r">Amount</th></tr></thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $total['payments']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr><td><?php echo e($p->paid_on); ?></td><td><?php echo e($p->member->user->name); ?></td><td><?php echo e(strtoupper($p->mode)); ?></td><td><?php echo e($p->note); ?></td><td class="r">₹<?php echo e(number_format($p->amount)); ?></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5">No payments.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php if($bills->isNotEmpty()): ?>
    <h2>Electricity bills</h2>
    <table>
        <thead><tr><th>Month</th><th>Units</th><th class="r">Amount</th></tr></thead>
        <tbody>
            <?php $__currentLoopData = $bills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr><td><?php echo e($b->month); ?></td><td><?php echo e($b->units ?? '-'); ?></td><td class="r">₹<?php echo e(number_format($b->amount, 2)); ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('reports.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\rent-app\resources\views/reports/house.blade.php ENDPATH**/ ?>