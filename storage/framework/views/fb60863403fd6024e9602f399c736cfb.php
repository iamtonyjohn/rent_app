<?php $__env->startSection('content'); ?>
<h1><?php echo e($member->user->name); ?>: Rent Statement</h1>
<div class="muted"><?php echo e($member->user->phone); ?> · House <?php echo e($member->house->name ?? '-'); ?> · Period: <?php echo e($from); ?> to <?php echo e($to); ?></div>

<h2>Summary</h2>
<table>
    <tr><th>Opening balance</th><th>Dues</th><th>Paid</th><th>Closing balance</th><th>Advance (deposit)</th></tr>
    <tr><td>₹<?php echo e(number_format($data['opening'])); ?></td><td>₹<?php echo e(number_format($data['dueTotal'])); ?></td><td>₹<?php echo e(number_format($data['paidTotal'])); ?></td><td>₹<?php echo e(number_format($data['closing'])); ?></td><td>₹<?php echo e(number_format($member->advance_amount)); ?></td></tr>
</table>

<h2>Dues</h2>
<table>
    <thead><tr><th>Month</th><th>House</th><th>Type</th><th class="r">Amount</th></tr></thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $data['dues']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr><td><?php echo e($d->month); ?></td><td><?php echo e($d->house->name ?? '-'); ?></td><td><?php echo e(ucfirst($d->type)); ?></td><td class="r">₹<?php echo e(number_format($d->amount_due)); ?></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="4">No dues.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<h2>Payments</h2>
<table>
    <thead><tr><th>Date</th><th>Mode</th><th>Note</th><th class="r">Amount</th></tr></thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $data['payments']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr><td><?php echo e($p->paid_on); ?></td><td><?php echo e(strtoupper($p->mode)); ?></td><td><?php echo e($p->note); ?></td><td class="r">₹<?php echo e(number_format($p->amount)); ?></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="4">No payments.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('reports.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\rent-app\resources\views/reports/member.blade.php ENDPATH**/ ?>