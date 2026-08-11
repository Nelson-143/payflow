
<div class="table-responsive">
    <table class="table table-bordered card-table table-vcenter text-nowrap datatable">
        <thead class="thead-light">
        <tr>
            <th class="align-middle text-center w-1">#</th>
            <th class="align-middle text-center"><?php echo e(__('Employee')); ?></th>
            <th class="align-middle text-center"><?php echo e(__('Leave Type')); ?></th>
            <th class="align-middle text-center"><?php echo e(__('Period')); ?></th>
            <th class="align-middle text-center"><?php echo e(__('Days')); ?></th>
            <th class="align-middle text-center"><?php echo e(__('Status')); ?></th>
            <th class="align-middle text-center"><?php echo e(__('Applied On')); ?></th>
            <th class="align-middle text-center"><?php echo e(__('Actions')); ?></th>
        </tr>
        </thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $leaveApplications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td class="align-middle text-center">
                <span class="text-muted"><?php echo e($loop->iteration); ?></span>
            </td>
            <td class="align-middle">
                <div class="d-flex align-items-center">
                    <div class="avatar me-2 bg-primary-lt">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <circle cx="12" cy="7" r="4" />
                            <path d="M5.5 21v-2a4 4 0 0 1 4 -4h5a4 4 0 0 1 4 4v2" />
                        </svg>
                    </div>
                    <div>
                        <div class="fw-bold"><?php echo e($application->employee->full_name); ?></div>
                        <div class="text-muted small"><?php echo e($application->employee->employee_code); ?></div>
                    </div>
                </div>
            </td>
            <td class="align-middle">
                <div class="fw-bold"><?php echo e($application->leaveType->name); ?></div>
                <?php if($application->leaveType->is_paid): ?>
                    <span class="badge bg-success">Paid</span>
                <?php else: ?>
                    <span class="badge bg-warning">Unpaid</span>
                <?php endif; ?>
            </td>
            <td class="align-middle">
                <div class="small">
                    <div><?php echo e(\Carbon\Carbon::parse($application->start_date)->format('d M Y')); ?></div>
                    <div class="text-muted">to</div>
                    <div><?php echo e(\Carbon\Carbon::parse($application->end_date)->format('d M Y')); ?></div>
                </div>
            </td>
            <td class="align-middle text-center">
                <span class="badge bg-primary"><?php echo e($application->days_applied); ?> day(s)</span>
            </td>
            <td class="align-middle text-center">
                <?php if($application->status == 'pending'): ?>
                    <span class="badge bg-warning">Pending</span>
                <?php elseif($application->status == 'approved'): ?>
                    <span class="badge bg-success">Approved</span>
                <?php elseif($application->status == 'rejected'): ?>
                    <span class="badge bg-danger">Rejected</span>
                <?php elseif($application->status == 'cancelled'): ?>
                    <span class="badge bg-secondary">Cancelled</span>
                <?php endif; ?>
            </td>
            <td class="align-middle text-center">
                <div class="small">
                    <?php echo e($application->created_at->format('d M Y')); ?>

                    <div class="text-muted"><?php echo e($application->created_at->diffForHumans()); ?></div>
                </div>
            </td>
            <td class="align-middle text-center">
                <div class="btn-group">
                    <a href="<?php echo e(route('leave-applications.show', $application->uuid)); ?>" class="btn btn-sm btn-info" title="View Details">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <circle cx="12" cy="12" r="2" />
                            <path d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7" />
                        </svg>
                    </a>

                    <?php if($application->status == 'pending'): ?>
                        <button class="btn btn-sm btn-success" onclick="approveLeave('<?php echo e($application->uuid); ?>')" title="Approve">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M5 12l5 5l10 -10" />
                            </svg>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="showRejectModal('<?php echo e($application->uuid); ?>')" title="Reject">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <line x1="18" y1="6" x2="6" y2="18" />
                                <line x1="6" y1="6" x2="18" y2="18" />
                            </svg>
                        </button>
                    <?php endif; ?>

                    <?php if(in_array($application->status, ['pending', 'approved'])): ?>
                        <button class="btn btn-sm btn-warning" onclick="cancelLeave('<?php echo e($application->uuid); ?>')" title="Cancel">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M18.364 5.636l-12.728 12.728" />
                                <path d="M5.636 5.636l12.728 12.728" />
                            </svg>
                        </button>
                    <?php endif; ?>

                    <button class="btn btn-sm btn-danger" onclick="deleteLeave('<?php echo e($application->uuid); ?>')" title="Delete">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <line x1="4" y1="7" x2="20" y2="7" />
                            <line x1="10" y1="11" x2="10" y2="17" />
                            <line x1="14" y1="11" x2="14" y2="17" />
                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                            <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                        </svg>
                    </button>
                </div>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
            <td class="align-middle text-center" colspan="8">
                <div class="empty">
                    <div class="empty-header">No leave applications found</div>
                    <p class="empty-title">Try adjusting your search or filter to find what you're looking for</p>
                    <div class="empty-action">
                        <a href="<?php echo e(route('leave-applications.create')); ?>" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <line x1="12" y1="5" x2="12" y2="19" />
                                <line x1="5" y1="12" x2="19" y2="12" />
                            </svg>
                            Add your first leave application
                        </a>
                    </div>
                </div>
            </td>
        </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="card-footer d-flex align-items-center">
    <p class="m-0 text-secondary d-none d-sm-block">
        Showing <span><?php echo e($leaveApplications->firstItem()); ?></span> to <span><?php echo e($leaveApplications->lastItem()); ?></span> of <span><?php echo e($leaveApplications->total()); ?></span> entries
    </p>
    <ul class="pagination m-0 ms-auto">
        <?php echo e($leaveApplications->links()); ?>

    </ul>
</div>
<?php /**PATH C:\rstoresV1R\payflow\resources\views\leave-applications\partials\table.blade.php ENDPATH**/ ?>