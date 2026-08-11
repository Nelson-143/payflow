<?php $__env->startSection('title', 'Attendance Calendar'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    <?php echo e(__('Attendance Calendar')); ?>

                </h2>
                <div class="text-muted mt-1">
                    <?php echo e(__('View and manage daily attendance')); ?>

                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="<?php echo e(route('attendance.create', ['date' => $date->format('Y-m-d')])); ?>" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                        <?php echo e(__('Mark Attendance')); ?>

                    </a>
                    <a href="<?php echo e(route('attendance.upload')); ?>" class="btn btn-outline-info">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                            <polyline points="7 11 12 16 17 11" />
                            <line x1="12" y1="4" x2="12" y2="16" />
                        </svg>
                        <?php echo e(__('Upload Excel')); ?>

                    </a>
                </div>
            </div>
        </div>

        <?php echo $__env->make('partials._breadcrumbs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        
        <div class="card mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="btn-group">
                            <a href="<?php echo e(route('attendance.index', ['date' => $date->copy()->subMonth()->format('Y-m-d'), 'view' => 'calendar'])); ?>" class="btn btn-outline-secondary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <polyline points="15 6 9 12 15 18" />
                                </svg>
                                Previous
                            </a>
                            <a href="<?php echo e(route('attendance.index', ['date' => now()->format('Y-m-d'), 'view' => 'calendar'])); ?>" class="btn btn-outline-secondary">Today</a>
                            <a href="<?php echo e(route('attendance.index', ['date' => $date->copy()->addMonth()->format('Y-m-d'), 'view' => 'calendar'])); ?>" class="btn btn-outline-secondary">
                                Next
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <polyline points="9 6 15 12 9 18" />
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="col-auto">
                        <h2 class="mb-0"><?php echo e($date->format('F Y')); ?></h2>
                    </div>
                    <div class="col-auto">
                        <div class="btn-group">
                            <a href="<?php echo e(route('attendance.index', ['view' => 'list'])); ?>" class="btn btn-outline-secondary">List View</a>
                            <a href="<?php echo e(route('attendance.index', ['view' => 'calendar'])); ?>" class="btn btn-primary active">Calendar View</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr class="table-light">
                                <th class="text-center" style="width: 100px">Employee</th>
                                <?php for($i = 1; $i <= $date->daysInMonth; $i++): ?>
                                    <th class="text-center" style="width: 40px">
                                        <?php echo e($i); ?>

                                        <br>
                                        <small class="text-muted"><?php echo e(Carbon\Carbon::create($date->year, $date->month, $i)->format('D')); ?></small>
                                    </th>
                                <?php endfor; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $employeeAttendances = $attendances[$employee->id] ?? collect();
                                ?>
                                <tr>
                                    <td class="fw-bold">
                                        <div><?php echo e($employee->full_name); ?></div>
                                        <div class="text-muted small"><?php echo e($employee->employee_code); ?></div>
                                    </td>
                                    <?php for($day = 1; $day <= $date->daysInMonth; $day++): ?>
                                        <?php
                                            $currentDate = Carbon\Carbon::create($date->year, $date->month, $day);
                                            $attendance = $employeeAttendances->firstWhere('date', $currentDate->format('Y-m-d'));
                                            $status = $attendance ? $attendance->status : 'not_marked';

                                            $statusClass = match($status) {
                                                'present' => 'bg-success text-white',
                                                'late' => 'bg-warning',
                                                'absent' => 'bg-danger text-white',
                                                'half_day' => 'bg-info text-white',
                                                'holiday' => 'bg-secondary text-white',
                                                'leave' => 'bg-primary text-white',
                                                default => 'bg-light'
                                            };

                                            $statusIcon = match($status) {
                                                'present' => '✓',
                                                'late' => '⏰',
                                                'absent' => '✗',
                                                'half_day' => '½',
                                                'holiday' => '🎉',
                                                'leave' => '🌴',
                                                default => '○'
                                            };
                                        ?>
                                        <td class="text-center align-middle <?php echo e($statusClass); ?>" style="cursor: pointer;"
                                            onclick="window.location.href='<?php echo e(route('attendance.create', ['date' => $currentDate->format('Y-m-d')])); ?>'">
                                            <span class="fw-bold"><?php echo e($statusIcon); ?></span>
                                        </td>
                                    <?php endfor; ?>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\attendance\calendar.blade.php ENDPATH**/ ?>