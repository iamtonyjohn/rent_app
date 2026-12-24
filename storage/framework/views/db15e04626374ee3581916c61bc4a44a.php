<?php $__env->startSection('content'); ?>
<h3>Owners</h3>

<div class="card shadow-sm p-3 mt-3 mb-4">
    <h5>Add Owner</h5>
    <form method="POST" action="<?php echo e(route('admin.owners.store')); ?>" class="row g-2">
        <?php echo csrf_field(); ?>
        <div class="col-md-4"><input type="text" name="name" class="form-control" placeholder="Name" required></div>
        <div class="col-md-3"><input type="text" name="phone" class="form-control" placeholder="Phone" required></div>
        <div class="col-md-3"><input type="password" name="password" class="form-control" placeholder="Login password (min 6)" autocomplete="new-password" required></div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Save</button></div>
    </form>
</div>

<?php $__currentLoopData = $owners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $owner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="card shadow-sm p-3 mb-2">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <div><strong><?php echo e($owner->name); ?></strong> <span class="text-muted"><?php echo e($owner->phone); ?> · <?php echo e($owner->houses_count); ?> house(s)</span></div>
        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#editOwner<?php echo e($owner->id); ?>">Edit</button>
            <form method="POST" action="<?php echo e(route('admin.owners.destroy', $owner)); ?>" onsubmit="return confirm('Delete this owner?')">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
        </div>
    </div>
    <div class="collapse mt-3" id="editOwner<?php echo e($owner->id); ?>">
        <form method="POST" action="<?php echo e(route('admin.owners.update', $owner)); ?>" class="row g-2">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <div class="col-md-4"><input type="text" name="name" class="form-control" value="<?php echo e($owner->name); ?>" required></div>
            <div class="col-md-3"><input type="text" name="phone" class="form-control" value="<?php echo e($owner->phone); ?>" required></div>
            <div class="col-md-3"><input type="password" name="password" class="form-control" placeholder="New password (blank = keep)" autocomplete="new-password"></div>
            <div class="col-md-2"><button class="btn btn-success w-100">Save</button></div>
        </form>
    </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\rent-app\resources\views/admin/owners/index.blade.php ENDPATH**/ ?>