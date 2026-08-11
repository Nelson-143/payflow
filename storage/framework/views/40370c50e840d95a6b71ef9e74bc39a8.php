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
                        <h3 class="card-title">Upload Salary Data</h3>
                    </div>
                    <div class="card-body">
                        <form action="<?php echo e(route('employee-salary.process-bulk')); ?>" method="POST" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>

                            <div class="mb-3">
                                <label class="form-label required">Effective Date</label>
                                <input type="date" class="form-control" name="effective_from" value="<?php echo e(now()->format('Y-m-d')); ?>" required>
                                <small class="form-hint">New salary structure will be effective from this date for all employees</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required">Select Salary Components to Update</label>
                                <div class="row">
                                    <?php $__currentLoopData = $components; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $component): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-md-4 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="components[]" value="<?php echo e($component->id); ?>" id="comp_<?php echo e($component->id); ?>" checked>
                                                <label class="form-check-label" for="comp_<?php echo e($component->id); ?>">
                                                    <?php echo e($component->name); ?>

                                                    <?php if($component->component_type == 'basic'): ?>
                                                        <span class="badge bg-primary">Basic</span>
                                                    <?php elseif($component->component_type == 'allowance'): ?>
                                                        <span class="badge bg-success">Allowance</span>
                                                    <?php elseif($component->component_type == 'deduction'): ?>
                                                        <span class="badge bg-danger">Deduction</span>
                                                    <?php endif; ?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                                <small class="form-hint">Select which components you want to update in this upload</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required">Upload File</label>
                                <input type="file" class="form-control <?php $__errorArgs = ['file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="file" accept=".csv,.xlsx,.xls" required>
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

                            <div class="alert alert-info">
                                <h5>File Format Instructions:</h5>
                                <ul class="mb-0">
                                    <li>First column must be <strong>employee_code</strong> (required)</li>
                                    <li>Second column can be <strong>employee_name</strong> (optional, for reference)</li>
                                    <li>Each selected salary component should have its own column with the component name</li>
                                    <li>Example columns: employee_code, employee_name, Basic Salary (TZS), House Allowance (TZS)</li>
                                    <li>Enter the actual amount in TZS for each component</li>
                                    <li>Do not use commas in numbers (use 500000 instead of 500,000)</li>
                                </ul>
                            </div>

                            <div class="alert alert-warning">
                                <strong>Note:</strong> This will replace all existing salary structures for the uploaded employees with the new effective date. Previous structures will be archived.
                            </div>

                            <div class="form-footer">
                                <a href="<?php echo e(route('employee-salary.download-sample')); ?>" class="btn btn-outline-info me-2">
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\employee-salary\bulk-upload.blade.php ENDPATH**/ ?>