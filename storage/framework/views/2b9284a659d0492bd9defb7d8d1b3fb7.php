<?php $__env->startSection('content'); ?>
<h3>Monthly Dues & Electricity</h3>


<div class="card shadow-sm p-3 mt-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="small">Month</label>
            <input type="month" name="month" class="form-control" value="<?php echo e($month); ?>">
        </div>
        <div class="col-md-4">
            <label class="small">House</label>
            <select name="house_id" class="form-select">
                <option value="">All Houses</option>
                <?php $__currentLoopData = $houses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($h->id); ?>" <?php echo e($selectedHouse == $h->id ? 'selected' : ''); ?>>House <?php echo e($h->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-4">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm p-3">
            <h6>Generate Rent Dues</h6>
            <form method="POST" action="<?php echo e(route('admin.dues.generate')); ?>" class="row g-2 mt-1">
                <?php echo csrf_field(); ?>
                <div class="col-6">
                    <select name="house_id" class="form-select" required>
                        <option value="">Select House</option>
                        <?php $__currentLoopData = $houses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($h->id); ?>">House <?php echo e($h->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-4">
                    <input type="month" name="month" class="form-control" value="<?php echo e($month); ?>" required>
                </div>
                <div class="col-2">
                    <button class="btn btn-success w-100">Go</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm p-3">
            <h6>Add Electricity Bill (Equal Split)</h6>
            <form method="POST" action="<?php echo e(route('admin.dues.electricity')); ?>" class="row g-2 mt-1">
                <?php echo csrf_field(); ?>
                <div class="col-4">
                    <select name="house_id" class="form-select" required>
                        <option value="">House</option>
                        <?php $__currentLoopData = $houses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($h->id); ?>">House <?php echo e($h->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-3">
                    <input type="month" name="month" class="form-control" value="<?php echo e($month); ?>" required>
                </div>
                <div class="col-3">
                    <input type="number" name="amount" class="form-control" placeholder="Bill ₹" required>
                </div>
                <div class="col-2">
                    <button class="btn btn-warning w-100">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card shadow-sm p-3">
    <h5>Dues for <?php echo e($month); ?></h5>
    <div class="table-responsive mt-2">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>House</th>
                    <th>Member</th>
                    <th>Type</th>
                    <th>Amount Due</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $dues; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>House <?php echo e($d->house->name ?? '-'); ?></td>
                    <td><?php echo e($d->member->user->name ?? '-'); ?></td>
                    <td><span class="badge bg-<?php echo e($d->type === 'rent' ? 'primary' : 'warning text-dark'); ?>"><?php echo e(ucfirst($d->type)); ?></span></td>
                    <td>₹<?php echo e(number_format($d->amount_due)); ?></td>
                    <td class="text-nowrap">
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#editDue<?php echo e($d->id); ?>">Edit</button>
                        <form method="POST" action="<?php echo e(route('admin.dues.destroy', $d)); ?>" class="d-inline" onsubmit="return confirm('Delete this due?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                <tr class="collapse" id="editDue<?php echo e($d->id); ?>">
                    <td colspan="5" class="bg-light">
                        <form method="POST" action="<?php echo e(route('admin.dues.update', $d)); ?>" class="d-flex gap-2">
                            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                            <input type="number" name="amount_due" class="form-control" value="<?php echo e($d->amount_due); ?>" min="0" required>
                            <button class="btn btn-success">Save</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5" class="text-center text-muted">No dues for this month yet. Click Generate.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card shadow-sm p-3 mt-4">
    <h5>Electricity Bills for <?php echo e($month); ?></h5>
    <?php $__empty_1 = true; $__currentLoopData = $bills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="d-flex flex-wrap gap-2 align-items-center mt-2">
            <strong>House <?php echo e($bill->house->name); ?></strong>
            <form method="POST" action="<?php echo e(route('admin.bills.update', $bill)); ?>" class="d-flex gap-2">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <input type="number" step="0.01" min="1" name="amount" class="form-control form-control-sm" value="<?php echo e($bill->amount); ?>" required>
                <input type="number" min="0" name="units" class="form-control form-control-sm" value="<?php echo e($bill->units); ?>" placeholder="Units">
                <button class="btn btn-sm btn-outline-primary">Save</button>
            </form>
            <form method="POST" action="<?php echo e(route('admin.bills.destroy', $bill)); ?>" onsubmit="return confirm('Delete this bill and the member dues made from it?')">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-muted mb-0">No bills for this month.</p>
    <?php endif; ?>
</div>

<div class="card shadow-sm p-3 mt-4">
    <h5>Fixed Shares</h5>
    <p class="small text-muted">A member with a fixed share pays that amount; the rest of the rent is split among the others. Saving the same member and month again changes it.</p>
    <form method="POST" action="<?php echo e(route('admin.dues.share')); ?>" class="row g-2">
        <?php echo csrf_field(); ?>
        <div class="col-md-5">
            <select name="member_id" class="form-select" required>
                <option value="">Select Member</option>
                <?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($m->id); ?>"><?php echo e($m->user->name); ?> (House <?php echo e($m->house->name ?? '-'); ?>)</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-3"><input type="number" name="fixed_amount" class="form-control" placeholder="Fixed ₹" min="1" required></div>
        <div class="col-md-3"><input type="month" name="effective_from" class="form-control" value="<?php echo e($month); ?>" required></div>
        <div class="col-md-1"><button class="btn btn-success w-100">Save</button></div>
    </form>
    <?php $__currentLoopData = $shares; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $share): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="d-flex justify-content-between align-items-center border-top pt-2 mt-2">
            <span><?php echo e($share->member->user->name); ?>: ₹<?php echo e(number_format($share->fixed_amount)); ?> from <?php echo e($share->effective_from); ?></span>
            <form method="POST" action="<?php echo e(route('admin.shares.destroy', $share)); ?>" onsubmit="return confirm('Delete this fixed share?')">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\rent-app\resources\views/admin/dues/index.blade.php ENDPATH**/ ?>