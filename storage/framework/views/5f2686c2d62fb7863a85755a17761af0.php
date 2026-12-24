<?php $__env->startSection('content'); ?>
<h3>House <?php echo e($house->name); ?>: Collect Rent</h3>
<p class="text-muted">You can record payments for your house. Ask the admin to correct a wrong entry.</p>

<div class="card shadow-sm p-3 mb-3">
    <h5>Record Payment</h5>
    <form method="POST" action="<?php echo e(route('member.lead.store')); ?>" class="row g-2">
        <?php echo csrf_field(); ?>
        <div class="col-md-4">
            <select name="member_id" class="form-select" required>
                <option value="">Select Member</option>
                <?php $__currentLoopData = $rows->where('member.house_id', $house->id); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($row['member']->id); ?>"><?php echo e($row['member']->user->name); ?> (pending ₹<?php echo e(number_format($row['pending'])); ?>)</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-2"><input type="number" name="amount" class="form-control" placeholder="Amount ₹" min="1" required></div>
        <div class="col-md-2"><input type="date" name="paid_on" class="form-control" value="<?php echo e(date('Y-m-d')); ?>" max="<?php echo e(date('Y-m-d')); ?>" required></div>
        <div class="col-md-2">
            <select name="mode" class="form-select">
                <?php $__currentLoopData = \App\Models\Payment::MODES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mode): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($mode); ?>"><?php echo e(strtoupper($mode)); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-success w-100">Save Payment</button></div>
        <div class="col-12"><input type="text" name="note" class="form-control" placeholder="Note (optional)"></div>
    </form>
</div>

<div class="card shadow-sm p-3 mb-3">
    <h5>Dues for <?php echo e($month); ?></h5>
    <?php echo $__env->make('partials.status-table', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>

<div class="card shadow-sm p-3">
    <h5>House Payments</h5>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-light"><tr><th>Date</th><th>Member</th><th>Amount</th><th>Mode</th><th>Recorded by</th><th>Note</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr><td><?php echo e($p->paid_on); ?></td><td><?php echo e($p->member->user->name); ?></td><td>₹<?php echo e(number_format($p->amount)); ?></td><td><?php echo e(strtoupper($p->mode)); ?></td><td><?php echo e($p->collector->name ?? '-'); ?></td><td><?php echo e($p->note ?? '-'); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="text-center text-muted">No payments yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\rent-app\resources\views/member/house.blade.php ENDPATH**/ ?>