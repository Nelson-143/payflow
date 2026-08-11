<?php $__env->startSection('title', 'Connect a biometric device'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none"><div class="container-xl"><a href="<?php echo e(route('biometric-devices.index')); ?>" class="text-muted"><i class="ti ti-arrow-left"></i> Devices</a><h1 class="page-title mt-2">Connect a biometric device</h1><p class="text-muted">Two short steps. Ask your IT person or device installer for the connection details if needed.</p></div></div>
<div class="page-body"><div class="container-xl"><div class="row justify-content-center"><div class="col-xl-8">
<?php echo $__env->make('partials.session', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<form action="<?php echo e(route('biometric-devices.store')); ?>" method="POST"><?php echo csrf_field(); ?>
    <div class="card mb-3"><div class="card-header"><span class="step-number">1</span><div><h3 class="card-title mb-0">Identify the device</h3><small class="text-muted">Give it a name your team will recognize.</small></div></div><div class="card-body"><div class="row g-3">
        <div class="col-md-7"><label class="form-label required">Device name</label><input name="device_name" value="<?php echo e(old('device_name')); ?>" class="form-control <?php $__errorArgs = ['device_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required placeholder="Example: Main office entrance"><?php $__errorArgs = ['device_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
        <div class="col-md-5"><label class="form-label required">Brand or system</label><select name="device_type" class="form-select" required><option value="zkteco">ZKTeco</option><option value="biotime">BioTime</option><option value="other">Other</option></select></div>
        <input type="hidden" name="sync_frequency" value="hourly"><input type="hidden" name="serial_number" value="<?php echo e(old('serial_number')); ?>">
    </div></div></div>

    <div class="card mb-3"><div class="card-header"><span class="step-number">2</span><div><h3 class="card-title mb-0">Enter connection details</h3><small class="text-muted">These are normally provided by the device installer.</small></div></div><div class="card-body"><div class="row g-3">
        <div class="col-md-8"><label class="form-label required">Device IP address</label><input name="ip_address" value="<?php echo e(old('ip_address')); ?>" class="form-control <?php $__errorArgs = ['ip_address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required placeholder="192.168.1.100"><div class="form-hint">The address shown in the device’s network settings.</div><?php $__errorArgs = ['ip_address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
        <div class="col-md-4"><label class="form-label required">Device port</label><input type="number" name="port" value="<?php echo e(old('port', 4370)); ?>" class="form-control" required></div>
        <div class="col-12"><hr><p class="fw-bold mb-1">Attendance database</p><p class="text-muted small">Where the device stores clock-in records.</p></div>
        <div class="col-md-4"><label class="form-label required">Database type</label><select name="db_type" id="db_type" class="form-select" required><option value="postgresql">PostgreSQL</option><option value="mysql">MySQL</option></select></div>
        <div class="col-md-5"><label class="form-label required">Database host</label><input name="db_host" value="<?php echo e(old('db_host', 'localhost')); ?>" class="form-control" required></div>
        <div class="col-md-3"><label class="form-label required">Port</label><input type="number" id="db_port" name="db_port" value="<?php echo e(old('db_port', 5432)); ?>" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label required">Database name</label><input name="db_name" value="<?php echo e(old('db_name')); ?>" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label required">Database username</label><input name="db_user" value="<?php echo e(old('db_user')); ?>" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label required">Database password</label><input type="password" name="db_password" class="form-control" required autocomplete="new-password"></div>
        <div class="col-12"><details><summary class="text-muted">Advanced option</summary><div class="mt-2 col-md-6"><label class="form-label">Table prefix</label><input name="db_table_prefix" value="<?php echo e(old('db_table_prefix')); ?>" class="form-control"><div class="form-hint">Leave empty unless your installer gave you one.</div></div></details></div>
    </div></div></div>
    <div class="d-flex justify-content-between align-items-center"><small class="text-muted"><i class="ti ti-lock"></i> The database password is encrypted.</small><div><a href="<?php echo e(route('biometric-devices.index')); ?>" class="btn btn-link text-dark">Cancel</a><button class="btn btn-primary">Connect device</button></div></div>
</form></div></div></div></div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('page-styles'); ?><style>.step-number{display:grid;place-items:center;width:34px;height:34px;border-radius:50%;background:#4ba600;color:#fff;font-weight:700;margin-right:12px}details summary{cursor:pointer}</style><?php $__env->stopPush(); ?>
<?php $__env->startPush('page-scripts'); ?><script>document.getElementById('db_type').addEventListener('change',function(){document.getElementById('db_port').value=this.value==='mysql'?3306:5432;});</script><?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\biometric-devices\create.blade.php ENDPATH**/ ?>