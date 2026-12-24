<?php $__env->startSection('content'); ?>
<h3>Admin Dashboard</h3>
<p class="text-muted">Manage everything from here.</p>
<div class="row g-2 mt-2">
    <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>Total Houses</h6><h4><?php echo e($houseCount); ?></h4></div></div>
    <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>Total Members</h6><h4><?php echo e($memberCount); ?></h4></div></div>
    <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>Total Collected</h6><h4>₹<?php echo e(number_format($collected)); ?></h4></div></div>
    <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>Total Pending</h6><h4>₹<?php echo e(number_format($pending)); ?></h4></div></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\rent-app\resources\views/dashboard/admin.blade.php ENDPATH**/ ?>