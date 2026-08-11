<?php $__env->startSection('title', 'Import Preview'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    <?php echo e(__('Import Preview & Mapping')); ?>

                </h2>
                <div class="text-muted mt-1">
                    <?php echo e(__('Map your CSV columns to system fields and review the data before importing')); ?>

                </div>
            </div>
        </div>

        <?php echo $__env->make('partials._breadcrumbs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <?php if(count($errors) > 0): ?>
            <div class="alert alert-danger mb-4">
                <h4><?php echo e(__('Validation Errors Found:')); ?></h4>
                <ul class="mb-0">
                    <?php $__currentLoopData = $errors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('employees.import.process')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                            <rect x="9" y="3" width="6" height="4" rx="2" />
                            <line x1="9" y1="12" x2="15" y2="12" />
                            <line x1="9" y1="16" x2="15" y2="16" />
                        </svg>
                        <?php echo e(__('Column Mapping')); ?>

                    </h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th><?php echo e(__('CSV Column')); ?></th>
                                    <th><?php echo e(__('Map To System Field')); ?></th>
                                    <th><?php echo e(__('Sample Data')); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $headers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $header): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $sample = isset($previewData[0][$header]) ? $previewData[0][$header] : '';
                                    ?>
                                    <tr>
                                        <td class="fw-bold"><?php echo e($header); ?></td>
                                        <td>
                                            <select name="mapping[<?php echo e($header); ?>]" class="form-select form-select-sm">
                                                <option value=""><?php echo e(__('-- Skip Column --')); ?></option>
                                                <optgroup label="<?php echo e(__('Required Fields')); ?>">
                                                    <option value="first_name" <?php echo e(str_contains(strtolower($header), 'first') ? 'selected' : ''); ?>>First Name *</option>
                                                    <option value="last_name" <?php echo e(str_contains(strtolower($header), 'last') ? 'selected' : ''); ?>>Last Name *</option>
                                                    <option value="branch_uuid" <?php echo e(str_contains(strtolower($header), 'branch') ? 'selected' : ''); ?>>Branch UUID *</option>
                                                    <option value="hire_date" <?php echo e(str_contains(strtolower($header), 'hire') || str_contains(strtolower($header), 'start') ? 'selected' : ''); ?>>Hire Date *</option>
                                                </optgroup>
                                                <optgroup label="<?php echo e(__('Personal Information')); ?>">
                                                    <option value="other_names">Other Names</option>
                                                    <option value="email">Email</option>
                                                    <option value="phone">Phone</option>
                                                    <option value="gender">Gender</option>
                                                    <option value="date_of_birth">Date of Birth</option>
                                                    <option value="marital_status">Marital Status</option>
                                                </optgroup>
                                                <optgroup label="<?php echo e(__('Employment Information')); ?>">
                                                    <option value="department_code">Department Code</option>
                                                    <option value="position_code">Position Code</option>
                                                    <option value="basic_salary">Basic Salary</option>
                                                </optgroup>
                                                <optgroup label="<?php echo e(__('Identification')); ?>">
                                                    <option value="national_id">National ID</option>
                                                    <option value="tax_id">TIN Number</option>
                                                </optgroup>
                                                <optgroup label="<?php echo e(__('Address')); ?>">
                                                    <option value="address">Address</option>
                                                    <option value="city">City</option>
                                                    <option value="region">Region</option>
                                                </optgroup>
                                                <optgroup label="<?php echo e(__('Bank Details')); ?>">
                                                    <option value="bank_name">Bank Name</option>
                                                    <option value="account_holder">Account Holder</option>
                                                    <option value="account_number">Account Number</option>
                                                </optgroup>
                                            </select>
                                        </td>
                                        <td><code><?php echo e(Str::limit($sample, 50)); ?></code></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 8v4l3 3" />
                        </svg>
                        <?php echo e(__('Data Preview (First 10 rows)')); ?>

                    </h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-vcenter table-bordered">
                            <thead>
                                <tr>
                                    <?php $__currentLoopData = $headers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $header): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <th><?php echo e($header); ?></th>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = array_slice($previewData, 0, 10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <?php $__currentLoopData = $headers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $header): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <td><?php echo e($row[$header] ?? ''); ?></td>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if(count($previewData) > 10): ?>
                        <div class="text-muted mt-3 text-center">
                            <?php echo e(__('Showing first 10 of')); ?> <?php echo e(count($previewData)); ?> <?php echo e(__('rows')); ?>

                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card">
                <div class="card-footer text-end">
                    <a href="<?php echo e(route('employees.import')); ?>" class="btn btn-outline-warning me-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                        <?php echo e(__('Cancel')); ?>

                    </a>
                    <button type="submit" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                            <polyline points="7 11 12 16 17 11" />
                            <line x1="12" y1="4" x2="12" y2="16" />
                        </svg>
                        <?php echo e(__('Confirm Import')); ?>

                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\employees\import-preview.blade.php ENDPATH**/ ?>