<?php $__env->startSection('title', 'PayFlow needs your attention'); ?>
<?php $__env->startSection('code', $status); ?>
<?php $__env->startSection('message'); ?>
    <?php echo e($message); ?>

    <?php if($reference): ?><br><small>Support reference: <?php echo e($reference); ?></small><?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('errors::minimal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\errors\friendly.blade.php ENDPATH**/ ?>