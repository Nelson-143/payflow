<?php $__env->startSection('title', 'Leave Types'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    <?php echo e(__('Leave Policies')); ?>

                </h2>
                <div class="text-muted mt-1">
                    <?php echo e(__('Manage leave types and policies for your organization')); ?>

                </div>
            </div>
        </div>

        <?php echo $__env->make('partials._breadcrumbs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title">
                        <?php echo e(__('Leave Types')); ?>

                    </h3>
                </div>
                <div class="card-actions">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createLeaveTypeModal">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                        <?php echo e(__('Add Leave Type')); ?>

                    </button>
                </div>
            </div>

            <div class="card-body border-bottom py-3">
                <div class="d-flex">
                    <div class="text-secondary">
                        Show
                        <div class="mx-2 d-inline-block">
                            <select id="perPage" class="form-select form-select-sm" style="width: 70px;">
                                <option value="5" <?php echo e(request('perPage', 15) == 5 ? 'selected' : ''); ?>>5</option>
                                <option value="10" <?php echo e(request('perPage', 15) == 10 ? 'selected' : ''); ?>>10</option>
                                <option value="15" <?php echo e(request('perPage', 15) == 15 ? 'selected' : ''); ?>>15</option>
                                <option value="25" <?php echo e(request('perPage', 15) == 25 ? 'selected' : ''); ?>>25</option>
                            </select>
                        </div>
                        entries
                    </div>
                    <div class="ms-auto text-secondary">
                        Search:
                        <div class="ms-2 d-inline-block">
                            <input type="text" id="search" class="form-control form-control-sm" placeholder="Search leave types..." value="<?php echo e(request('search')); ?>">
                        </div>
                    </div>
                </div>
            </div>

            <div id="table-container">
                <?php echo $__env->make('leave-types.partials.table', compact('leaveTypes', 'leaveCounts'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>
    </div>
</div>


<div class="modal modal-blur fade" id="createLeaveTypeModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-10z" />
                        <path d="M8 3v4" />
                        <path d="M16 3v4" />
                        <path d="M4 11h16" />
                        <path d="M8 15h2" />
                        <path d="M12 15h4" />
                    </svg>
                    <?php echo e(__('Create Leave Policy')); ?>

                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createLeaveTypeForm">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required"><?php echo e(__('Leave Name')); ?></label>
                        <input type="text" class="form-control" name="name" placeholder="e.g., Annual Leave, Sick Leave, Maternity Leave" required>
                        <small class="form-hint">The name of the leave policy</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><?php echo e(__('Leave Code')); ?></label>
                        <input type="text" class="form-control" name="code" placeholder="e.g., AL, SL, ML">
                        <small class="form-hint">Optional unique code for the leave type</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required"><?php echo e(__('Days Per Year')); ?></label>
                            <input type="number" class="form-control" name="days_per_year" min="0" max="365" required>
                            <small class="form-hint">Number of days allocated per year</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label"><?php echo e(__('Max Carry Forward')); ?></label>
                            <input type="number" class="form-control" name="max_carry_forward" min="0" max="365" disabled>
                            <small class="form-hint">Maximum days that can be carried to next year</small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="carry_forward" id="carry_forward" value="1">
                                <label class="form-check-label" for="carry_forward">
                                    <?php echo e(__('Allow Carry Forward')); ?>

                                </label>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_paid" id="is_paid" value="1" checked>
                                <label class="form-check-label" for="is_paid">
                                    <?php echo e(__('Paid Leave')); ?>

                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="requires_approval" id="requires_approval" value="1" checked>
                            <label class="form-check-label" for="requires_approval">
                                <?php echo e(__('Requires Approval')); ?>

                            </label>
                        </div>
                        <small class="form-hint">If checked, leave applications need manager approval</small>
                    </div>

                    
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="allow_encashment" id="allow_encashment" value="1">
                            <label class="form-check-label" for="allow_encashment">
                                <?php echo e(__('Allow Leave Encashment')); ?>

                            </label>
                        </div>
                        <small class="form-hint">Employees can convert unused leave days to cash</small>
                    </div>

                    <div id="encashmentSettings" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><?php echo e(__('Encashment Condition')); ?></label>
                                <select class="form-select" name="encashment_condition">
                                    <option value="end_of_year">End of Year Only</option>
                                    <option value="termination">Upon Termination Only</option>
                                    <option value="both">Both End of Year and Termination</option>
                                </select>
                                <small class="form-hint">When can employees encash their unused leave?</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label"><?php echo e(__('Max Encashable Days')); ?></label>
                                <input type="number" class="form-control" name="max_encashable_days" min="0" value="" placeholder="Unlimited if empty">
                                <small class="form-hint">Maximum days that can be encashed per request (leave empty for unlimited)</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label"><?php echo e(__('Encashment Rate')); ?></label>
                                <div class="input-group">
                                    <input type="number" class="form-control" name="encashment_rate" step="5" min="0" max="100" value="100">
                                    <span class="input-group-text">% of daily salary</span>
                                </div>
                                <small class="form-hint">Percentage of daily salary to pay for encashed leave (default 100%)</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch mt-4">
                                    <input class="form-check-input" type="checkbox" name="encashment_requires_approval" id="encashment_requires_approval" value="1" checked>
                                    <label class="form-check-label" for="encashment_requires_approval">
                                        <?php echo e(__('Require Approval for Encashment')); ?>

                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <div class="d-flex">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 8v4l3 3" />
                                    </svg>
                                </div>
                                <div class="ms-2">
                                    <strong><?php echo e(__('Encashment Rules:')); ?></strong><br>
                                    <small>- Employees can encash unused leave days based on the selected condition</small><br>
                                    <small>- Encashment will be processed through payroll</small><br>
                                    <small>- Unused leave that is not encashed may be carried forward if allowed</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    

                    <div class="mb-3">
                        <label class="form-label"><?php echo e(__('Policy Description')); ?></label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Describe the leave policy, eligibility, rules, etc."></textarea>
                        <small class="form-hint">Optional description of the leave policy</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                        <?php echo e(__('Cancel')); ?>

                    </button>
                    <button type="submit" class="btn btn-primary ms-auto" id="createLeaveTypeBtn">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                        <?php echo e(__('Create Leave Policy')); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal modal-blur fade" id="editLeaveTypeModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M9 7h-3a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2v-3" />
                        <path d="M9 15h3l8.5 -8.5a1.5 1.5 0 0 0 -3 -3l-8.5 8.5v3" />
                    </svg>
                    <?php echo e(__('Edit Leave Policy')); ?>

                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editLeaveTypeForm">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <input type="hidden" name="uuid" id="edit_uuid">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required"><?php echo e(__('Leave Name')); ?></label>
                        <input type="text" class="form-control" name="name" id="edit_name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><?php echo e(__('Leave Code')); ?></label>
                        <input type="text" class="form-control" name="code" id="edit_code" placeholder="e.g., AL, SL, ML">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required"><?php echo e(__('Days Per Year')); ?></label>
                            <input type="number" class="form-control" name="days_per_year" id="edit_days_per_year" min="0" max="365" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label"><?php echo e(__('Max Carry Forward')); ?></label>
                            <input type="number" class="form-control" name="max_carry_forward" id="edit_max_carry_forward" min="0" max="365">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="carry_forward" id="edit_carry_forward" value="1">
                                <label class="form-check-label" for="edit_carry_forward">
                                    <?php echo e(__('Allow Carry Forward')); ?>

                                </label>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_paid" id="edit_is_paid" value="1">
                                <label class="form-check-label" for="edit_is_paid">
                                    <?php echo e(__('Paid Leave')); ?>

                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="requires_approval" id="edit_requires_approval" value="1">
                            <label class="form-check-label" for="edit_requires_approval">
                                <?php echo e(__('Requires Approval')); ?>

                            </label>
                        </div>
                    </div>

                    
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="allow_encashment" id="edit_allow_encashment" value="1">
                            <label class="form-check-label" for="edit_allow_encashment">
                                <?php echo e(__('Allow Leave Encashment')); ?>

                            </label>
                        </div>
                        <small class="form-hint">Employees can convert unused leave days to cash</small>
                    </div>

                    <div id="editEncashmentSettings" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><?php echo e(__('Encashment Condition')); ?></label>
                                <select class="form-select" name="encashment_condition" id="edit_encashment_condition">
                                    <option value="end_of_year">End of Year Only</option>
                                    <option value="termination">Upon Termination Only</option>
                                    <option value="both">Both End of Year and Termination</option>
                                </select>
                                <small class="form-hint">When can employees encash their unused leave?</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label"><?php echo e(__('Max Encashable Days')); ?></label>
                                <input type="number" class="form-control" name="max_encashable_days" id="edit_max_encashable_days" min="0" placeholder="Unlimited if empty">
                                <small class="form-hint">Maximum days that can be encashed per request (leave empty for unlimited)</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label"><?php echo e(__('Encashment Rate')); ?></label>
                                <div class="input-group">
                                    <input type="number" class="form-control" name="encashment_rate" id="edit_encashment_rate" step="5" min="0" max="100">
                                    <span class="input-group-text">% of daily salary</span>
                                </div>
                                <small class="form-hint">Percentage of daily salary to pay for encashed leave (default 100%)</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch mt-4">
                                    <input class="form-check-input" type="checkbox" name="encashment_requires_approval" id="edit_encashment_requires_approval" value="1">
                                    <label class="form-check-label" for="edit_encashment_requires_approval">
                                        <?php echo e(__('Require Approval for Encashment')); ?>

                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <div class="d-flex">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 8v4l3 3" />
                                    </svg>
                                </div>
                                <div class="ms-2">
                                    <strong><?php echo e(__('Encashment Rules:')); ?></strong><br>
                                    <small>- Employees can encash unused leave days based on the selected condition</small><br>
                                    <small>- Encashment will be processed through payroll</small><br>
                                    <small>- Unused leave that is not encashed may be carried forward if allowed</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    

                    <div class="mb-3">
                        <label class="form-label"><?php echo e(__('Policy Description')); ?></label>
                        <textarea class="form-control" name="description" id="edit_description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                        <?php echo e(__('Cancel')); ?>

                    </button>
                    <button type="submit" class="btn btn-primary ms-auto" id="updateLeaveTypeBtn">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M4 4v16h16" />
                            <path d="M20 4l-8 8l-4 -4l-8 8" />
                        </svg>
                        <?php echo e(__('Update Leave Policy')); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal modal-blur fade" id="deleteLeaveTypeModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-danger"></div>
            <div class="modal-body text-center py-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 9v4" />
                    <path d="M12 17h.01" />
                    <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9-9 9-9-1.8-9-9 1.8-9 9-9z" />
                </svg>
                <h3><?php echo e(__('Delete Leave Policy')); ?></h3>
                <div class="text-secondary">
                    <?php echo e(__('Are you sure you want to delete')); ?> <strong id="delete_leave_name"></strong>?
                </div>
                <div class="text-secondary mt-2">
                    <small><?php echo e(__('This will also remove all associated leave balances. This action cannot be undone.')); ?></small>
                </div>
                <form id="deleteLeaveTypeForm" method="POST" class="mt-3">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger w-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <line x1="4" y1="7" x2="20" y2="7" />
                            <line x1="10" y1="11" x2="10" y2="17" />
                            <line x1="14" y1="11" x2="14" y2="17" />
                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                            <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                        </svg>
                        <?php echo e(__('Confirm Delete')); ?>

                    </button>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1080">
    <div id="successToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M5 12l5 5l10 -10" />
                </svg>
                <span id="successMessage"></span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
    <div id="errorToast" class="toast align-items-center text-white bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <circle cx="12" cy="12" r="9" />
                    <line x1="12" y1="8" x2="12" y2="12" />
                    <line x1="12" y1="16" x2="12.01" y2="16" />
                </svg>
                <span id="errorMessage"></span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('page-scripts'); ?>
<script>
    // Toggle max carry forward field based on carry forward checkbox
    function toggleCarryForward(checkbox, inputId) {
        const input = document.getElementById(inputId);
        if (checkbox.checked) {
            input.disabled = false;
            input.required = true;
        } else {
            input.disabled = true;
            input.required = false;
            input.value = '';
        }
    }

    // Toggle encashment settings visibility
    function toggleEncashmentSettings(checkbox, settingsId) {
        const settings = document.getElementById(settingsId);
        if (settings) {
            settings.style.display = checkbox.checked ? 'block' : 'none';
        }
    }

    // Initialize for create modal
    document.getElementById('carry_forward')?.addEventListener('change', function() {
        toggleCarryForward(this, 'max_carry_forward');
    });

    document.getElementById('allow_encashment')?.addEventListener('change', function() {
        toggleEncashmentSettings(this, 'encashmentSettings');
    });

    // Initialize for edit modal
    document.getElementById('edit_carry_forward')?.addEventListener('change', function() {
        toggleCarryForward(this, 'edit_max_carry_forward');
    });

    document.getElementById('edit_allow_encashment')?.addEventListener('change', function() {
        toggleEncashmentSettings(this, 'editEncashmentSettings');
    });

    // Load table data with filters
    function loadTable() {
        const perPage = document.getElementById('perPage').value;
        const search = document.getElementById('search').value;

        fetch(`<?php echo e(route('leave-types.index')); ?>?perPage=${perPage}&search=${search}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('table-container').innerHTML = data.html;
            // Update pagination info
            const paginationInfo = document.querySelector('.card-footer');
            if (paginationInfo) {
                paginationInfo.innerHTML = `
                    <p class="m-0 text-secondary d-none d-sm-block">
                        Showing <span>${data.from}</span> to <span>${data.to}</span> of <span>${data.total}</span> entries
                    </p>
                    <ul class="pagination m-0 ms-auto">
                        ${data.pagination}
                    </ul>
                `;
            }
        })
        .catch(error => {
            showToast('error', 'Error loading data');
        });
    }

    // Event listeners for filters
    document.getElementById('perPage').addEventListener('change', loadTable);
    document.getElementById('search').addEventListener('keyup', function(e) {
        if (e.key === 'Enter') loadTable();
    });

    // Show toast notification
    function showToast(type, message) {
        const toast = type === 'success' ? document.getElementById('successToast') : document.getElementById('errorToast');
        const messageSpan = type === 'success' ? document.getElementById('successMessage') : document.getElementById('errorMessage');

        messageSpan.textContent = message;
        const bsToast = new bootstrap.Toast(toast, { delay: 3000 });
        bsToast.show();
    }

    // Create Leave Type
    document.getElementById('createLeaveTypeForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const form = this;
        const submitBtn = document.getElementById('createLeaveTypeBtn');
        const originalHtml = submitBtn.innerHTML;

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Creating...';

        fetch('<?php echo e(route("leave-types.store")); ?>', {
            method: 'POST',
            body: new FormData(form),
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('createLeaveTypeModal')).hide();
                form.reset();
                // Reset encashment settings visibility
                document.getElementById('encashmentSettings').style.display = 'none';
                loadTable();
                showToast('success', data.message);
            } else {
                showToast('error', data.message);
            }
        })
        .catch(error => {
            showToast('error', 'Error creating leave type');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalHtml;
        });
    });

    // Edit Leave Type
    function editLeaveType(uuid) {
        fetch(`/leave-types/${uuid}/edit`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit_uuid').value = uuid;
            document.getElementById('edit_name').value = data.name;
            document.getElementById('edit_code').value = data.code || '';
            document.getElementById('edit_days_per_year').value = data.days_per_year;

            const carryForward = data.carry_forward === 1;
            document.getElementById('edit_carry_forward').checked = carryForward;
            const maxCarryInput = document.getElementById('edit_max_carry_forward');
            if (carryForward) {
                maxCarryInput.disabled = false;
                maxCarryInput.required = true;
                maxCarryInput.value = data.max_carry_forward || '';
            } else {
                maxCarryInput.disabled = true;
                maxCarryInput.required = false;
                maxCarryInput.value = '';
            }

            document.getElementById('edit_is_paid').checked = data.is_paid === 1;
            document.getElementById('edit_requires_approval').checked = data.requires_approval === 1;
            document.getElementById('edit_description').value = data.description || '';

            // Encashment fields
            const allowEncashment = data.allow_encashment === 1;
            document.getElementById('edit_allow_encashment').checked = allowEncashment;
            toggleEncashmentSettings(document.getElementById('edit_allow_encashment'), 'editEncashmentSettings');

            if (data.encashment_condition) {
                document.getElementById('edit_encashment_condition').value = data.encashment_condition;
            }
            document.getElementById('edit_max_encashable_days').value = data.max_encashable_days || '';
            document.getElementById('edit_encashment_rate').value = data.encashment_rate || 100;
            document.getElementById('edit_encashment_requires_approval').checked = data.encashment_requires_approval === 1;

            new bootstrap.Modal(document.getElementById('editLeaveTypeModal')).show();
        })
        .catch(error => {
            showToast('error', 'Error loading leave type data');
        });
    }

    // Update Leave Type
    document.getElementById('editLeaveTypeForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const uuid = document.getElementById('edit_uuid').value;
        const form = this;
        const submitBtn = document.getElementById('updateLeaveTypeBtn');
        const originalHtml = submitBtn.innerHTML;
        const formData = new FormData(form);

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Updating...';

        fetch(`/leave-types/${uuid}`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('editLeaveTypeModal')).hide();
                loadTable();
                showToast('success', data.message);
            } else {
                showToast('error', data.message);
            }
        })
        .catch(error => {
            showToast('error', 'Error updating leave type');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalHtml;
        });
    });

    // Delete Leave Type
    function deleteLeaveType(uuid, name) {
        document.getElementById('delete_leave_name').textContent = name;
        const form = document.getElementById('deleteLeaveTypeForm');
        form.action = `/leave-types/${uuid}`;
        new bootstrap.Modal(document.getElementById('deleteLeaveTypeModal')).show();
    }

    document.getElementById('deleteLeaveTypeForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const form = this;
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalHtml = submitBtn.innerHTML;

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Deleting...';

        fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('deleteLeaveTypeModal')).hide();
                loadTable();
                showToast('success', data.message);
            } else {
                showToast('error', data.message);
            }
        })
        .catch(error => {
            showToast('error', 'Error deleting leave type');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalHtml;
        });
    });

    // Reset modals on close
    document.getElementById('createLeaveTypeModal').addEventListener('hidden.bs.modal', function() {
        document.getElementById('createLeaveTypeForm').reset();
        document.getElementById('max_carry_forward').disabled = true;
        document.getElementById('encashmentSettings').style.display = 'none';
    });

    document.getElementById('editLeaveTypeModal').addEventListener('hidden.bs.modal', function() {
        document.getElementById('editLeaveTypeForm').reset();
        document.getElementById('editEncashmentSettings').style.display = 'none';
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\leave-types\index.blade.php ENDPATH**/ ?>