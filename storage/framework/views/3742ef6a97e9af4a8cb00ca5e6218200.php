<?php $__env->startSection('content'); ?>
<h3>Payments & Pending Balance</h3>


<!-- Filter -->
<div class="card shadow-sm p-3 mt-3 mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="small">House</label>
            <select name="house_id" class="form-select">
                <option value="">All Houses</option>
                <?php $__currentLoopData = $houses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($h->id); ?>" <?php echo e(request('house_id') == $h->id ? 'selected' : ''); ?>>House <?php echo e($h->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="small">Month</label>
            <input type="month" name="month" class="form-control" value="<?php echo e(request('month')); ?>">
        </div>
        <div class="col-md-4">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
    </form>
</div>

<!-- Record Payment -->
<div class="card shadow-sm p-3 mb-4">
    <h6>Record Payment (Full or Partial)</h6>
    <form method="POST" action="<?php echo e(route('admin.payments.store')); ?>" class="row g-2 mt-1">
        <?php echo csrf_field(); ?>
        <div class="col-md-4">
            <select name="member_id" class="form-select" required>
                <option value="">Select Member</option>
                <?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($m->id); ?>">
                        <?php echo e($m->user->name ?? '-'); ?> (House <?php echo e($m->house->name ?? '-'); ?>) - Pending: ₹<?php echo e(number_format($m->pendingAmount())); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-2">
            <input type="number" name="amount" class="form-control" placeholder="Amount ₹" required>
        </div>
        <div class="col-md-2">
            <input type="date" name="paid_on" class="form-control" value="<?php echo e(date('Y-m-d')); ?>" required>
        </div>
        <div class="col-md-2">
            <select name="mode" class="form-select">
                <option value="cash">Cash</option>
                <option value="upi">UPI</option>
                <option value="bank">Bank</option>
                <option value="cheque">Cheque</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-success w-100">Save Payment</button>
        </div>
        <div class="col-12">
            <input type="text" name="note" class="form-control" placeholder="Note (optional)">
        </div>
    </form>
</div>

<!-- Member Status Table -->
<div class="card shadow-sm p-3 mb-4">
    <h5>Member Pending Status</h5>
    <div class="table-responsive mt-2">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Member</th>
                    <th>House</th>
                    <th>Total Due</th>
                    <th>Total Paid</th>
                    <th>Pending</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $due = $m->totalDue();
                    $paid = $m->totalPaid();
                    $pending = $m->pendingAmount();
                    $status = $pending <= 0 ? 'Paid' : ($paid > 0 ? 'Partial' : 'Unpaid');
                    $badge = $status === 'Paid' ? 'success' : ($status === 'Partial' ? 'warning text-dark' : 'danger');
                ?>
                <tr>
                    <td><?php echo e($m->user->name ?? '-'); ?></td>
                    <td>House <?php echo e($m->house->name ?? '-'); ?></td>
                    <td>₹<?php echo e(number_format($due)); ?></td>
                    <td>₹<?php echo e(number_format($paid)); ?></td>
                    <td>₹<?php echo e(number_format($pending)); ?></td>
                    <td><span class="badge bg-<?php echo e($badge); ?>"><?php echo e($status); ?></span></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Payment History -->
<div class="card shadow-sm p-3">
    <h5>Payment History</h5>
    <div class="table-responsive mt-2">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Member</th>
                    <th>House</th>
                    <th>Amount</th>
                    <th>Mode</th>
                    <th>Note</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($p->paid_on); ?></td>
                    <td><?php echo e($p->member->user->name ?? '-'); ?></td>
                    <td>House <?php echo e($p->house->name ?? '-'); ?></td>
                    <td>₹<?php echo e(number_format($p->amount)); ?></td>
                    <td><?php echo e(strtoupper($p->mode)); ?></td>
                    <td><?php echo e($p->note ?? '-'); ?></td>
                    <td class="text-nowrap">
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#editPay<?php echo e($p->id); ?>">Edit</button>
                        <form class="d-inline" method="POST" action="<?php echo e(route('admin.payments.destroy', $p)); ?>" onsubmit="return confirm('Delete this payment?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                <tr class="collapse" id="editPay<?php echo e($p->id); ?>">
                    <td colspan="7" class="bg-light">
                        <form method="POST" action="<?php echo e(route('admin.payments.update', $p)); ?>" class="row g-2">
                            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                            <div class="col-md-3">
                                <select name="member_id" class="form-select" required>
                                    <?php $__currentLoopData = $allMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($m->id); ?>" <?php if($m->id === $p->member_id): echo 'selected'; endif; ?>><?php echo e($m->user->name); ?> (House <?php echo e($m->house->name ?? '-'); ?>)</option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-2"><input type="number" name="amount" class="form-control" value="<?php echo e($p->amount); ?>" min="1" required></div>
                            <div class="col-md-2"><input type="date" name="paid_on" class="form-control" value="<?php echo e($p->paid_on); ?>" required></div>
                            <div class="col-md-1">
                                <select name="mode" class="form-select">
                                    <?php $__currentLoopData = \App\Models\Payment::MODES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mode): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($mode); ?>" <?php if($mode === $p->mode): echo 'selected'; endif; ?>><?php echo e(strtoupper($mode)); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-3"><input type="text" name="note" class="form-control" value="<?php echo e($p->note); ?>" placeholder="Note"></div>
                            <div class="col-md-1"><button class="btn btn-success w-100">Save</button></div>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center text-muted">No payments yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\rent-app\resources\views/admin/payments/index.blade.php ENDPATH**/ ?>