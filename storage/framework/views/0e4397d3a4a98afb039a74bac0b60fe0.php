<?php $__env->startSection('title', 'Bulk Salary Upload'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    <?php echo e(__('Bulk Salary Upload')); ?>

                </h2>
                <div class="text-muted mt-1">
                    <?php echo e(__('Upload salary data for multiple employees at once')); ?>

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
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                <polyline points="7 11 12 16 17 11" />
                                <line x1="12" y1="4" x2="12" y2="16" />
                            </svg>
                            <?php echo e(__('Upload Salary Data')); ?>

                        </h3>
                    </div>
                    <div class="card-body">
                        <form action="<?php echo e(route('employee-salary.process-bulk')); ?>" method="POST" enctype="multipart/form-data" id="uploadForm">
                            <?php echo csrf_field(); ?>

                            <div class="mb-3">
                                <label class="form-label required"><?php echo e(__('Effective Date')); ?></label>
                                <input type="date" class="form-control <?php $__errorArgs = ['effective_from'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       name="effective_from" value="<?php echo e(now()->format('Y-m-d')); ?>" required>
                                <?php $__errorArgs = ['effective_from'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                <small class="form-hint">New salary structure will be effective from this date for all employees</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required"><?php echo e(__('Select Salary Components to Update')); ?></label>
                                <div class="row">
                                    <?php $__currentLoopData = $components; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $component): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-md-4 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="components[]" value="<?php echo e($component->id); ?>" id="comp_<?php echo e($component->id); ?>" checked>
                                                <label class="form-check-label" for="comp_<?php echo e($component->id); ?>">
                                                    <?php echo e($component->name); ?>

                                                    <?php if($component->component_type == 'basic'): ?>
                                                        <span class="badge bg-primary ms-1">Basic</span>
                                                    <?php elseif($component->component_type == 'allowance'): ?>
                                                        <span class="badge bg-success ms-1">Allowance</span>
                                                    <?php elseif($component->component_type == 'deduction'): ?>
                                                        <span class="badge bg-danger ms-1">Deduction</span>
                                                    <?php endif; ?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                                <small class="form-hint">Select which components you want to update in this upload</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required"><?php echo e(__('Upload File')); ?></label>
                                <input type="file" class="form-control <?php $__errorArgs = ['file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       name="file" accept=".csv,.xlsx,.xls" required>
                                <?php $__errorArgs = ['file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                <small class="form-hint">Supported formats: CSV, Excel (.xlsx, .xls). Maximum size: 5MB</small>
                            </div>

                            
                            <div class="alert alert-info mt-3">
                                <h5 class="mb-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 8v4l3 3" />
                                    </svg>
                                    <?php echo e(__('File Format Instructions')); ?>

                                </h5>
                                <ul class="mb-0">
                                    <li><strong>First column must be <code>employee_code</code></strong> - This is required and must match existing employee codes</li>
                                    <li><strong>Second column can be <code>employee_name</code></strong> - Optional, for reference only</li>
                                    <li><strong>Each selected salary component should have its own column</strong> - Use the exact component name as column header</li>
                                    <li><strong>Example column headers:</strong> employee_code, employee_name, Basic Salary, House Allowance, Transport Allowance</li>
                                    <li><strong>Enter the actual amount in TZS</strong> - Use numbers only, no commas (e.g., 500000 not 500,000)</li>
                                    <li><strong>Leave amount blank or 0</strong> if the component does not apply to the employee</li>
                                    <li><strong>Save as CSV (UTF-8)</strong> before uploading for best compatibility</li>
                                </ul>
                            </div>

                            <div class="alert alert-warning mt-3">
                                <h5 class="mb-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <circle cx="12" cy="12" r="9" />
                                        <line x1="12" y1="8" x2="12" y2="12" />
                                        <line x1="12" y1="16" x2="12.01" y2="16" />
                                    </svg>
                                    <?php echo e(__('Important Notes')); ?>

                                </h5>
                                <ul class="mb-0">
                                    <li>This will replace all existing salary structures for the uploaded employees with the new effective date</li>
                                    <li>Previous salary structures will be archived in the history</li>
                                    <li>Only selected components will be updated - others remain unchanged</li>
                                    <li>If an employee is not in the file, their salary structure remains unchanged</li>
                                    <li>Invalid rows will be skipped with error messages shown in the result</li>
                                </ul>
                            </div>

                            <div class="form-footer mt-4">
                                <a href="<?php echo e(route('employee-salary.download-sample')); ?>" class="btn btn-outline-info me-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                        <polyline points="7 11 12 16 17 11" />
                                        <line x1="12" y1="4" x2="12" y2="16" />
                                    </svg>
                                    <?php echo e(__('Download Sample Template')); ?>

                                </a>
                                <button type="submit" class="btn btn-primary" id="submitBtn">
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
                <h5 class="modal-title"><?php echo e(__('Import Results')); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="location.reload()"></button>
            </div>
            <div class="modal-body">
                <?php if(session('import_result.success') > 0): ?>
                    <div class="alert alert-success">
                        <strong><?php echo e(__('Successfully imported:')); ?></strong> <?php echo e(session('import_result.success')); ?> employees
                    </div>
                <?php endif; ?>
                <?php if(session('import_result.failed') > 0): ?>
                    <div class="alert alert-danger">
                        <strong><?php echo e(__('Failed:')); ?></strong> <?php echo e(session('import_result.failed')); ?> employees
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
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal" onclick="location.reload()"><?php echo e(__('Close')); ?></button>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var modal = document.getElementById('resultModal');
        if (modal) {
            setTimeout(function() {
                modal.style.display = 'none';
                location.reload();
            }, 5000);
        }
    });
</script>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('page-scripts'); ?>
<script>
    // Form submission loading state
    document.getElementById('uploadForm')?.addEventListener('submit', function() {
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Processing...';
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\employee-salary-management\bulk-upload.blade.php ENDPATH**/ ?>