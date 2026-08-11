<?php $__env->startSection('title', 'Edit Contribution'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title"><?php echo e(__('Edit Contribution')); ?>: <?php echo e($contribution->name); ?></h2>
                <div class="text-muted mt-1"><?php echo e(__('Update contribution configuration')); ?></div>
            </div>
        </div>
        <?php echo $__env->make('partials._breadcrumbs', ['model' => $contribution], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <form action="<?php echo e(route('contributions.update', $contribution->uuid)); ?>" method="POST" id="contributionForm">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">Basic Information</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Contribution Name</label>
                                    <input type="text" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           name="name" value="<?php echo e(old('name', $contribution->name)); ?>" required>
                                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Contribution Code</label>
                                    <input type="text" class="form-control <?php $__errorArgs = ['code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           name="code" value="<?php echo e(old('code', $contribution->code)); ?>">
                                    <?php $__errorArgs = ['code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Category</label>
                                    <select class="form-select <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="category" required>
                                        <option value="statutory" <?php echo e(old('category', $contribution->category) == 'statutory' ? 'selected' : ''); ?>>Statutory (Government Mandated)</option>
                                        <option value="pension" <?php echo e(old('category', $contribution->category) == 'pension' ? 'selected' : ''); ?>>Pension Fund</option>
                                        <option value="health" <?php echo e(old('category', $contribution->category) == 'health' ? 'selected' : ''); ?>>Health Fund (NHIF, Private)</option>
                                        <option value="other" <?php echo e(old('category', $contribution->category) == 'other' ? 'selected' : ''); ?>>Other</option>
                                    </select>
                                    <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Priority Order</label>
                                    <input type="number" class="form-control <?php $__errorArgs = ['priority_order'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           name="priority_order" value="<?php echo e(old('priority_order', $contribution->priority_order)); ?>" required>
                                    <?php $__errorArgs = ['priority_order'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                          name="description" rows="2"><?php echo e(old('description', $contribution->description)); ?></textarea>
                                <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                    </div>

                    <?php
                        $config = $contribution->calculation_config;
                        $calcType = $config['type'] ?? 'percentage';
                        $calcBase = $config['base'] ?? 'gross_salary';
                        $percentageVal = $calcType === 'percentage' ? ($config['value'] ?? '') : '';
                        $fixedVal = $calcType === 'fixed' ? ($config['value'] ?? '') : '';
                        $hasCap = isset($config['cap']);
                        $capVal = $config['cap'] ?? '';
                    ?>

                    
                    <input type="hidden" name="calculation_type" id="calculation_type" value="<?php echo e($calcType); ?>">
                    <input type="hidden" name="calculation_base" id="calculation_base" value="<?php echo e($calcBase); ?>">
                    <input type="hidden" name="percentage_value" id="percentage_value" value="<?php echo e($percentageVal); ?>">
                    <input type="hidden" name="fixed_value" id="fixed_value" value="<?php echo e($fixedVal); ?>">
                    <input type="hidden" name="has_cap" id="has_cap_hidden" value="<?php echo e($hasCap ? '1' : '0'); ?>">
                    <input type="hidden" name="cap_amount" id="cap_amount_hidden" value="<?php echo e($capVal); ?>">

                    
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">Calculation Configuration</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label required">Calculation Type</label>
                                    <select class="form-select" id="calc_type" required>
                                        <option value="percentage" <?php echo e($calcType == 'percentage' ? 'selected' : ''); ?>>Percentage of Base</option>
                                        <option value="fixed" <?php echo e($calcType == 'fixed' ? 'selected' : ''); ?>>Fixed Amount</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label required" id="base_label">Calculation Base</label>
                                    <select class="form-select" id="calc_base">
                                        <option value="gross_salary" <?php echo e($calcBase == 'gross_salary' ? 'selected' : ''); ?>>Gross Salary</option>
                                        <option value="basic_salary" <?php echo e($calcBase == 'basic_salary' ? 'selected' : ''); ?>>Basic Salary</option>
                                        <option value="allowances_total" <?php echo e($calcBase == 'allowances_total' ? 'selected' : ''); ?>>Total Allowances</option>
                                        <option value="wage_bill" <?php echo e($calcBase == 'wage_bill' ? 'selected' : ''); ?>>Total Wage Bill</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3" id="percentage_value_div" style="display: <?php echo e($calcType == 'percentage' ? 'block' : 'none'); ?>;">
                                    <label class="form-label required">Percentage (%)</label>
                                    <input type="number" class="form-control" id="percentage_value_input"
                                           value="<?php echo e($percentageVal); ?>" step="0.1" min="0" max="100">
                                </div>
                                <div class="col-md-4 mb-3" id="fixed_value_div" style="display: <?php echo e($calcType == 'fixed' ? 'block' : 'none'); ?>;">
                                    <label class="form-label required">Fixed Amount (TZS)</label>
                                    <input type="number" class="form-control" id="fixed_value_input"
                                           value="<?php echo e($fixedVal); ?>" step="1000">
                                </div>
                                <div class="col-md-4 mb-3" id="cap_div" style="display: <?php echo e($calcType == 'percentage' ? 'block' : 'none'); ?>;">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="has_cap_checkbox" <?php echo e($hasCap ? 'checked' : ''); ?>>
                                        <label class="form-check-label" for="has_cap_checkbox">Apply Cap (Maximum Limit)</label>
                                    </div>
                                    <input type="number" class="form-control mt-2" id="cap_amount_input"
                                           value="<?php echo e($capVal); ?>" placeholder="Maximum Amount" style="display: <?php echo e($hasCap ? 'block' : 'none'); ?>;" step="1000">
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">Other Configuration</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Effective From</label>
                                    <input type="date" class="form-control <?php $__errorArgs = ['effective_from'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           name="effective_from" value="<?php echo e(old('effective_from', $contribution->effective_from->format('Y-m-d'))); ?>" required>
                                    <?php $__errorArgs = ['effective_from'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Effective To</label>
                                    <input type="date" class="form-control <?php $__errorArgs = ['effective_to'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           name="effective_to" value="<?php echo e(old('effective_to', $contribution->effective_to?->format('Y-m-d'))); ?>">
                                    <?php $__errorArgs = ['effective_to'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" <?php echo e($contribution->is_active ? 'checked' : ''); ?>>
                                        <label class="form-check-label" for="is_active">Active</label>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Dependencies (Calculate After)</label>
                                <select class="form-select" name="depends_on[]" multiple>
                                    <option value="">None</option>
                                    <option value="gross_salary" <?php echo e(in_array('gross_salary', (array)$contribution->depends_on) ? 'selected' : ''); ?>>Gross Salary</option>
                                    <option value="basic_salary" <?php echo e(in_array('basic_salary', (array)$contribution->depends_on) ? 'selected' : ''); ?>>Basic Salary</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Applicability Conditions (JSON)</label>
                                <textarea class="form-control" name="applicability" rows="2"><?php echo e(json_encode($contribution->applicability, JSON_PRETTY_PRINT)); ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Remittance Details (JSON)</label>
                                <textarea class="form-control" name="remittance_details" rows="2"><?php echo e(json_encode($contribution->remittance_details, JSON_PRETTY_PRINT)); ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-footer text-end">
                            <a href="<?php echo e(route('contributions.index')); ?>" class="btn btn-outline-warning me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">Update Contribution</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('page-scripts'); ?>
<script>
    const calcType = document.getElementById('calc_type');
    const calcBase = document.getElementById('calc_base');
    const percentageDiv = document.getElementById('percentage_value_div');
    const fixedDiv = document.getElementById('fixed_value_div');
    const capDiv = document.getElementById('cap_div');
    const hasCapCheckbox = document.getElementById('has_cap_checkbox');
    const capAmountInput = document.getElementById('cap_amount_input');

    // Hidden inputs
    const calculationType = document.getElementById('calculation_type');
    const calculationBase = document.getElementById('calculation_base');
    const percentageValue = document.getElementById('percentage_value');
    const fixedValue = document.getElementById('fixed_value');
    const hasCapHidden = document.getElementById('has_cap_hidden');
    const capAmountHidden = document.getElementById('cap_amount_hidden');

    function updateFields() {
        const selectedType = calcType.value;

        percentageDiv.style.display = 'none';
        fixedDiv.style.display = 'none';
        capDiv.style.display = 'none';

        if (selectedType === 'percentage') {
            percentageDiv.style.display = 'block';
            capDiv.style.display = 'block';
            calculationType.value = 'percentage';
        } else if (selectedType === 'fixed') {
            fixedDiv.style.display = 'block';
            calculationType.value = 'fixed';
        }
    }

    calcType.addEventListener('change', updateFields);

    hasCapCheckbox.addEventListener('change', function() {
        capAmountInput.style.display = this.checked ? 'block' : 'none';
        hasCapHidden.value = this.checked ? '1' : '0';
    });

    // Form submission
    document.getElementById('contributionForm').addEventListener('submit', function(e) {
        calculationBase.value = calcBase.value;

        if (calcType.value === 'percentage') {
            percentageValue.value = document.getElementById('percentage_value_input').value;
        } else if (calcType.value === 'fixed') {
            fixedValue.value = document.getElementById('fixed_value_input').value;
        }

        if (hasCapCheckbox.checked) {
            capAmountHidden.value = capAmountInput.value;
        }

        // Validation
        if (!calcType.value) {
            e.preventDefault();
            alert('Please select calculation type');
            return false;
        }

        if (calcType.value === 'percentage' && (!percentageValue.value || percentageValue.value === '')) {
            e.preventDefault();
            alert('Please enter percentage value');
            return false;
        }

        if (calcType.value === 'fixed' && (!fixedValue.value || fixedValue.value === '')) {
            e.preventDefault();
            alert('Please enter fixed amount');
            return false;
        }
    });

    // Initialize
    updateFields();
    if (hasCapCheckbox.checked) {
        capAmountInput.style.display = 'block';
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\contributions\edit.blade.php ENDPATH**/ ?>