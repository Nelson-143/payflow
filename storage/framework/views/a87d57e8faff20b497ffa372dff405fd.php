<?php $__env->startSection('title', 'Upload Attendance'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    <?php echo e(__('Upload Attendance')); ?>

                </h2>
                <div class="text-muted mt-1">
                    <?php echo e(__('Upload attendance data from Excel or CSV file')); ?>

                </div>
            </div>
        </div>

        <?php echo $__env->make('partials._breadcrumbs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Upload File</h3>
                    </div>
                    <div class="card-body">
                        <form action="<?php echo e(route('attendance.process-upload')); ?>" method="POST" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>

                            <div class="mb-3">
                                <label class="form-label required">Attendance Date</label>
                                <input type="date" class="form-control" name="date" value="<?php echo e(now()->format('Y-m-d')); ?>" required>
                                <small class="form-hint">The date for which attendance is being recorded</small>
                            </div>

                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="overwrite" id="overwrite" value="1">
                                    <label class="form-check-label" for="overwrite">
                                        <?php echo e(__('Overwrite Existing Records')); ?>

                                    </label>
                                </div>
                                <small class="form-hint">If checked, existing attendance for this date will be replaced. If unchecked, only missing records will be added.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required">Upload File</label>
                                <input type="file" class="form-control" name="file" accept=".csv,.xlsx,.xls" required>
                                <small class="form-hint">Supported formats: CSV, Excel (.xlsx, .xls). Maximum size: 5MB</small>
                            </div>

                            <div class="alert alert-info">
                                <h5>File Format Instructions:</h5>
                                <ul class="mb-0">
                                    <li><strong>employee_code</strong> - Required. Must match existing employee codes</li>
                                    <li><strong>status</strong> - One of: present, absent, late, half_day, holiday, leave</li>
                                    <li><strong>check_in</strong> - Time in HH:MM format (e.g., 08:30)</li>
                                    <li><strong>check_out</strong> - Time in HH:MM format (e.g., 17:00)</li>
                                    <li><strong>notes</strong> - Optional comments</li>
                                </ul>
                            </div>

                            <div class="form-footer">
                                <a href="<?php echo e(route('attendance.download-sample')); ?>" class="btn btn-outline-info me-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                        <polyline points="7 11 12 16 17 11" />
                                        <line x1="12" y1="4" x2="12" y2="16" />
                                    </svg>
                                    <?php echo e(__('Download Sample Template')); ?>

                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                        <polyline points="7 11 12 16 17 11" />
                                        <line x1="12" y1="4" x2="12" y2="16" />
                                    </svg>
                                    <?php echo e(__('Upload & Process')); ?>

                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if(session('import_result')): ?>
<div class="modal modal-blur fade show" id="resultModal" tabindex="-1" role="dialog" style="display: block;">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Import Results</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="location.reload()"></button>
            </div>
            <div class="modal-body">
                <?php if(session('import_result.success') > 0): ?>
                    <div class="alert alert-success">
                        <strong>Successfully imported:</strong> <?php echo e(session('import_result.success')); ?> employees
                    </div>
                <?php endif; ?>
                <?php if(session('import_result.failed') > 0): ?>
                    <div class="alert alert-danger">
                        <strong>Failed:</strong> <?php echo e(session('import_result.failed')); ?> employees
                        <?php if(count(session('import_result.errors')) > 0): ?>
                            <ul class="mt-2 mb-0">
                                <?php $__currentLoopData = session('import_result.errors'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal" onclick="location.reload()">Close</button>
            </div>
        </div>
    </div>
</div>
<script>
    setTimeout(function() {
        const modal = document.getElementById('resultModal');
        if (modal) modal.style.display = 'none';
        location.reload();
    }, 5000);
</script>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\attendance\upload.blade.php ENDPATH**/ ?>