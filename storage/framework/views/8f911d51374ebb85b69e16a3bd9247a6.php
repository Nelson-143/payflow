<?php $__env->startSection('title', 'Employee Shift Schedule'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    <?php echo e(__('Shift Schedule')); ?>: <?php echo e($employee->full_name); ?>

                </h2>
                <div class="text-muted mt-1">
                    <?php echo e(__('Employee Code')); ?>: <?php echo e($employee->employee_code); ?>

                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#assignShiftModal">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                    <?php echo e(__('Assign Shift')); ?>

                </button>
            </div>
        </div>

        <?php echo $__env->make('partials._breadcrumbs', ['model' => $employee], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-lg-5">
                
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">Current Shift Assignment</h3>
                    </div>
                    <div class="card-body">
                        <?php if($currentShift): ?>
                            <?php
                                $shift = $currentShift->shift;
                            ?>
                            <div class="mb-3">
                                <div class="text-muted">Shift Name</div>
                                <div class="fw-bold"><?php echo e($shift->name); ?></div>
                            </div>

                            <div class="mb-3">
                                <div class="text-muted">Shift Type</div>
                                <div>
                                    <?php if($shift->shift_type == 'fixed'): ?>
                                        <span class="badge bg-primary">Fixed</span>
                                    <?php elseif($shift->shift_type == 'rotating'): ?>
                                        <span class="badge bg-warning">Rotating</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Flexible</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="text-muted">Timing</div>
                                <div><?php echo e(\Carbon\Carbon::parse($shift->start_time)->format('H:i')); ?> - <?php echo e(\Carbon\Carbon::parse($shift->end_time)->format('H:i')); ?></div>
                            </div>

                            <div class="mb-3">
                                <div class="text-muted">Effective Period</div>
                                <div><?php echo e($currentShift->effective_from->format('d/m/Y')); ?> -
                                    <?php echo e($currentShift->effective_to ? $currentShift->effective_to->format('d/m/Y') : 'Current'); ?>

                                </div>
                            </div>

                            <?php if($currentShift->rotation_pattern): ?>
                            <div class="mb-3">
                                <div class="text-muted">Rotation Pattern</div>
                                <div class="d-flex flex-wrap gap-1">
                                    <?php $__currentLoopData = $currentShift->rotation_pattern; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pattern): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="badge bg-info"><?php echo e($pattern); ?></span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                            <?php endif; ?>

                            <div class="mb-3">
                                <div class="text-muted">Grace Periods</div>
                                <div>Late: <?php echo e($shift->grace_minutes_late); ?> minutes</div>
                                <div>Early Departure: <?php echo e($shift->grace_minutes_early_departure); ?> minutes</div>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <strong>No shift assigned</strong><br>
                                This employee will use the default shift for attendance calculations.
                            </div>
                            <?php
                                $defaultShift = \App\Models\Shift::where('account_id', auth()->user()->account_id)
                                    ->where('is_default', true)
                                    ->first();
                            ?>
                            <?php if($defaultShift): ?>
                            <div class="mt-3">
                                <div class="text-muted">Default Shift</div>
                                <div class="fw-bold"><?php echo e($defaultShift->name); ?></div>
                                <div><?php echo e(\Carbon\Carbon::parse($defaultShift->start_time)->format('H:i')); ?> - <?php echo e(\Carbon\Carbon::parse($defaultShift->end_time)->format('H:i')); ?></div>
                            </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>

                
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Shift History</h3>
                    </div>
                    <div class="card-body">
                        <?php if($shiftHistory->count() > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-vcenter table-sm">
                                    <thead>
                                         <tr class="table-light">
                                            <th>Effective From</th>
                                            <th>Effective To</th>
                                            <th>Shift</th>
                                         </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $shiftHistory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                         <tr>
                                            <td><?php echo e($history->effective_from->format('d/m/Y')); ?></td>
                                            <td><?php echo e($history->effective_to ? $history->effective_to->format('d/m/Y') : 'Current'); ?></td>
                                            <td><?php echo e($history->shift->name); ?></td>
                                         </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                 </table>
                            </div>
                            <?php echo e($shiftHistory->links()); ?>

                        <?php else: ?>
                            <div class="empty">
                                <div class="empty-header">No shift history</div>
                                <p class="empty-title">No previous shift assignments found</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Upcoming Schedule (Next 30 Days)</h3>
                        <div class="card-actions">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-secondary" onclick="changeScheduleView('list')">List</button>
                                <button class="btn btn-sm btn-outline-secondary" onclick="changeScheduleView('calendar')">Calendar</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="scheduleListView">
                            <?php if(count($upcomingSchedule) > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-vcenter">
                                        <thead>
                                             <tr class="table-light">
                                                <th>Date</th>
                                                <th>Day</th>
                                                <th>Shift</th>
                                                <th>Start Time</th>
                                                <th>End Time</th>
                                             </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__currentLoopData = $upcomingSchedule; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td><?php echo e($schedule['date']->format('d/m/Y')); ?></td>
                                                <td><?php echo e($schedule['date']->format('l')); ?></td>
                                                <td><?php echo e($schedule['shift_name']); ?></td>
                                                <td><?php echo e(\Carbon\Carbon::parse($schedule['start_time'])->format('H:i')); ?></td>
                                                <td><?php echo e(\Carbon\Carbon::parse($schedule['end_time'])->format('H:i')); ?></td>
                                            </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="empty">
                                    <div class="empty-header">No schedule available</div>
                                    <p class="empty-title">Assign a shift to see upcoming schedule</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div id="scheduleCalendarView" style="display: none;">
                            <div id="shiftCalendar"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal modal-blur fade" id="assignShiftModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Assign Shift to <?php echo e($employee->full_name); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="assignShiftForm">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required">Select Shift</label>
                        <select class="form-select" name="shift_id" required>
                            <option value="">Select a shift</option>
                            <?php $__currentLoopData = $availableShifts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shift): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($shift->id); ?>" data-type="<?php echo e($shift->shift_type); ?>">
                                    <?php echo e($shift->name); ?> (<?php echo e($shift->start_time); ?> - <?php echo e($shift->end_time); ?>)
                                    <?php if($shift->is_default): ?> - Default <?php endif; ?>
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required">Effective From</label>
                        <input type="date" class="form-control" name="effective_from" value="<?php echo e(now()->format('Y-m-d')); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Effective To</label>
                        <input type="date" class="form-control" name="effective_to">
                        <small class="form-hint">Leave empty for ongoing assignment</small>
                    </div>

                    <div id="rotationFields" style="display: none;">
                        <div class="mb-3">
                            <label class="form-label">Rotation Pattern</label>
                            <div class="row">
                                <div class="col-10">
                                    <input type="text" class="form-control" id="rotationInput" placeholder="e.g., Morning, Evening, Night">
                                </div>
                                <div class="col-2">
                                    <button type="button" class="btn btn-outline-secondary w-100" onclick="addRotation()">Add</button>
                                </div>
                            </div>
                            <div id="rotationList" class="mt-2"></div>
                            <input type="hidden" name="rotation_pattern" id="rotationPattern">
                            <small class="form-hint">Define rotation sequence (e.g., Morning → Evening → Night → Off)</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Rotation Start Date</label>
                            <input type="date" class="form-control" name="rotation_start_date" value="<?php echo e(now()->format('Y-m-d')); ?>">
                            <small class="form-hint">When the rotation pattern starts</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary ms-auto">Assign Shift</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('page-scripts'); ?>
<script>
    let rotationItems = [];

    // Toggle rotation fields based on shift type
    document.querySelector('select[name="shift_id"]').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const shiftType = selectedOption.dataset.type;
        const rotationFields = document.getElementById('rotationFields');

        if (shiftType === 'rotating') {
            rotationFields.style.display = 'block';
        } else {
            rotationFields.style.display = 'none';
            rotationItems = [];
            updateRotationList();
        }
    });

    function addRotation() {
        const input = document.getElementById('rotationInput');
        const value = input.value.trim();
        if (value) {
            rotationItems.push(value);
            updateRotationList();
            input.value = '';
        }
    }

    function removeRotation(index) {
        rotationItems.splice(index, 1);
        updateRotationList();
    }

    function updateRotationList() {
        const container = document.getElementById('rotationList');
        const hiddenInput = document.getElementById('rotationPattern');

        if (rotationItems.length === 0) {
            container.innerHTML = '';
            hiddenInput.value = '';
            return;
        }

        container.innerHTML = `
            <div class="d-flex flex-wrap gap-2">
                ${rotationItems.map((item, i) => `
                    <span class="badge bg-info d-inline-flex align-items-center gap-1">
                        ${item}
                        <button type="button" class="btn-close btn-close-white" style="font-size: 8px;" onclick="removeRotation(${i})"></button>
                    </span>
                `).join('')}
            </div>
        `;

        hiddenInput.value = JSON.stringify(rotationItems);
    }

    // Form submission
    document.getElementById('assignShiftForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('<?php echo e(route("employee-shifts.assign", $employee->uuid)); ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('assignShiftModal')).hide();
                location.reload();
            } else {
                alert(data.message);
            }
        })
        .catch(error => {
            alert('Error assigning shift');
        });
    });

    // Schedule view toggle
    function changeScheduleView(view) {
        const listView = document.getElementById('scheduleListView');
        const calendarView = document.getElementById('scheduleCalendarView');

        if (view === 'list') {
            listView.style.display = 'block';
            calendarView.style.display = 'none';
        } else {
            listView.style.display = 'none';
            calendarView.style.display = 'block';
            loadCalendar();
        }
    }

    function loadCalendar() {
        // Initialize calendar view - can use FullCalendar library
        console.log('Calendar view loaded');
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\employee-shifts\index.blade.php ENDPATH**/ ?>