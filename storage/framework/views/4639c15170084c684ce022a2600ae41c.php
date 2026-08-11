<?php $__env->startSection('title', 'New Leave Application'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    <?php echo e(__('New Leave Application')); ?>

                </h2>
                <div class="text-muted mt-1">
                    <?php echo e(__('Create a new leave request for an employee')); ?>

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
                <form action="<?php echo e(route('leave-applications.store')); ?>" method="POST" id="leaveApplicationForm">
                    <?php echo csrf_field(); ?>
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Leave Request Details</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Employee</label>
                                    <select class="form-select" name="employee_id" id="employee_id" required>
                                        <option value="">Select Employee</option>
                                        <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($employee->id); ?>" data-code="<?php echo e($employee->employee_code); ?>">
                                                <?php echo e($employee->full_name); ?> (<?php echo e($employee->employee_code); ?>)
                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Leave Type</label>
                                    <select class="form-select" name="leave_type_id" id="leave_type_id" required>
                                        <option value="">Select Leave Type</option>
                                        <?php $__currentLoopData = $leaveTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($type->id); ?>" data-days="<?php echo e($type->days_per_year); ?>" data-paid="<?php echo e($type->is_paid); ?>">
                                                <?php echo e($type->name); ?> (<?php echo e($type->days_per_year); ?> days/year)
                                                <?php if(!$type->is_paid): ?> - Unpaid <?php endif; ?>
                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Start Date</label>
                                    <input type="date" class="form-control" name="start_date" id="start_date" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">End Date</label>
                                    <input type="date" class="form-control" name="end_date" id="end_date" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Leave Balance Information</label>
                                    <div class="alert alert-info" id="balanceInfo">
                                        <div class="d-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <circle cx="12" cy="12" r="9" />
                                                <path d="M12 8v4l3 3" />
                                            </svg>
                                            <div class="ms-2">
                                                Select employee and leave type to view balance
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label required">Reason for Leave</label>
                                    <textarea class="form-control" name="reason" rows="4" required placeholder="Please provide detailed reason for leave..."></textarea>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status">
                                        <option value="pending">Pending Approval</option>
                                        <option value="approved">Approved (Direct Approval)</option>
                                    </select>
                                    <small class="form-hint">You can approve immediately or leave as pending</small>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <a href="<?php echo e(route('leave-applications.index')); ?>" class="btn btn-outline-warning me-2">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                </svg>
                                Create Leave Application
                            </button>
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
    let currentBalance = null;

    // Calculate days between dates
    function calculateDays() {
        const startDate = document.getElementById('start_date').value;
        const endDate = document.getElementById('end_date').value;

        if (startDate && endDate) {
            const start = new Date(startDate);
            const end = new Date(endDate);
            const diffTime = Math.abs(end - start);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
            return diffDays;
        }
        return 0;
    }

    // Check leave balance
    function checkBalance() {
        const employeeId = document.getElementById('employee_id').value;
        const leaveTypeId = document.getElementById('leave_type_id').value;
        const startDate = document.getElementById('start_date').value;
        const endDate = document.getElementById('end_date').value;

        if (!employeeId || !leaveTypeId) {
            document.getElementById('balanceInfo').innerHTML = `
                <div class="alert alert-info">
                    <div class="d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 8v4l3 3" />
                        </svg>
                        <div class="ms-2">Select employee and leave type to view balance</div>
                    </div>
                </div>
            `;
            return;
        }

        if (startDate && endDate) {
            fetch(`/leave-applications/balance?employee_id=${employeeId}&leave_type_id=${leaveTypeId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        currentBalance = data.data;
                        const daysRequested = calculateDays();
                        const isAvailable = daysRequested <= currentBalance.available_days;

                        document.getElementById('balanceInfo').innerHTML = `
                            <div class="alert ${isAvailable ? 'alert-success' : 'alert-warning'}">
                                <div class="row">
                                    <div class="col-md-3">
                                        <strong>Total Days:</strong><br>
                                        <span class="h3">${currentBalance.total_days}</span>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Used Days:</strong><br>
                                        <span class="h3 text-warning">${currentBalance.used_days}</span>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Available:</strong><br>
                                        <span class="h3 ${isAvailable ? 'text-success' : 'text-danger'}">${currentBalance.available_days}</span>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Requested:</strong><br>
                                        <span class="h3 ${isAvailable ? 'text-info' : 'text-danger'}">${daysRequested}</span>
                                    </div>
                                </div>
                                ${!isAvailable ? '<div class="mt-2 text-danger"><strong>Insufficient leave balance!</strong></div>' : ''}
                                ${currentBalance.carry_forward ? `<div class="mt-2 small">Carry forward allowed up to ${currentBalance.max_carry_forward} days</div>` : ''}
                            </div>
                        `;

                        // Enable/disable submit based on balance
                        const submitBtn = document.getElementById('submitBtn');
                        submitBtn.disabled = !isAvailable;
                    }
                });
        }
    }

    // Event listeners
    document.getElementById('employee_id').addEventListener('change', checkBalance);
    document.getElementById('leave_type_id').addEventListener('change', checkBalance);
    document.getElementById('start_date').addEventListener('change', checkBalance);
    document.getElementById('end_date').addEventListener('change', checkBalance);

    // Form validation
    document.getElementById('leaveApplicationForm').addEventListener('submit', function(e) {
        const startDate = document.getElementById('start_date').value;
        const endDate = document.getElementById('end_date').value;

        if (new Date(startDate) > new Date(endDate)) {
            e.preventDefault();
            alert('End date must be after start date');
            return false;
        }

        const daysRequested = calculateDays();
        if (currentBalance && daysRequested > currentBalance.available_days) {
            e.preventDefault();
            alert('Insufficient leave balance!');
            return false;
        }

        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Creating...';
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\leave-applications\create.blade.php ENDPATH**/ ?>