<?php $__env->startSection('content'); ?>
<h3>Houses & Rent</h3>


<!-- Add House Form -->
<div class="card shadow-sm p-3 mt-3 mb-4">
    <h5>Add New House</h5>
    <form method="POST" action="<?php echo e(route('admin.houses.store')); ?>" class="row g-2 mt-1">
        <?php echo csrf_field(); ?>
        <div class="col-md-3">
            <input type="text" name="name" class="form-control" placeholder="House Name (e.g. A)" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="address" class="form-control" placeholder="Address (optional)">
        </div>
        <div class="col-md-2">
            <select name="owner_id" class="form-select" required>
                <option value="">Select Owner</option>
                <?php $__currentLoopData = $owners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $owner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($owner->id); ?>"><?php echo e($owner->name); ?> (<?php echo e($owner->phone); ?>)</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-2">
            <input type="number" name="rent_amount" class="form-control" placeholder="Rent ₹" required>
        </div>
        <div class="col-md-2">
            <input type="month" name="effective_from" class="form-control" value="<?php echo e(date('Y-m')); ?>" required>
        </div>
        <div class="col-12 mt-2">
            <button class="btn btn-primary">Save House</button>
        </div>
    </form>
</div>

<!-- House List -->
<?php $__currentLoopData = $houses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $house): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="card shadow-sm p-3 mb-3">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">House <?php echo e($house->name); ?></h5>
            <small class="text-muted">Owner: <?php echo e($house->owner->name ?? '-'); ?> | Lead: <?php echo e($house->members->firstWhere('user_id', $house->lead_member_id)?->user->name ?? 'Not set'); ?> | <?php echo e($house->address); ?></small>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#editHouse<?php echo e($house->id); ?>">Edit</button>
            <button class="btn btn-sm btn-outline-success" data-bs-toggle="collapse" data-bs-target="#rentForm<?php echo e($house->id); ?>">Rent</button>
            <form method="POST" action="<?php echo e(route('admin.houses.destroy', $house)); ?>" onsubmit="return confirm('Delete this house?')">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
        </div>
    </div>

    <div class="mt-2">
        <strong>Current Rent:</strong>
        <?php
            $current = $house->rents->where('effective_from', '<=', date('Y-m'))->sortByDesc('effective_from')->first();
        ?>
        ₹<?php echo e(number_format($current->rent_amount ?? 0)); ?>

        <small class="text-muted">(from <?php echo e($current->effective_from ?? 'N/A'); ?>)</small>
    </div>

    <div class="collapse mt-3" id="editHouse<?php echo e($house->id); ?>">
        <form method="POST" action="<?php echo e(route('admin.houses.update', $house)); ?>" class="row g-2">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <div class="col-md-2"><label class="small">Name</label><input type="text" name="name" class="form-control" value="<?php echo e($house->name); ?>" required></div>
            <div class="col-md-3"><label class="small">Address</label><input type="text" name="address" class="form-control" value="<?php echo e($house->address); ?>"></div>
            <div class="col-md-3"><label class="small">Owner</label>
                <select name="owner_id" class="form-select" required>
                    <?php $__currentLoopData = $owners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $owner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($owner->id); ?>" <?php if($owner->id === $house->owner_id): echo 'selected'; endif; ?>><?php echo e($owner->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-3"><label class="small">Lead member</label>
                <select name="lead_member_id" class="form-select">
                    <option value="">Not set</option>
                    <?php $__currentLoopData = $house->members->filter->isActive(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($m->user_id); ?>" <?php if($m->user_id === $house->lead_member_id): echo 'selected'; endif; ?>><?php echo e($m->user->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-1 d-flex align-items-end"><button class="btn btn-success w-100">Save</button></div>
        </form>
    </div>

    <div class="collapse mt-3" id="rentForm<?php echo e($house->id); ?>">
        <form method="POST" action="<?php echo e(route('admin.houses.rent', $house)); ?>" class="row g-2">
            <?php echo csrf_field(); ?>
            <div class="col-md-3"><input type="number" name="rent_amount" class="form-control" placeholder="New Rent ₹" min="1" required></div>
            <div class="col-md-3"><input type="month" name="effective_from" class="form-control" required></div>
            <div class="col-md-4"><input type="text" name="note" class="form-control" placeholder="Note (optional)"></div>
            <div class="col-md-2"><button class="btn btn-success w-100">Add change</button></div>
        </form>

        <h6 class="mt-3">Rent history</h6>
        <?php $__currentLoopData = $house->rents->sortByDesc('effective_from'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="d-flex gap-2 mb-2 align-items-start">
                <form method="POST" action="<?php echo e(route('admin.rents.update', $rent)); ?>" class="row g-2 flex-grow-1">
                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                    <div class="col-4 col-md-3"><input type="number" name="rent_amount" class="form-control form-control-sm" value="<?php echo e($rent->rent_amount); ?>" min="1" required></div>
                    <div class="col-5 col-md-3"><input type="month" name="effective_from" class="form-control form-control-sm" value="<?php echo e($rent->effective_from); ?>" required></div>
                    <div class="col-md-4"><input type="text" name="note" class="form-control form-control-sm" value="<?php echo e($rent->note); ?>" placeholder="Note"></div>
                    <div class="col-3 col-md-2"><button class="btn btn-sm btn-outline-primary w-100">Save</button></div>
                </form>
                <form method="POST" action="<?php echo e(route('admin.rents.destroy', $rent)); ?>" onsubmit="return confirm('Delete this rent entry?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\rent-app\resources\views/admin/houses/index.blade.php ENDPATH**/ ?>