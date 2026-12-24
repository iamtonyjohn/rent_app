<div class="table-responsive">
    <table class="table table-bordered align-middle mb-0">
        <thead class="table-light">
            <tr><th>Member</th><th>Due this month</th><th>Pending (incl. earlier)</th><th>Status</th></tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($row['member']->user->name); ?></td>
                    <td>₹<?php echo e(number_format($row['due'])); ?></td>
                    <td>₹<?php echo e(number_format($row['pending'])); ?></td>
                    <td><?php echo $__env->make('partials.status', ['status' => $row['status']], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="4" class="text-center text-muted">No members.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php /**PATH C:\laragon\www\rent-app\resources\views/partials/status-table.blade.php ENDPATH**/ ?>