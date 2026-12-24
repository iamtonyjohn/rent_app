<?php $__env->startSection('content'); ?>
<h3>PDF Reports</h3>

<?php $forms = []; 
    if ($houses->isNotEmpty()) $forms[] = ['House-wise Report', 'reports.house', 'house_id', $houses->mapWithKeys(fn ($h) => [$h->id => 'House ' . $h->name])];
    if ($members->isNotEmpty()) $forms[] = ['Member-wise Report', 'reports.member', 'member_id', $members->sortBy('user.name')->mapWithKeys(fn ($m) => [$m->id => $m->user->name . ' (House ' . ($m->house->name ?? '-') . ')'])];
?>

<?php $__empty_1 = true; $__currentLoopData = $forms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$title, $route, $field, $options]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="card shadow-sm p-3 mt-3">
        <h5><?php echo e($title); ?></h5>
        <form method="GET" action="<?php echo e(route($route)); ?>" class="row g-2 align-items-end">
            <div class="col-md-4">
                <select name="<?php echo e($field); ?>" class="form-select" required>
                    <?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($id); ?>"><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-3"><label class="small">From</label><input type="date" name="from" class="form-control" value="<?php echo e(date('Y-m-01')); ?>" required></div>
            <div class="col-md-3"><label class="small">To</label><input type="date" name="to" class="form-control" value="<?php echo e(date('Y-m-d')); ?>" required></div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Download PDF</button></div>
        </form>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="card shadow-sm p-3 mt-3">No reports are available for you yet.</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\rent-app\resources\views/reports/index.blade.php ENDPATH**/ ?>