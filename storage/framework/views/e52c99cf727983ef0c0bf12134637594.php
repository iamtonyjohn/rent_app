<?php $__env->startSection('content'); ?>
<h3>Member Dashboard</h3>

<?php if(! $member): ?>
    <div class="card p-3 shadow-sm mt-3">Your member profile is not set up yet. Please contact the admin.</div>
<?php else: ?>
    <?php $balance = $dues->sum('amount_due') - $payments->sum('amount'); ?>

    <div class="row g-2">
        <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>Pending</h6><h4 class="text-danger">₹<?php echo e(number_format(max(0, $balance))); ?></h4></div></div>
        <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>Total Paid</h6><h4 class="text-success">₹<?php echo e(number_format($payments->sum('amount'))); ?></h4></div></div>
        <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>Extra paid (credit)</h6><h4>₹<?php echo e(number_format(max(0, -$balance))); ?></h4></div></div>
        <div class="col-6 col-md-3"><div class="card p-3 shadow-sm"><h6>Advance (deposit)</h6><h4>₹<?php echo e(number_format($member->advance_amount)); ?></h4></div></div>
    </div>

    <?php if($leads): ?>
        <a href="<?php echo e(route('member.lead.index')); ?>" class="btn btn-success mt-3">Collect rent for my house</a>
    <?php endif; ?>

    <div class="card p-3 shadow-sm mt-3" id="profile">
        <h5>My Profile</h5>
        <dl class="row mb-0">
            <?php $__currentLoopData = [
                'Name' => auth()->user()->name,
                'Phone' => auth()->user()->phone,
                'House' => $member->house ? 'House ' . $member->house->name : '-',
                'Job' => $member->job_details,
                'Emergency contact' => trim($member->emergency_name . ' ' . $member->emergency_phone),
                'Aadhaar' => $member->aadhaar_last4 ? 'XXXX XXXX ' . $member->aadhaar_last4 : null,
                'Joined on' => $member->joined_on,
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <dt class="col-sm-3"><?php echo e($label); ?></dt><dd class="col-sm-9"><?php echo e($value ?: '-'); ?></dd>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </dl>
        <?php $__currentLoopData = $member->documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div><a href="<?php echo e(route('documents.view', [$member->id, $doc->type])); ?>" target="_blank">View my <?php echo e(str_replace('_', ' ', $doc->type)); ?></a></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="card p-3 shadow-sm mt-3">
        <h5>My Dues</h5>
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="table-light"><tr><th>Month</th><th>Type</th><th>Amount</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $dues; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr><td><?php echo e($d->month); ?></td><td><?php echo e(ucfirst($d->type)); ?></td><td>₹<?php echo e(number_format($d->amount_due)); ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="3" class="text-center text-muted">No dues yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card p-3 shadow-sm mt-3" id="payments">
        <h5>Payment History</h5>
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="table-light"><tr><th>Date</th><th>Amount</th><th>Mode</th><th>Note</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr><td><?php echo e($p->paid_on); ?></td><td>₹<?php echo e(number_format($p->amount)); ?></td><td><?php echo e(strtoupper($p->mode)); ?></td><td><?php echo e($p->note ?? '-'); ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="4" class="text-center text-muted">No payments yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\rent-app\resources\views/dashboard/member.blade.php ENDPATH**/ ?>