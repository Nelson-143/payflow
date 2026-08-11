<?php if($systemAnnouncement): ?>
    <div class="alert alert-<?php echo e($systemAnnouncement->style); ?> alert-dismissible mb-3" role="status">
        <div class="d-flex align-items-start">
            <div class="flex-fill">
                <?php if($systemAnnouncement->title): ?><div class="fw-bold mb-1"><?php echo e($systemAnnouncement->title); ?></div><?php endif; ?>
                <div><?php echo e($systemAnnouncement->message); ?></div>
            </div>
            <form method="POST" action="<?php echo e(route('announcements.dismiss', $systemAnnouncement->uuid)); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn-close" aria-label="Dismiss announcement"></button>
            </form>
        </div>
    </div>
<?php endif; ?>
<?php /**PATH C:\rstoresV1R\payflow\resources\views/components/system-announcement.blade.php ENDPATH**/ ?>