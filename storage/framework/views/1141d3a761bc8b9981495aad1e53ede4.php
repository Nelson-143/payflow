<?php $__env->startSection('title', 'Mark Attendance'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    <?php echo e(__('Mark Attendance')); ?>

                </h2>
                <div class="text-muted mt-1">
                    <?php echo e(date('l, d F Y', strtotime($date))); ?>

                </div>
            </div>
        </div>

        <?php echo $__env->make('partials._breadcrumbs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <form action="<?php echo e(route('attendance.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="date" value="<?php echo e($date->format('Y-m-d')); ?>">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Employee Attendance</h3>
                    <div class="card-actions">
                        <div class="btn-group">
                            <button type="button" class="btn btn-sm btn-outline-success" onclick="bulkStatus('present')">All Present</button>
                            <button type="button" class="btn btn-sm btn-outline-warning" onclick="bulkStatus('late')">All Late</button>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="bulkStatus('absent')">All Absent</button>
                            <button type="button" class="btn btn-sm btn-outline-info" onclick="bulkStatus('half_day')">All Half Day</button>
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="bulkStatus('leave')">All Leave</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-vcenter">
                            <thead class="thead-light">
                                <tr></tr>
                                    <th class="text-center" style="width: 5%">
                                        <input type="checkbox" id="selectAll">
                                    </th>
                                    <th>Employee</th>
                                    <th style="width: 15%">Status</th>
                                    <th style="width: 15%">Check In</th>
                                    <th style="width: 15%">Check Out</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $existing = $existingAttendances[$employee->id] ?? null;
                                    ?>
                                    <tr>
                                        <td class="text-center">
                                            <input type="checkbox" class="employee-checkbox" value="<?php echo e($employee->id); ?>">
                                        </td>
                                        <td>
                                            <div class="fw-bold"><?php echo e($employee->full_name); ?></div>
                                            <div class="text-muted small"><?php echo e($employee->employee_code); ?></div>
                                        </td>
                                        <td>
                                            <select name="attendances[<?php echo e($loop->index); ?>][employee_id]" class="d-none" value="<?php echo e($employee->id); ?>">
                                                <input type="hidden" name="attendances[<?php echo e($loop->index); ?>][employee_id]" value="<?php echo e($employee->id); ?>">
                                            </select>
                                            <select name="attendances[<?php echo e($loop->index); ?>][status]" class="form-select status-select">
                                                <option value="present" <?php echo e(($existing->status ?? '') == 'present' ? 'selected' : ''); ?>>Present</option>
                                                <option value="late" <?php echo e(($existing->status ?? '') == 'late' ? 'selected' : ''); ?>>Late</option>
                                                <option value="absent" <?php echo e(($existing->status ?? '') == 'absent' ? 'selected' : ''); ?>>Absent</option>
                                                <option value="half_day" <?php echo e(($existing->status ?? '') == 'half_day' ? 'selected' : ''); ?>>Half Day</option>
                                                <option value="holiday" <?php echo e(($existing->status ?? '') == 'holiday' ? 'selected' : ''); ?>>Holiday</option>
                                                <option value="leave" <?php echo e(($existing->status ?? '') == 'leave' ? 'selected' : ''); ?>>On Leave</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="time" name="attendances[<?php echo e($loop->index); ?>][check_in]" class="form-control" value="<?php echo e($existing->check_in ?? ''); ?>">
                                        </td>
                                        <td>
                                            <input type="time" name="attendances[<?php echo e($loop->index); ?>][check_out]" class="form-control" value="<?php echo e($existing->check_out ?? ''); ?>">
                                        </td>
                                        <td>
                                            <input type="text" name="attendances[<?php echo e($loop->index); ?>][notes]" class="form-control" value="<?php echo e($existing->notes ?? ''); ?>">
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <a href="<?php echo e(route('attendance.index')); ?>" class="btn btn-outline-warning me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Attendance</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('page-scripts'); ?>
<script>
    // Select All functionality
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.employee-checkbox');

    selectAll.addEventListener('change', function() {
        checkboxes.forEach(cb => cb.checked = this.checked);
    });

    // Bulk status update
    function bulkStatus(status) {
        checkboxes.forEach(cb => {
            if (cb.checked) {
                const row = cb.closest('tr');
                const statusSelect = row.querySelector('.status-select');
                if (statusSelect) {
                    statusSelect.value = status;
                }
            }
        });
    }

    // Auto-calculate hours when check-in/out are filled
    document.querySelectorAll('input[type="time"]').forEach(input => {
        input.addEventListener('change', function() {
            const row = this.closest('tr');
            const checkIn = row.querySelector('input[name*="check_in"]').value;
            const checkOut = row.querySelector('input[name*="check_out"]').value;

            if (checkIn && checkOut) {
                // Optional: calculate and show total hours
                console.log('Check-in:', checkIn, 'Check-out:', checkOut);
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\attendance\create.blade.php ENDPATH**/ ?>