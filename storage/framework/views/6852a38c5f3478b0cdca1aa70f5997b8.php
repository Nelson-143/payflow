<?php $__env->startSection('title', 'Create Employee'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    <?php echo e(__('Create New Employee')); ?>

                </h2>
            </div>
        </div>

        <?php echo $__env->make('partials._breadcrumbs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row row-cards">
            <form action="<?php echo e(route('employees.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="row">
                    
                    <div class="col-lg-4">
                        
                        <div class="card mb-3">
                            <div class="card-body">
                                <h3 class="card-title">
                                    <?php echo e(__('Employee Photo')); ?>

                                </h3>

                                <div class="text-center mb-3">
                                    <img class="img-account-profile rounded-circle mb-2"
                                         src="<?php echo e(asset('assets/img/demo/user-placeholder.svg')); ?>"
                                         alt=""
                                         id="image-preview"
                                         style="width: 200px; height: 200px; object-fit: cover;" />
                                </div>

                                <div class="small font-italic text-muted mb-2 text-center">
                                    JPG or PNG no larger than 2 MB
                                </div>

                                <input class="form-control <?php $__errorArgs = ['passport_photo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       type="file"
                                       id="image"
                                       name="passport_photo"
                                       accept="image/*"
                                       onchange="previewImage();">

                                <?php $__errorArgs = ['passport_photo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback">
                                    <?php echo e($message); ?>

                                </div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                        
                        <div class="card">
                            <div class="card-body">
                                <h3 class="card-title">
                                    <?php echo e(__('Biometric & Identification')); ?>

                                </h3>

                                <div class="mb-3">
                                    <label for="biometric_id" class="form-label">
                                        <?php echo e(__('Biometric Device ID')); ?>

                                    </label>
                                    <input type="text"
                                           class="form-control <?php $__errorArgs = ['biometric_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           id="biometric_id"
                                           name="biometric_id"
                                           value="<?php echo e(old('biometric_id')); ?>"
                                           placeholder="Enter biometric ID from device">
                                    <small class="form-hint">The ID used in the biometric device for this employee</small>
                                    <?php $__errorArgs = ['biometric_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="mb-3">
                                    <label for="national_id" class="form-label">
                                        <?php echo e(__('National ID (NIDA)')); ?>

                                    </label>
                                    <input type="text"
                                           class="form-control <?php $__errorArgs = ['national_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           id="national_id"
                                           name="national_id"
                                           value="<?php echo e(old('national_id')); ?>"
                                           placeholder="Enter National ID number">
                                    <?php $__errorArgs = ['national_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="mb-3">
                                    <label for="tax_id" class="form-label">
                                        <?php echo e(__('TIN Number')); ?>

                                    </label>
                                    <input type="text"
                                           class="form-control <?php $__errorArgs = ['tax_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           id="tax_id"
                                           name="tax_id"
                                           value="<?php echo e(old('tax_id')); ?>"
                                           placeholder="Enter TIN number">
                                    <?php $__errorArgs = ['tax_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="col-lg-8">
                        
                        <div class="card mb-3">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <?php echo e(__('Personal Information')); ?>

                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="employee_code" class="form-label">
                                            <?php echo e(__('Employee Code')); ?>

                                        </label>
                                        <input type="text"
                                               class="form-control <?php $__errorArgs = ['employee_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               id="employee_code"
                                               name="employee_code"
                                               value="<?php echo e(old('employee_code')); ?>"
                                               placeholder="Auto-generated if empty">
                                        <small class="form-hint">Leave empty for auto-generation</small>
                                        <?php $__errorArgs = ['employee_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="branch_id" class="form-label required">
                                            <?php echo e(__('Branch/Location')); ?>

                                        </label>
                                        <select class="form-select <?php $__errorArgs = ['branch_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                id="branch_id"
                                                name="branch_id"
                                                required>
                                            <option value=""><?php echo e(__('Select Branch')); ?></option>
                                            <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($branch->id); ?>" <?php echo e(old('branch_id') == $branch->id ? 'selected' : ''); ?>>
                                                    <?php echo e($branch->name); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                        <?php $__errorArgs = ['branch_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="first_name" class="form-label required">
                                            <?php echo e(__('First Name')); ?>

                                        </label>
                                        <input type="text"
                                               class="form-control <?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               id="first_name"
                                               name="first_name"
                                               value="<?php echo e(old('first_name')); ?>"
                                               required>
                                        <?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="last_name" class="form-label required">
                                            <?php echo e(__('Last Name')); ?>

                                        </label>
                                        <input type="text"
                                               class="form-control <?php $__errorArgs = ['last_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               id="last_name"
                                               name="last_name"
                                               value="<?php echo e(old('last_name')); ?>"
                                               required>
                                        <?php $__errorArgs = ['last_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="other_names" class="form-label">
                                            <?php echo e(__('Other Names')); ?>

                                        </label>
                                        <input type="text"
                                               class="form-control <?php $__errorArgs = ['other_names'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               id="other_names"
                                               name="other_names"
                                               value="<?php echo e(old('other_names')); ?>"
                                               placeholder="Optional">
                                        <?php $__errorArgs = ['other_names'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="gender" class="form-label">
                                            <?php echo e(__('Gender')); ?>

                                        </label>
                                        <select class="form-select <?php $__errorArgs = ['gender'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                id="gender"
                                                name="gender">
                                            <option value=""><?php echo e(__('Select Gender')); ?></option>
                                            <option value="male" <?php echo e(old('gender') == 'male' ? 'selected' : ''); ?>><?php echo e(__('Male')); ?></option>
                                            <option value="female" <?php echo e(old('gender') == 'female' ? 'selected' : ''); ?>><?php echo e(__('Female')); ?></option>
                                        </select>
                                        <?php $__errorArgs = ['gender'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="date_of_birth" class="form-label">
                                            <?php echo e(__('Date of Birth')); ?>

                                        </label>
                                        <input type="date"
                                               class="form-control <?php $__errorArgs = ['date_of_birth'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               id="date_of_birth"
                                               name="date_of_birth"
                                               value="<?php echo e(old('date_of_birth')); ?>">
                                        <?php $__errorArgs = ['date_of_birth'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="marital_status" class="form-label">
                                            <?php echo e(__('Marital Status')); ?>

                                        </label>
                                        <select class="form-select <?php $__errorArgs = ['marital_status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                id="marital_status"
                                                name="marital_status">
                                            <option value=""><?php echo e(__('Select Status')); ?></option>
                                            <option value="single" <?php echo e(old('marital_status') == 'single' ? 'selected' : ''); ?>><?php echo e(__('Single')); ?></option>
                                            <option value="married" <?php echo e(old('marital_status') == 'married' ? 'selected' : ''); ?>><?php echo e(__('Married')); ?></option>
                                            <option value="divorced" <?php echo e(old('marital_status') == 'divorced' ? 'selected' : ''); ?>><?php echo e(__('Divorced')); ?></option>
                                            <option value="widowed" <?php echo e(old('marital_status') == 'widowed' ? 'selected' : ''); ?>><?php echo e(__('Widowed')); ?></option>
                                        </select>
                                        <?php $__errorArgs = ['marital_status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="card mb-3">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <?php echo e(__('Employment Information')); ?>

                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    
                                   <div class="col-md-4 mb-3">
                                    <label for="department_id" class="form-label">
                                        <?php echo e(__('Department')); ?>

                                    </label>
                                    <div class="input-group">
                                        <select class="form-select <?php $__errorArgs = ['department_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                id="department_id"
                                                name="department_id">
                                            <option value=""><?php echo e(__('Select Department')); ?></option>
                                            <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($department->id); ?>" <?php echo e(old('department_id') == $department->id ? 'selected' : ''); ?>>
                                                    <?php echo e($department->name); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                        <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#addDepartmentModal">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                        </button>
                                    </div>
                                    <?php $__errorArgs = ['department_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                    
                                  <div class="col-md-4 mb-3">
                                    <label for="position_id" class="form-label">
                                        <?php echo e(__('Position')); ?>

                                    </label>
                                    <div class="input-group">
                                        <select class="form-select <?php $__errorArgs = ['position_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                id="position_id"
                                                name="position_id">
                                            <option value=""><?php echo e(__('Select Position')); ?></option>
                                            <?php $__currentLoopData = $positions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $position): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($position->id); ?>" <?php echo e(old('position_id') == $position->id ? 'selected' : ''); ?>>
                                                    <?php echo e($position->title); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                        <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#addPositionModal">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                        </button>
                                    </div>
                                    <?php $__errorArgs = ['position_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="employment_status" class="form-label required">
                                            <?php echo e(__('Employment Status')); ?>

                                        </label>
                                        <select class="form-select <?php $__errorArgs = ['employment_status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                id="employment_status"
                                                name="employment_status"
                                                required>
                                            <option value="active" <?php echo e(old('employment_status') == 'active' ? 'selected' : ''); ?>><?php echo e(__('Active')); ?></option>
                                            <option value="on_leave" <?php echo e(old('employment_status') == 'on_leave' ? 'selected' : ''); ?>><?php echo e(__('On Leave')); ?></option>
                                            <option value="suspended" <?php echo e(old('employment_status') == 'suspended' ? 'selected' : ''); ?>><?php echo e(__('Suspended')); ?></option>
                                        </select>
                                        <?php $__errorArgs = ['employment_status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="hire_date" class="form-label required">
                                            <?php echo e(__('Hire Date')); ?>

                                        </label>
                                        <input type="date"
                                               class="form-control <?php $__errorArgs = ['hire_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               id="hire_date"
                                               name="hire_date"
                                               value="<?php echo e(old('hire_date')); ?>"
                                               required>
                                        <?php $__errorArgs = ['hire_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="card mb-3">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <?php echo e(__('Contact Information')); ?>

                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">
                                            <?php echo e(__('Email Address')); ?>

                                        </label>
                                        <input type="email"
                                               class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               id="email"
                                               name="email"
                                               value="<?php echo e(old('email')); ?>"
                                               placeholder="employee@company.com">
                                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">
                                            <?php echo e(__('Phone Number')); ?>

                                        </label>
                                        <input type="text"
                                               class="form-control <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               id="phone"
                                               name="phone"
                                               value="<?php echo e(old('phone')); ?>"
                                               placeholder="+255 XXX XXX XXX">
                                        <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                </div>

                                
                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <label class="form-label"><?php echo e(__('Emergency Contact')); ?></label>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <input type="text"
                                               class="form-control"
                                               name="emergency_name"
                                               value="<?php echo e(old('emergency_name')); ?>"
                                               placeholder="Full Name">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <input type="text"
                                               class="form-control"
                                               name="emergency_phone"
                                               value="<?php echo e(old('emergency_phone')); ?>"
                                               placeholder="Phone Number">
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <textarea name="emergency_address"
                                                  class="form-control"
                                                  rows="2"
                                                  placeholder="Emergency Contact Address"><?php echo e(old('emergency_address')); ?></textarea>
                                    </div>
                                </div>

                                
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="address" class="form-label">
                                            <?php echo e(__('Residential Address')); ?>

                                        </label>
                                        <textarea name="address"
                                                  id="address"
                                                  rows="3"
                                                  class="form-control <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                  placeholder="Physical address"><?php echo e(old('address')); ?></textarea>
                                        <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <input type="text"
                                               class="form-control"
                                               name="city"
                                               value="<?php echo e(old('city')); ?>"
                                               placeholder="City">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <input type="text"
                                               class="form-control"
                                               name="region"
                                               value="<?php echo e(old('region')); ?>"
                                               placeholder="Region">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <input type="text"
                                               class="form-control"
                                               name="postal_code"
                                               value="<?php echo e(old('postal_code')); ?>"
                                               placeholder="Postal Code">
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="card mb-3">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <?php echo e(__('Bank Information')); ?>

                                </h3>
                                <div class="card-actions">
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addBankModal">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <line x1="12" y1="5" x2="12" y2="19" />
                                            <line x1="5" y1="12" x2="19" y2="12" />
                                        </svg>
                                        <?php echo e(__('Add New Bank')); ?>

                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="bank_id" class="form-label">
                                            <?php echo e(__('Bank Name')); ?>

                                        </label>
                                        <select class="form-select <?php $__errorArgs = ['bank_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                id="bank_id"
                                                name="bank_id">
                                            <option value=""><?php echo e(__('Select Bank')); ?></option>
                                            <?php $__currentLoopData = $banks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($bank->id); ?>" <?php echo e(old('bank_id') == $bank->id ? 'selected' : ''); ?>>
                                                    <?php echo e($bank->name); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                        <?php $__errorArgs = ['bank_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="bank_branch" class="form-label">
                                            <?php echo e(__('Bank Branch')); ?>

                                        </label>
                                        <input type="text"
                                               class="form-control <?php $__errorArgs = ['bank_branch'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               id="bank_branch"
                                               name="bank_branch"
                                               value="<?php echo e(old('bank_branch')); ?>"
                                               placeholder="Branch name">
                                        <?php $__errorArgs = ['bank_branch'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="account_holder" class="form-label">
                                            <?php echo e(__('Account Holder Name')); ?>

                                        </label>
                                        <input type="text"
                                               class="form-control <?php $__errorArgs = ['account_holder'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               id="account_holder"
                                               name="account_holder"
                                               value="<?php echo e(old('account_holder')); ?>"
                                               placeholder="Name as on bank account">
                                        <?php $__errorArgs = ['account_holder'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="account_number" class="form-label">
                                            <?php echo e(__('Account Number')); ?>

                                        </label>
                                        <input type="text"
                                               class="form-control <?php $__errorArgs = ['account_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               id="account_number"
                                               name="account_number"
                                               value="<?php echo e(old('account_number')); ?>"
                                               placeholder="Bank account number">
                                        <?php $__errorArgs = ['account_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                </div>
                            </div>
                        </div>



                        
                       <?php if($portalEnabled): ?>
                        <div class="card mb-3">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <?php echo e(__('User Account')); ?>

                                </h3>
                                <div class="card-actions">
                                    <span class="badge bg-info">Portal Access Available</span>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input"
                                                   type="checkbox"
                                                   id="create_user_account"
                                                   name="create_user_account"
                                                   value="1"
                                                   <?php echo e(old('create_user_account') ? 'checked' : ''); ?>>
                                            <label class="form-check-label" for="create_user_account">
                                                <?php echo e(__('Create user account for this employee')); ?>

                                            </label>
                                        </div>
                                        <small class="form-hint">
                                            This will allow the employee to log into the system. A welcome email will be sent.
                                        </small>
                                    </div>
                                </div>

                                <div id="user_account_fields" style="display: <?php echo e(old('create_user_account') ? 'block' : 'none'); ?>;">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="username" class="form-label required">
                                                <?php echo e(__('Username')); ?>

                                            </label>
                                            <input type="text"
                                                   class="form-control <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                   id="username"
                                                   name="username"
                                                   value="<?php echo e(old('username')); ?>"
                                                   placeholder="Enter username">
                                            <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="user_email" class="form-label required">
                                                <?php echo e(__('Email')); ?>

                                            </label>
                                            <input type="email"
                                                   class="form-control <?php $__errorArgs = ['user_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                   id="user_email"
                                                   name="user_email"
                                                   value="<?php echo e(old('user_email')); ?>"
                                                   placeholder="user@company.com">
                                            <?php $__errorArgs = ['user_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="password" class="form-label required">
                                                <?php echo e(__('Password')); ?>

                                            </label>
                                            <input type="password"
                                                   class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                   id="password"
                                                   name="password"
                                                   placeholder="Enter password">
                                            <small class="form-hint">Leave empty for auto-generated password</small>
                                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="password_confirmation" class="form-label">
                                                <?php echo e(__('Confirm Password')); ?>

                                            </label>
                                            <input type="password"
                                                   class="form-control"
                                                   id="password_confirmation"
                                                   name="password_confirmation"
                                                   placeholder="Confirm password">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php else: ?>
                        
                        <div class="card mb-3">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <?php echo e(__('User Account')); ?>

                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <div class="d-flex">
                                        <div>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <circle cx="12" cy="12" r="9" />
                                                <line x1="12" y1="8" x2="12" y2="12" />
                                                <line x1="12" y1="16" x2="12.01" y2="16" />
                                            </svg>
                                        </div>
                                        <div class="ms-2">
                                            <strong><?php echo e(__('Portal Access Not Available')); ?></strong><br>
                                            <?php echo e(__('Your account does not have portal access enabled. Please contact your administrator to enable this feature.')); ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        
                        <div class="card">
                            <div class="card-footer text-end">
                                <button class="btn btn-primary" type="submit">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <line x1="12" y1="5" x2="12" y2="19" />
                                        <line x1="5" y1="12" x2="19" y2="12" />
                                    </svg>
                                    <?php echo e(__('Create Employee')); ?>

                                </button>

                                <a class="btn btn-outline-warning" href="<?php echo e(route('employees.index')); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <line x1="18" y1="6" x2="6" y2="18" />
                                        <line x1="6" y1="6" x2="18" y2="18" />
                                    </svg>
                                    <?php echo e(__('Cancel')); ?>

                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal modal-blur fade" id="addBankModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php echo e(__('Add New Bank')); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo e(route('banks.store')); ?>" method="POST" id="addBankForm">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="bank_name" class="form-label required"><?php echo e(__('Bank Name')); ?></label>
                        <input type="text" class="form-control" name="name" id="bank_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="bank_code" class="form-label"><?php echo e(__('Bank Code')); ?></label>
                        <input type="text" class="form-control" name="code" id="bank_code">
                    </div>
                    <div class="mb-3">
                        <label for="swift_code" class="form-label"><?php echo e(__('SWIFT Code')); ?></label>
                        <input type="text" class="form-control" name="swift_code" id="swift_code">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                        <?php echo e(__('Cancel')); ?>

                    </button>
                    <button type="submit" class="btn btn-primary ms-auto" id="submitBank">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                        <?php echo e(__('Add Bank')); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal modal-blur fade" id="addPositionModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php echo e(__('Add New Position')); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo e(route('positions.store')); ?>" method="POST" id="addPositionForm">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="position_title" class="form-label required"><?php echo e(__('Position Title')); ?></label>
                        <input type="text" class="form-control" name="title" id="position_title" required placeholder="e.g., Software Engineer">
                    </div>
                    <div class="mb-3">
                        <label for="position_department" class="form-label"><?php echo e(__('Department')); ?></label>
                        <select class="form-select" name="department_id" id="position_department">
                            <option value=""><?php echo e(__('Select Department (Optional)')); ?></option>
                            <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($dept->id); ?>"><?php echo e($dept->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="position_description" class="form-label"><?php echo e(__('Description')); ?></label>
                        <textarea class="form-control" name="description" id="position_description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal"><?php echo e(__('Cancel')); ?></button>
                    <button type="submit" class="btn btn-primary ms-auto" id="submitPosition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        <?php echo e(__('Add Position')); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal modal-blur fade" id="addDepartmentModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php echo e(__('Add New Department')); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo e(route('departments.store')); ?>" method="POST" id="addDepartmentForm">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="department_name" class="form-label required"><?php echo e(__('Department Name')); ?></label>
                        <input type="text" class="form-control" name="name" id="department_name" required placeholder="e.g., Engineering">
                    </div>
                    <div class="mb-3">
                        <label for="department_code" class="form-label"><?php echo e(__('Department Code')); ?></label>
                        <input type="text" class="form-control" name="code" id="department_code" placeholder="e.g., ENG">
                    </div>
                    <div class="mb-3">
                        <label for="department_description" class="form-label"><?php echo e(__('Description')); ?></label>
                        <textarea class="form-control" name="description" id="department_description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal"><?php echo e(__('Cancel')); ?></button>
                    <button type="submit" class="btn btn-primary ms-auto" id="submitDepartment">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        <?php echo e(__('Add Department')); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php if (! $__env->hasRenderedOnce('223e9fdb-9c42-4b0f-bb8a-c1e044518197')): $__env->markAsRenderedOnce('223e9fdb-9c42-4b0f-bb8a-c1e044518197');
$__env->startPush('page-scripts'); ?>
<script src="<?php echo e(asset('assets/js/img-preview.js')); ?>"></script>
<script>
    // Toggle user account fields
    const createUserAccountCheckbox = document.getElementById('create_user_account');
    if (createUserAccountCheckbox) {
        createUserAccountCheckbox.addEventListener('change', function() {
            document.getElementById('user_account_fields').style.display = this.checked ? 'block' : 'none';

            // Toggle required attributes
            const username = document.getElementById('username');
            const userEmail = document.getElementById('user_email');
            const password = document.getElementById('password');

            if (this.checked) {
                if (username) username.setAttribute('required', 'required');
                if (userEmail) userEmail.setAttribute('required', 'required');
                // Password is optional - auto-generate if empty
            } else {
                if (username) username.removeAttribute('required');
                if (userEmail) userEmail.removeAttribute('required');
                if (password) password.removeAttribute('required');
            }
        });
    }

    // Handle bank form submission via AJAX
    document.getElementById('addBankForm')?.addEventListener('submit', function(e) {
        e.preventDefault();

        const form = this;
        const formData = new FormData(form);
        const submitBtn = document.getElementById('submitBank');

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span><?php echo e(__("Adding...")); ?>';

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const select = document.getElementById('bank_id');
                const option = document.createElement('option');
                option.value = data.bank.id;
                option.text = data.bank.name;
                option.selected = true;
                select.appendChild(option);

                bootstrap.Modal.getInstance(document.getElementById('addBankModal')).hide();
                form.reset();
                alert('<?php echo e(__("Bank added successfully!")); ?>');
            } else {
                alert('<?php echo e(__("Error adding bank. Please try again.")); ?>');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('<?php echo e(__("Error adding bank. Please try again.")); ?>');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19" /><line x1="5" y1="12" x2="19" y2="12" /></svg> <?php echo e(__("Add Bank")); ?>';
        });
    });

    // Handle Position form submission via AJAX
document.getElementById('addPositionForm')?.addEventListener('submit', function(e) {
    e.preventDefault();

    const form = this;
    const formData = new FormData(form);
    const submitBtn = document.getElementById('submitPosition');

    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span><?php echo e(__("Adding...")); ?>';

    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const select = document.getElementById('position_id');
            const option = document.createElement('option');
            option.value = data.position.id;
            option.text = data.position.title;
            option.selected = true;
            select.appendChild(option);

            bootstrap.Modal.getInstance(document.getElementById('addPositionModal')).hide();
            form.reset();

            // Show success toast/alert
            alert('<?php echo e(__("Position added successfully!")); ?>');
        } else {
            // Show validation errors
            if (data.errors) {
                let errorMsg = Object.values(data.errors).flat().join('\n');
                alert('<?php echo e(__("Error:")); ?>\n' + errorMsg);
            } else {
                alert('<?php echo e(__("Error adding position. Please try again.")); ?>');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('<?php echo e(__("Error adding position. Please try again.")); ?>');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg> <?php echo e(__("Add Position")); ?>';
    });
});

// Handle Department form submission via AJAX
document.getElementById('addDepartmentForm')?.addEventListener('submit', function(e) {
    e.preventDefault();

    const form = this;
    const formData = new FormData(form);
    const submitBtn = document.getElementById('submitDepartment');

    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span><?php echo e(__("Adding...")); ?>';

    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update both department selects (main form + position modal)
            const selects = [
                document.getElementById('department_id'),
                document.getElementById('position_department')
            ].filter(el => el !== null);

            selects.forEach(select => {
                const option = document.createElement('option');
                option.value = data.department.id;
                option.text = data.department.name;
                option.selected = true;
                select.appendChild(option);
            });

            bootstrap.Modal.getInstance(document.getElementById('addDepartmentModal')).hide();
            form.reset();
            alert('<?php echo e(__("Department added successfully!")); ?>');
        } else {
            if (data.errors) {
                let errorMsg = Object.values(data.errors).flat().join('\n');
                alert('<?php echo e(__("Error:")); ?>\n' + errorMsg);
            } else {
                alert('<?php echo e(__("Error adding department. Please try again.")); ?>');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('<?php echo e(__("Error adding department. Please try again.")); ?>');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg> <?php echo e(__("Add Department")); ?>';
    });
});
</script>
<?php $__env->stopPush(); endif; ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\employees\create.blade.php ENDPATH**/ ?>