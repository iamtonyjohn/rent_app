<?php
    $user = auth()->user();
    $links = [['Dashboard', route($user->role . '.dashboard')]];

    if ($user->role === 'admin') {
        array_push($links,
            ['Owners', route('admin.owners.index')],
            ['Houses & Rent', route('admin.houses.index')],
            ['Members', route('admin.members.index')],
            ['Monthly Dues', route('admin.dues.index')],
            ['Payments', route('admin.payments.index')]);
    } elseif ($user->role === 'member') {
        array_push($links,
            ['My Profile', route('member.dashboard') . '#profile'],
            ['My Payments', route('member.dashboard') . '#payments']);
        if (\App\Models\House::ledBy($user)) $links[] = ['Collect Rent (Lead)', route('member.lead.index')];
    }
    $links[] = ['Reports (PDF)', route('reports.index')];
?>
<p class="small text-secondary mb-1"><?php echo e($user->name); ?> (<?php echo e(ucfirst($user->role)); ?>)</p>
<hr>
<?php $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $url]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <a href="<?php echo e($url); ?>" class="<?php echo e(url()->current() === $url ? 'active' : ''); ?>"><?php echo e($label); ?></a>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<hr>
<form method="POST" action="<?php echo e(route('logout')); ?>">
    <?php echo csrf_field(); ?>
    <button class="btn btn-danger btn-sm w-100">Logout</button>
</form>
<?php /**PATH C:\laragon\www\rent-app\resources\views/partials/nav.blade.php ENDPATH**/ ?>