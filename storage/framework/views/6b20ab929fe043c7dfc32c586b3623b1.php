<?php $__env->startSection('title', $employee->full_name); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title"><?php echo e($employee->full_name); ?></h2>
                <div class="text-muted d-flex align-items-center gap-2">
                    <span><?php echo e($employee->position->title ?? 'No Position'); ?></span>
                    <span class="text-secondary">•</span>
                    <span><?php echo e($employee->employee_code); ?></span>
                </div>
            </div>
            <div class="col-auto d-print-none">
                <div class="btn-list">
                    <a href="<?php echo e(route('employees.edit', $employee->uuid)); ?>" class="btn btn-primary d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                            <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                            <path d="M16 5l3 3" />
                        </svg>
                        Edit Profile
                    </a>
                    <a href="<?php echo e(route('employees.index')); ?>" class="btn btn-outline-secondary">
                        Back
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row g-4">
            
            <div class="col-lg-3">
                <div class="card">
                    <div class="card-body text-center p-4">
                        <span class="avatar avatar-xl mb-3" style="background-image: url('<?php echo e($employee->passport_photo ? asset($employee->passport_photo) : 'https://via.placeholder.com/200'); ?>'); width: 120px; height: 120px;"></span>
                        <h3 class="card-title mb-1"><?php echo e($employee->full_name); ?></h3>
                        <div class="text-muted small mb-3"><?php echo e($employee->department->name ?? 'No Department'); ?></div>

                        <?php if($employee->employment_status == 'active'): ?>
                            <span class="badge bg-success">Active</span>
                        <?php elseif($employee->employment_status == 'on_leave'): ?>
                            <span class="badge bg-warning">On Leave</span>
                        <?php elseif($employee->employment_status == 'terminated'): ?>
                            <span class="badge bg-secondary">Terminated</span>
                        <?php endif; ?>
                    </div>
                </div>

                
                <div class="row g-2 mt-2">
                    <div class="col-6">
                        <div class="card card-sm">
                            <div class="card-body text-center p-3">
                                <div class="text-muted small mb-1">Attendance</div>
                                <div class="h3 m-0"><?php echo e($stats['present_days_this_month']); ?>/<?php echo e($stats['total_attendance_this_month']); ?></div>
                                <div class="text-muted small">days this month</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card card-sm">
                            <div class="card-body text-center p-3">
                                <div class="text-muted small mb-1">Pending</div>
                                <div class="h3 m-0"><?php echo e($stats['pending_leave']); ?></div>
                                <div class="text-muted small">leave requests</div>
                            </div>
                        </div>
                    </div>
                </div>

                
                <?php if($portalEnabled): ?>
                <div class="card mt-3">
                    <div class="card-body p-3">
                        <?php if($employee->user): ?>
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-success-lt rounded p-2 me-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M9 12l2 2l4 -4" />
                                        <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-weight-medium">Portal Active</div>
                                    <div class="text-muted small"><?php echo e($employee->user->username); ?></div>
                                </div>
                            </div>
                            <button class="btn btn-outline-primary w-100 resend-welcome" data-uuid="<?php echo e($employee->uuid); ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                                    <path d="M3 7l9 6l9 -6" />
                                </svg>
                                Resend Email
                            </button>
                        <?php else: ?>
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-secondary-lt rounded p-2 me-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon text-secondary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                        <path d="M12 9v4" />
                                        <path d="M12 16v.01" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-weight-medium">No Portal Access</div>
                                    <div class="text-muted small">Employee cannot login</div>
                                </div>
                            </div>
                            <button class="btn btn-primary w-100 grant-access" data-uuid="<?php echo e($employee->uuid); ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                    <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                </svg>
                                Grant Access
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            
            <div class="col-lg-9">
                <div class="row g-4">
                    
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                        <path d="M12 10m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                                        <path d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855" />
                                    </svg>
                                    Personal Information
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="datagrid">
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Full Name</div>
                                        <div class="datagrid-content"><?php echo e($employee->full_name); ?></div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Gender</div>
                                        <div class="datagrid-content"><?php echo e(ucfirst($employee->gender ?? '-')); ?></div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Date of Birth</div>
                                        <div class="datagrid-content"><?php echo e($employee->date_of_birth ? $employee->date_of_birth->format('d/m/Y') : '-'); ?></div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Marital Status</div>
                                        <div class="datagrid-content"><?php echo e(ucfirst($employee->marital_status ?? '-')); ?></div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">National ID</div>
                                        <div class="datagrid-content"><?php echo e($employee->national_id ?? '-'); ?></div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">TIN</div>
                                        <div class="datagrid-content"><?php echo e($employee->tax_id ?? '-'); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M3 7m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v9a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z" />
                                        <path d="M8 7v-2a2 2 0 0 1 4 0v2" />
                                        <path d="M12 13l0 .01" />
                                        <path d="M3 13a20 20 0 0 0 18 0" />
                                    </svg>
                                    Employment Details
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="datagrid">
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Branch</div>
                                        <div class="datagrid-content"><?php echo e($employee->branch->name ?? '-'); ?></div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Department</div>
                                        <div class="datagrid-content"><?php echo e($employee->department->name ?? '-'); ?></div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Position</div>
                                        <div class="datagrid-content"><?php echo e($employee->position->title ?? '-'); ?></div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Hire Date</div>
                                        <div class="datagrid-content"><?php echo e($employee->hire_date->format('d/m/Y')); ?></div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Biometric ID</div>
                                        <div class="datagrid-content"><?php echo e($employee->biometric_id ?? '-'); ?></div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Employee Code</div>
                                        <div class="datagrid-content"><?php echo e($employee->employee_code); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                  


<div class="card mt-3">
    <div class="card-header">
        <h3 class="card-title"><?php echo e(__('Contact Information')); ?></h3>
    </div>
    <div class="card-body">
        <div class="row">
            
            <div class="col-md-6">
                <h4>Primary Contacts</h4>
                <p>
                    <strong>Email:</strong> <?php echo e($primaryEmail->value ?? 'Not provided'); ?><br>
                    <strong>Phone:</strong> <?php echo e($primaryPhone->value ?? 'Not provided'); ?>

                </p>
            </div>

            
            <div class="col-md-6">
                <h4>Emergency Contact</h4>
                <?php if($emergencyContact): ?>
                    <p>
                        <strong>Name:</strong> <?php echo e($emergencyContact->name ?? 'Not provided'); ?><br>
                        <strong>Phone:</strong> <?php echo e($emergencyContact->value ?? 'Not provided'); ?>

                    </p>
                <?php else: ?>
                    <p class="text-muted">No emergency contact provided</p>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="row mt-3">
            <div class="col-md-12">
                <h4>Address</h4>
                <?php if($residentialAddress): ?>
                    <p>
                        <?php echo e($residentialAddress->address); ?><br>
                        <?php if($residentialAddress->city || $residentialAddress->region): ?>
                            <?php echo e($residentialAddress->city); ?>, <?php echo e($residentialAddress->region); ?><br>
                        <?php endif; ?>
                        <?php echo e($residentialAddress->country); ?>

                    </p>
                <?php else: ?>
                    <p class="text-muted">No address provided</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

                    
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                        <path d="M12 8v4" />
                                        <path d="M12 16h.01" />
                                    </svg>
                                    Emergency Contact
                                </h3>
                            </div>
                            <div class="card-body">
                                <?php
                                    $emergency = $employee->contacts->where('type', 'emergency')->first();
                                ?>
                                <?php if($emergency): ?>
                                    <div class="d-flex align-items-center mb-3">
                                        <span class="avatar avatar-md bg-danger-lt text-danger me-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                                <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                            </svg>
                                        </span>
                                        <div>
                                            <div class="font-weight-medium"><?php echo e($emergency->name ?? 'Not provided'); ?></div>
                                            <div class="text-muted small"><?php echo e($emergency->relationship ?? 'Emergency Contact'); ?></div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-muted" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2" />
                                        </svg>
                                        <span class="font-weight-medium"><?php echo e($emergency->value ?? '-'); ?></span>
                                    </div>
                                <?php else: ?>
                                    <div class="empty">
                                        <div class="empty-img">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-muted" width="48" height="48" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                                <path d="M12 8v4" />
                                                <path d="M12 16h.01" />
                                            </svg>
                                        </div>
                                        <p class="empty-title">No emergency contact</p>
                                        <p class="empty-subtitle text-muted">
                                            Add emergency contact information for this employee
                                        </p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    
                    <?php if($employee->bankDetails->where('is_active', true)->isNotEmpty()): ?>
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M3 21l18 0" />
                                        <path d="M3 10l18 0" />
                                        <path d="M5 6l7 -3l7 3" />
                                        <path d="M4 10l0 11" />
                                        <path d="M20 10l0 11" />
                                        <path d="M8 14l0 3" />
                                        <path d="M12 14l0 3" />
                                        <path d="M16 14l0 3" />
                                    </svg>
                                    Bank Information
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <?php $__currentLoopData = $employee->bankDetails->where('is_active', true); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bankDetail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-md-6">
                                        <div class="card card-sm bg-light border-0">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <div>
                                                        <div class="font-weight-medium"><?php echo e($bankDetail->bank_name ?? 'Bank'); ?></div>
                                                        <div class="text-muted small"><?php echo e($bankDetail->bank_branch ?? 'Main Branch'); ?></div>
                                                    </div>
                                                    <span class="badge bg-success">Active</span>
                                                </div>
                                                <div class="mt-2">
                                                    <div class="text-muted small">Account Name</div>
                                                    <div><?php echo e($bankDetail->account_name); ?></div>
                                                </div>
                                                <div class="mt-2">
                                                    <div class="text-muted small">Account Number</div>
                                                    <div class="font-monospace">****<?php echo e(substr($bankDetail->account_number, -4)); ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                
                <?php if($employee->employment_status != 'terminated' && !$employee->user): ?>
                <div class="card mt-4 border-danger">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="text-danger mb-1">Danger Zone</h4>
                                <p class="text-muted mb-0">Terminate employee access and end employment</p>
                            </div>
                            <button type="button" class="btn btn-outline-danger" onclick="showTerminateModal()">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <line x1="4" y1="7" x2="20" y2="7" />
                                    <line x1="10" y1="11" x2="10" y2="17" />
                                    <line x1="14" y1="11" x2="14" y2="17" />
                                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                </svg>
                                Terminate Employee
                            </button>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


<div class="modal modal-blur fade" id="terminate-modal" tabindex="-1" role="dialog" aria-hidden="true">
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
                <h3><?php echo e(__('Terminate Employee')); ?></h3>
                <div class="text-secondary">
                    <?php echo e(__('Are you sure you want to terminate')); ?> <strong><?php echo e($employee->full_name); ?></strong>?
                    <br>
                    <?php echo e(__('This action cannot be undone.')); ?>

                </div>

                <form action="<?php echo e(route('employees.terminate', $employee->uuid)); ?>" method="POST" class="mt-3 text-start">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label for="termination_date" class="form-label required"><?php echo e(__('Termination Date')); ?></label>
                        <input type="date" class="form-control" name="termination_date" value="<?php echo e(now()->format('Y-m-d')); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="termination_reason" class="form-label required"><?php echo e(__('Reason')); ?></label>
                        <textarea class="form-control" name="termination_reason" rows="3" required placeholder="Enter termination reason"></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger w-100">
                        <?php echo e(__('Confirm Termination')); ?>

                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php if (! $__env->hasRenderedOnce('84168479-7fa9-4b5c-a37d-3c9900807124')): $__env->markAsRenderedOnce('84168479-7fa9-4b5c-a37d-3c9900807124');
$__env->startPush('page-scripts'); ?>
<script>
    function showTerminateModal() {
        var modal = new bootstrap.Modal(document.getElementById('terminate-modal'));
        modal.show();
    }

    // Grant Access
    document.querySelector('.grant-access')?.addEventListener('click', function() {
        const uuid = this.dataset.uuid;
        const btn = this;

        if (confirm('Grant portal access to this employee? A welcome email will be sent.')) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';

            fetch(`/employees/${uuid}/grant-access`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Error granting access');
                    btn.disabled = false;
                    btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /></svg>Grant Access';
                }
            })
            .catch(error => {
                alert('Error granting access. Please try again.');
                btn.disabled = false;
                btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /></svg>Grant Access';
                console.error(error);
            });
        }
    });

    // Resend Welcome Email
    document.querySelector('.resend-welcome')?.addEventListener('click', function() {
        const uuid = this.dataset.uuid;
        const btn = this;

        if (confirm('Resend welcome email to this employee? A new password will be generated.')) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending...';

            fetch(`/employees/${uuid}/resend-welcome`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" /></svg>Sent!';
                    setTimeout(() => {
                        btn.disabled = false;
                        btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" /><path d="M3 7l9 6l9 -6" /></svg>Resend Email';
                    }, 2000);
                } else {
                    alert(data.message || 'Error resending email');
                    btn.disabled = false;
                    btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" /><path d="M3 7l9 6l9 -6" /></svg>Resend Email';
                }
            })
            .catch(error => {
                alert('Error resending email. Please try again.');
                btn.disabled = false;
                btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" /><path d="M3 7l9 6l9 -6" /></svg>Resend Email';
                console.error(error);
            });
        }
    });
</script>
<?php $__env->stopPush(); endif; ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\employees\show.blade.php ENDPATH**/ ?>