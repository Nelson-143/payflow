<?php $__env->startSection('title', 'Attendance devices'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none"><div class="container-xl"><div class="d-flex align-items-center justify-content-between">
    <div><div class="text-muted text-uppercase small fw-bold">Attendance</div><h1 class="page-title">Biometric devices</h1><p class="text-muted mb-0">Connect a clocking device and let PayFlow bring attendance in automatically.</p></div>
    <a href="<?php echo e(route('biometric-devices.create')); ?>" class="btn btn-primary"><i class="ti ti-plus me-1"></i> Connect a device</a>
</div></div></div>

<div class="page-body"><div class="container-xl"><div class="row"><div class="col-lg-3"><?php echo $__env->make('profile.component.menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></div><div class="col-lg-9">
    <?php echo $__env->make('partials.session', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php if($devices->isEmpty()): ?>
        <div class="card"><div class="card-body text-center py-6"><div class="mb-3"><span class="avatar avatar-xl bg-green-lt"><i class="ti ti-fingerprint fs-1"></i></span></div><h2>No device connected</h2><p class="text-muted mx-auto" style="max-width:480px">Connect your office fingerprint or face-recognition device. You only need its network and database details.</p><a href="<?php echo e(route('biometric-devices.create')); ?>" class="btn btn-primary">Connect your first device</a></div></div>
    <?php else: ?>
        <div class="card"><div class="list-group list-group-flush">
        <?php $__currentLoopData = $devices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $device): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="list-group-item p-3"><div class="row align-items-center g-3">
                <div class="col-auto"><span class="avatar bg-green-lt"><i class="ti ti-fingerprint"></i></span></div>
                <div class="col"><a href="<?php echo e(route('biometric-devices.show', $device->uuid)); ?>" class="fw-bold text-reset"><?php echo e($device->device_name); ?></a><div class="text-muted small"><?php echo e(strtoupper($device->device_type)); ?><?php echo e($device->serial_number ? ' · '.$device->serial_number : ''); ?></div></div>
                <div class="col-md-3"><div class="small text-muted">Last attendance sync</div><div><?php echo e($device->last_sync_at ? $device->last_sync_at->diffForHumans() : 'Waiting for first sync'); ?></div></div>
                <div class="col-auto"><span class="badge bg-<?php echo e($device->is_active ? 'green' : 'secondary'); ?>-lt"><?php echo e($device->is_active ? 'Connected' : 'Paused'); ?></span></div>
                <div class="col-auto"><a href="<?php echo e(route('biometric-devices.show', $device->uuid)); ?>" class="btn btn-outline-dark">Setup</a></div>
            </div></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div></div><div class="mt-3"><?php echo e($devices->links()); ?></div>
        <div class="alert alert-success mt-3 mb-0"><i class="ti ti-shield-check me-1"></i> PayFlow keeps technical connection details inside each device’s setup page.</div>
    <?php endif; ?>
</div></div></div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\biometric-devices\index.blade.php ENDPATH**/ ?>