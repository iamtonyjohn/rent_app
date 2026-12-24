<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        /* DejaVu Sans is bundled with dompdf and has the rupee sign */
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #222; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        h2 { font-size: 13px; margin: 18px 0 6px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 4px 6px; text-align: left; }
        th { background: #eee; }
        .r { text-align: right; }
        .muted { color: #666; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
    </style>
</head>
<body>
    <?php echo $__env->yieldContent('content'); ?>
    <p class="muted">Dues are counted by whole month. A negative balance means extra money was paid. Generated on <?php echo e(date('d M Y')); ?>.</p>
</body>
</html>
<?php /**PATH C:\laragon\www\rent-app\resources\views/reports/layout.blade.php ENDPATH**/ ?>