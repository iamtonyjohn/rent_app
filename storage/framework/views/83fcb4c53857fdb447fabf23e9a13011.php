<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
    <h3 class="mb-0">Owner Dashboard</h3>
    <form method="GET" class="d-flex gap-2">
        <input type="month" name="month" class="form-control" value="<?php echo e($month); ?>">
        <button class="btn btn-primary">Show</button>
    </form>
</div>

<div class="row g-2 mt-2">
    <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>My Houses</h6><h4><?php echo e($houses->count()); ?></h4></div></div>
    <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>Collected in <?php echo e($month); ?></h6><h4>₹<?php echo e(number_format($houses->sum('collectedInMonth'))); ?></h4></div></div>
    <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>Total Collected</h6><h4 class="text-success">₹<?php echo e(number_format($houses->sum('collected'))); ?></h4></div></div>
    <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>Pending up to <?php echo e($month); ?></h6><h4 class="text-danger">₹<?php echo e(number_format($houses->sum('pending'))); ?></h4></div></div>
</div>

<?php $__empty_1 = true; $__currentLoopData = $houses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="card shadow-sm p-3 mt-3">
        <h5>House <?php echo e($item['house']->name); ?></h5>
        <p class="small text-muted mb-2">Rent ₹<?php echo e(number_format($item['rent'])); ?> · Total collected ₹<?php echo e(number_format($item['collected'])); ?> · Pending ₹<?php echo e(number_format($item['pending'])); ?></p>
        <p class="mb-2">
            <?php $__currentLoopData = ['Paid', 'Partial', 'Unpaid']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span class="me-3"><?php echo $__env->make('partials.status', ['status' => $status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php echo e($item['rows']->where('status', $status)->count()); ?></span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </p>
        <?php echo $__env->make('partials.status-table', ['rows' => $item['rows']], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="card shadow-sm p-3 mt-3">No houses are assigned to you yet.</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\rent-app\resources\views/dashboard/owner.blade.php ENDPATH**/ ?>