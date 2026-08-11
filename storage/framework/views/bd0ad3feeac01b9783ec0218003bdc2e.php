<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <div class="page-pretitle text-muted"><?php echo e(__('Welcome back,')); ?></div>
                    <h2 class="page-title mb-0">
                        <b><?php echo e(Auth::user()->name); ?></b>
                        <span class="text-muted ms-2 fs-5"><?php echo e($motivation); ?></span>
                    </h2>
                    <small class="text-muted"><?php echo e(__('Today is')); ?> <?php echo e(now()->format('l, F j, Y')); ?></small>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">
                        <a href="<?php echo e(route('attendance.create', ['date' => now()->format('Y-m-d')])); ?>" 
                           class="btn btn-primary d-none d-sm-inline-block">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" 
                                 viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" 
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <line x1="12" y1="5" x2="12" y2="19" />
                                <line x1="5" y1="12" x2="19" y2="12" />
                            </svg>
                            <?php echo e(__('Mark Attendance')); ?>

                        </a>
                    </div>
                </div> 
            </div>
        </div>
    </div>

    
    <div class="page-body">
        <div class="container-xl">
            
            
            <div class="row row-deck row-cards mb-4">
                
                
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <div class="subheader"><?php echo e(__('Total Employees')); ?></div>
                                <div class="ms-auto">
                                    <span class="badge bg-primary-lt text-primary">Active</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-baseline">
                                <div class="h1 mb-0 me-2"><?php echo e($employeeStats['total'] ?? 0); ?></div>
                                <div class="text-muted small">
                                    <span class="text-success">↑</span> 
                                    <?php echo e($employeeStats['new_this_month'] ?? 0); ?> <?php echo e(__('this month')); ?>

                                </div>
                            </div>
                            
                            <div class="mt-3 pt-3 border-top">
                                <div class="row text-center">
                                    <div class="col-4">
                                        <div class="text-muted small"><?php echo e(__('On Leave')); ?></div>
                                        <div class="fw-bold text-warning"><?php echo e($employeeStats['on_leave'] ?? 0); ?></div>
                                    </div>
                                    <div class="col-4">
                                        <div class="text-muted small"><?php echo e(__('Suspended')); ?></div>
                                        <div class="fw-bold text-secondary"><?php echo e($employeeStats['suspended'] ?? 0); ?></div>
                                    </div>
                                    <div class="col-4">
                                        <div class="text-muted small"><?php echo e(__('Terminated')); ?></div>
                                        <div class="fw-bold text-danger"><?php echo e($employeeStats['terminated'] ?? 0); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-sm">
                        <div class="card-body">
                            <?php
                                $attendanceRate = $attendanceStats['attendance_rate'] ?? 0;
                                $badgeColor = $attendanceRate >= 90 ? 'success' : ($attendanceRate >= 70 ? 'warning' : 'danger');
                            ?>
                            <div class="d-flex align-items-center mb-2">
                                <div class="subheader"><?php echo e(__("Today's Attendance")); ?></div>
                                <div class="ms-auto">
                                    <span class="badge bg-<?php echo e($badgeColor); ?>-lt text-<?php echo e($badgeColor); ?>">
                                        <?php echo e($attendanceRate); ?>%
                                    </span>
                                </div>
                            </div>
                            <div class="h1 mb-0"><?php echo e($attendanceStats['present'] ?? 0); ?> 
                                <span class="text-muted fs-4">/ <?php echo e($employeeStats['total']); ?></span>
                            </div>
                            <div class="text-muted small"><?php echo e(__('Present today')); ?></div>
                            
                            <div class="mt-3">
                                <div class="progress progress-sm" style="height: 6px;">
                                    <div class="progress-bar bg-<?php echo e($badgeColor); ?>" 
                                         style="width: <?php echo e($attendanceRate); ?>%"></div>
                                </div>
                            </div>
                            
                            <div class="row mt-3 text-center small">
                                <div class="col-3">
                                    <span class="text-warning">●</span><br>
                                    <span class="text-muted"><?php echo e(__('Late')); ?></span><br>
                                    <strong><?php echo e($attendanceStats['late'] ?? 0); ?></strong>
                                </div>
                                <div class="col-3">
                                    <span class="text-info">●</span><br>
                                    <span class="text-muted"><?php echo e(__('Half')); ?></span><br>
                                    <strong><?php echo e($attendanceStats['half_day'] ?? 0); ?></strong>
                                </div>
                                <div class="col-3">
                                    <span class="text-primary">●</span><br>
                                    <span class="text-muted"><?php echo e(__('Leave')); ?></span><br>
                                    <strong><?php echo e($attendanceStats['on_leave'] ?? 0); ?></strong>
                                </div>
                                <div class="col-3">
                                    <span class="text-danger">●</span><br>
                                    <span class="text-muted"><?php echo e(__('Absent')); ?></span><br>
                                    <strong><?php echo e($attendanceStats['absent'] ?? 0); ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <div class="subheader"><?php echo e(__('Current Month Payroll')); ?></div>
                                <div class="ms-auto">
                                    <?php if(isset($payrollStats['status'])): ?>
                                        <?php
                                            $statusColor = match($payrollStats['status']) {
                                                'approved' => 'success',
                                                'processing' => 'warning',
                                                default => 'secondary'
                                            };
                                        ?>
                                        <span class="badge bg-<?php echo e($statusColor); ?>-lt text-<?php echo e($statusColor); ?>">
                                            <?php echo e(ucfirst($payrollStats['status'])); ?>

                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="h1 mb-0"><?php echo e(number_format($payrollStats['total_net'] ?? 0, 0)); ?></div>
                            <div class="text-muted small"><?php echo e(__('Total Net Pay')); ?></div>
                            
                            <div class="mt-3 pt-3 border-top">
                                <div class="row text-center">
                                    <div class="col-6">
                                        <div class="text-muted small"><?php echo e(__('Gross')); ?></div>
                                        <div class="fw-bold"><?php echo e(number_format($payrollStats['total_gross'] ?? 0, 0)); ?></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-muted small"><?php echo e(__('Deductions')); ?></div>
                                        <div class="fw-bold text-danger">
                                            -<?php echo e(number_format($payrollStats['total_deductions'] ?? 0, 0)); ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <div class="subheader"><?php echo e(__('Leave Requests')); ?></div>
                                <div class="ms-auto">
                                    <?php if(isset($leaveStats['pending']) && $leaveStats['pending'] > 0): ?>
                                        <span class="badge bg-warning-lt text-warning">
                                            <?php echo e($leaveStats['pending']); ?> <?php echo e(__('Pending')); ?>

                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="h1 mb-0"><?php echo e($leaveStats['approved'] ?? 0); ?></div>
                            <div class="text-muted small"><?php echo e(__('Approved this month')); ?></div>
                            
                            <div class="mt-3 pt-3 border-top">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted small"><?php echo e(__('Total days taken:')); ?></span>
                                    <strong><?php echo e($leaveStats['total_days'] ?? 0); ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="row row-deck row-cards mb-4">
                
                
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-muted" 
                                     width="24" height="24" viewBox="0 0 24 24" stroke-width="2" 
                                     stroke="currentColor" fill="none" stroke-linecap="round" 
                                     stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                                    <rect x="9" y="3" width="6" height="4" rx="2" />
                                    <line x1="12" y1="12" x2="12" y2="16" />
                                    <line x1="9" y1="14" x2="15" y2="14" />
                                </svg>
                                <?php echo e(__('Loans & Advances')); ?>

                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                
                                <div class="col-sm-6">
                                    <div class="card bg-primary-lt border-0 mb-0">
                                        <div class="card-body py-3">
                                            <div class="subheader text-primary"><?php echo e(__('Active Loans')); ?></div>
                                            <div class="h3 mb-0"><?php echo e($loanStats['active_loans'] ?? 0); ?></div>
                                            <div class="text-muted small">
                                                <?php echo e(__('Outstanding:')); ?> 
                                                <strong><?php echo e(number_format($loanStats['total_outstanding'] ?? 0, 2)); ?></strong>
                                            </div>
                                            <?php if(($loanStats['pending_approvals'] ?? 0) > 0): ?>
                                                <div class="mt-2">
                                                    <span class="badge bg-warning-lt text-warning">
                                                        <?php echo e($loanStats['pending_approvals']); ?> <?php echo e(__('pending')); ?>

                                                    </span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                
                                
                                <div class="col-sm-6">
                                    <div class="card bg-success-lt border-0 mb-0">
                                        <div class="card-body py-3">
                                            <div class="subheader text-success"><?php echo e(__('Salary Advances')); ?></div>
                                            <div class="h3 mb-0"><?php echo e($advanceStats['active_advances'] ?? 0); ?></div>
                                            <div class="text-muted small">
                                                <?php echo e(__('Outstanding:')); ?> 
                                                <strong><?php echo e(number_format($advanceStats['total_outstanding'] ?? 0, 2)); ?></strong>
                                            </div>
                                            <?php if(($advanceStats['pending_approvals'] ?? 0) > 0): ?>
                                                <div class="mt-2">
                                                    <span class="badge bg-warning-lt text-warning">
                                                        <?php echo e($advanceStats['pending_approvals']); ?> <?php echo e(__('pending')); ?>

                                                    </span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-muted" 
                                     width="24" height="24" viewBox="0 0 24 24" stroke-width="2" 
                                     stroke="currentColor" fill="none" stroke-linecap="round" 
                                     stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 8v4l3 3" />
                                    <circle cx="12" cy="12" r="9" />
                                </svg>
                                <?php echo e(__('Overtime Summary')); ?> 
                                <small class="text-muted fw-normal">(This Month)</small>
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-sm-4">
                                    <div class="h3 mb-0"><?php echo e(number_format($overtimeStats['total_hours'] ?? 0, 1)); ?></div>
                                    <div class="text-muted small"><?php echo e(__('Total Hours')); ?></div>
                                </div>
                                <div class="col-sm-4 border-start border-end">
                                    <div class="h3 mb-0"><?php echo e(number_format($overtimeStats['auto_calculated'] ?? 0, 1)); ?></div>
                                    <div class="text-muted small"><?php echo e(__('Auto Calculated')); ?></div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="h3 mb-0"><?php echo e(number_format($overtimeStats['manual_requests'] ?? 0, 1)); ?></div>
                                    <div class="text-muted small"><?php echo e(__('Manual Requests')); ?></div>
                                </div>
                            </div>
                            <?php if(($overtimeStats['pending_approvals'] ?? 0) > 0): ?>
                                <div class="mt-3 text-center">
                                    <span class="badge bg-warning-lt text-warning">
                                        <?php echo e($overtimeStats['pending_approvals']); ?> <?php echo e(__('pending approvals')); ?>

                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="row row-deck row-cards mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><?php echo e(__('Monthly Attendance')); ?> (<?php echo e(now()->format('Y')); ?>)</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="attendanceChart" height="250"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><?php echo e(__('Monthly Payroll')); ?> (<?php echo e(now()->format('Y')); ?>)</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="payrollChart" height="250"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="row row-deck row-cards">
                
                
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-muted" 
                                     width="24" height="24" viewBox="0 0 24 24" stroke-width="2" 
                                     stroke="currentColor" fill="none" stroke-linecap="round" 
                                     stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-10z" />
                                    <path d="M8 3v4" />
                                    <path d="M16 3v4" />
                                    <path d="M4 11h16" />
                                    <path d="M8 15h2" />
                                    <path d="M12 15h4" />
                                </svg>
                                <?php echo e(__('Pending Leave Requests')); ?>

                            </h3>
                            <div class="card-actions">
                                <a href="<?php echo e(route('leave-applications.index', ['status' => 'pending'])); ?>" 
                                   class="btn btn-sm btn-outline-primary">
                                    <?php echo e(__('View All')); ?>

                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <?php if($pendingLeaves->count() > 0): ?>
                                <div class="list-group list-group-flush">
                                    <?php $__currentLoopData = $pendingLeaves; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $leave): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <a href="<?php echo e(route('leave-applications.show', $leave)); ?>" 
                                           class="list-group-item list-group-item-action">
                                            <div class="row align-items-center">
                                                <div class="col-auto">
                                                    <div class="avatar bg-warning-lt text-warning">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" 
                                                             width="20" height="20" viewBox="0 0 24 24" 
                                                             stroke-width="2" stroke="currentColor" fill="none">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                            <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-10z" />
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="fw-bold"><?php echo e($leave->employee->full_name); ?></div>
                                                    <div class="text-muted small">
                                                        <?php echo e($leave->leaveType->name); ?> • 
                                                        <?php echo e($leave->days_applied); ?> <?php echo e(__('days')); ?> • 
                                                        <?php echo e($leave->start_date->format('d M')); ?> - 
                                                        <?php echo e($leave->end_date->format('d M Y')); ?>

                                                    </div>
                                                </div>
                                                <div class="col-auto">
                                                    <span class="badge bg-warning-lt text-warning">
                                                        <?php echo e(__('Pending')); ?>

                                                    </span>
                                                </div>
                                            </div>
                                        </a>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php else: ?>
                                <div class="empty py-4">
                                    <div class="empty-icon text-muted">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" 
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor" 
                                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                        </svg>
                                    </div>
                                    <p class="empty-title text-muted"><?php echo e(__('All caught up!')); ?></p>
                                    <p class="empty-subtitle text-muted">
                                        <?php echo e(__('No pending leave requests at the moment.')); ?>

                                    </p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-muted" 
                                     width="24" height="24" viewBox="0 0 24 24" stroke-width="2" 
                                     stroke="currentColor" fill="none" stroke-linecap="round" 
                                     stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                                    <path d="M12 8v4l3 3" />
                                </svg>
                                <?php echo e(__('Recent Activities')); ?>

                            </h3>
                        </div>
                        <div class="card-body p-0">
                            <?php if($recentActivities->count() > 0): ?>
                                <div class="list-group list-group-flush">
                                    <?php $__currentLoopData = $recentActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="list-group-item">
                                            <div class="row align-items-center">
                                                <div class="col-auto">
                                                    <div class="avatar bg-<?php echo e($activity['color']); ?>-lt text-<?php echo e($activity['color']); ?>">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" 
                                                             width="18" height="18" viewBox="0 0 24 24" 
                                                             stroke-width="2" stroke="currentColor" fill="none">
                                                            <?php if($activity['type'] === 'attendance'): ?>
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                                <circle cx="12" cy="12" r="9" />
                                                                <path d="M12 8v4l3 3" />
                                                            <?php elseif($activity['type'] === 'leave'): ?>
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                                <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-10z" />
                                                            <?php else: ?>
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                                <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                                                            <?php endif; ?>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="text-muted small">
                                                        <?php echo e($activity['created_at']->diffForHumans()); ?>

                                                    </div>
                                                    <div><?php echo e($activity['description']); ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php else: ?>
                                <div class="empty py-4">
                                    <div class="empty-icon text-muted">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" 
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor" 
                                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <polyline points="12 6 12 12 16 14"></polyline>
                                        </svg>
                                    </div>
                                    <p class="empty-title text-muted"><?php echo e(__('No recent activities')); ?></p>
                                    <p class="empty-subtitle text-muted">
                                        <?php echo e(__('Activities will appear here as they happen.')); ?>

                                    </p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('page-scripts'); ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Helper function to safely initialize charts
            function initChart(canvasId, config) {
                const canvas = document.getElementById(canvasId);
                if (!canvas) return;
                
                const ctx = canvas.getContext('2d');
                return new Chart(ctx, config);
            }

            // Attendance Chart
            initChart('attendanceChart', {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    datasets: [{
                        label: '<?php echo e(__('Present Days')); ?>',
                        data: <?php echo json_encode($attendanceChart ?? [], 15, 512) ?>,
                        borderColor: '#4ba600',
                        backgroundColor: 'rgba(75, 166, 0, 0.1)',
                        tension: 0.3,
                        fill: true,
                        pointRadius: 3,
                        pointHoverRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            titleColor: '#1e293b',
                            bodyColor: '#64748b',
                            borderColor: '#e2e8f0',
                            borderWidth: 1,
                            padding: 12,
                            displayColors: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0, 0, 0, 0.05)' },
                            ticks: { stepSize: 5 }
                        },
                        x: {
                            grid: { display: false }
                        }
                    },
                    interaction: {
                        mode: 'nearest',
                        axis: 'x',
                        intersect: false
                    }
                }
            });

            // Payroll Chart
            initChart('payrollChart', {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    datasets: [{
                        label: '<?php echo e(__('Total Net Pay')); ?>',
                        data: <?php echo json_encode($payrollChart ?? [], 15, 512) ?>,
                        backgroundColor: '#4ba600',
                        borderRadius: 6,
                        borderSkipped: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            titleColor: '#1e293b',
                            bodyColor: '#64748b',
                            borderColor: '#e2e8f0',
                            borderWidth: 1,
                            padding: 12,
                            callbacks: {
                                label: function(context) {
                                    return new Intl.NumberFormat('en-TZ', {
                                        style: 'currency',
                                        currency: 'TZS',
                                        minimumFractionDigits: 0,
                                        maximumFractionDigits: 0
                                    }).format(context.raw);
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0, 0, 0, 0.05)' },
                            ticks: {
                                callback: function(value) {
                                    return new Intl.NumberFormat('en-TZ', {
                                        style: 'currency',
                                        currency: 'TZS',
                                        notation: 'compact',
                                        maximumFractionDigits: 1
                                    }).format(value);
                                }
                            }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\dashboard.blade.php ENDPATH**/ ?>