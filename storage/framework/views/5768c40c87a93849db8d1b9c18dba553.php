
<div class="table-responsive">
    <table class="table table-bordered card-table table-vcenter text-nowrap datatable">
        <thead class="thead-light">
        <tr>
            <th class="align-middle text-center w-1">#</th>
            <th scope="col" class="align-middle text-center"><?php echo e(__('Leave Type')); ?></th>
            <th scope="col" class="align-middle text-center d-none d-sm-table-cell"><?php echo e(__('Code')); ?></th>
            <th scope="col" class="align-middle text-center"><?php echo e(__('Days/Year')); ?></th>
            <th scope="col" class="align-middle text-center d-none d-md-table-cell"><?php echo e(__('Carry Forward')); ?></th>
            <th scope="col" class="align-middle text-center"><?php echo e(__('Encashment')); ?></th>
            <th scope="col" class="align-middle text-center"><?php echo e(__('Paid')); ?></th>
            <th scope="col" class="align-middle text-center"><?php echo e(__('Applications')); ?></th>
            <th scope="col" class="align-middle text-center"><?php echo e(__('Actions')); ?></th>
        </tr>
        </thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $leaveTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $leaveType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td class="align-middle text-center">
                    <span class="text-muted"><?php echo e($loop->iteration); ?></span>
                </td>
                <td class="align-middle">
                    <div class="d-flex align-items-center">
                        <div class="avatar me-2 bg-<?php echo e($leaveType->is_paid ? 'success' : 'warning'); ?>-lt">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-10z" />
                                <path d="M8 3v4" />
                                <path d="M16 3v4" />
                                <path d="M4 11h16" />
                                <path d="M8 15h2" />
                                <path d="M12 15h4" />
                            </svg>
                        </div>
                        <div>
                            <div class="fw-bold"><?php echo e($leaveType->name); ?></div>
                            <?php if($leaveType->description): ?>
                                <div class="text-muted small"><?php echo e(Str::limit($leaveType->description, 40)); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </td>
                <td class="align-middle text-center d-none d-sm-table-cell">
                    <?php if($leaveType->code): ?>
                        <span class="badge bg-info"><?php echo e($leaveType->code); ?></span>
                    <?php else: ?>
                        <span class="text-muted">—</span>
                    <?php endif; ?>
                </td>
                <td class="align-middle text-center">
                    <span class="badge bg-primary"><?php echo e($leaveType->days_per_year); ?></span>
                 </td>
                <td class="align-middle text-center d-none d-md-table-cell">
                    <?php if($leaveType->carry_forward): ?>
                        <span class="badge bg-success" title="Max: <?php echo e($leaveType->max_carry_forward); ?> days">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M7 7l-3 3l3 3" />
                                <path d="M17 7l3 3l-3 3" />
                                <path d="M12 4v16" />
                            </svg>
                            Up to <?php echo e($leaveType->max_carry_forward); ?> days
                        </span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Not allowed</span>
                    <?php endif; ?>
                 </td>
                
                <td class="align-middle text-center">
                    <?php if($leaveType->allow_encashment): ?>
                        <span class="badge bg-success">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M7 7l-3 3l3 3" />
                                <path d="M17 7l3 3l-3 3" />
                                <path d="M12 4v16" />
                            </svg>
                            Allowed
                        </span>
                        <div class="small text-muted mt-1">
                            <?php if($leaveType->encashment_condition == 'end_of_year'): ?>
                                End of Year
                            <?php elseif($leaveType->encashment_condition == 'termination'): ?>
                                Termination
                            <?php else: ?>
                                Both
                            <?php endif; ?>
                            <?php if($leaveType->max_encashable_days): ?>
                                <br>Max: <?php echo e($leaveType->max_encashable_days); ?> days
                            <?php endif; ?>
                            <br><?php echo e($leaveType->encashment_rate); ?>% of salary
                        </div>
                    <?php else: ?>
                        <span class="badge bg-secondary">Not Allowed</span>
                    <?php endif; ?>
                </td>
                
                <td class="align-middle text-center">
                    <?php if($leaveType->is_paid): ?>
                        <span class="badge bg-success">Paid</span>
                    <?php else: ?>
                        <span class="badge bg-warning">Unpaid</span>
                    <?php endif; ?>
                 </td>
                <td class="align-middle text-center">
                    <span class="badge bg-primary"><?php echo e($leaveCounts[$leaveType->id] ?? 0); ?></span>
                 </td>
                <td class="align-middle text-center">
                    <button class="btn btn-sm btn-info" onclick="editLeaveType('<?php echo e($leaveType->uuid); ?>')" title="Edit Leave Policy">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M9 7h-3a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2v-3" />
                            <path d="M9 15h3l8.5 -8.5a1.5 1.5 0 0 0 -3 -3l-8.5 8.5v3" />
                        </svg>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteLeaveType('<?php echo e($leaveType->uuid); ?>', '<?php echo e(addslashes($leaveType->name)); ?>')" title="Delete Leave Policy">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <line x1="4" y1="7" x2="20" y2="7" />
                            <line x1="10" y1="11" x2="10" y2="17" />
                            <line x1="14" y1="11" x2="14" y2="17" />
                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                            <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                        </svg>
                    </button>
                 </td>
             </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
         <tr>
            <td class="align-middle text-center" colspan="9">
                <div class="empty">
                    <div class="empty-header">No leave policies found</div>
                    <p class="empty-title">Create your first leave policy to manage employee leave</p>
                    <div class="empty-action">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createLeaveTypeModal">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <line x1="12" y1="5" x2="12" y2="19" />
                                <line x1="5" y1="12" x2="19" y2="12" />
                            </svg>
                            Add your first leave policy
                        </button>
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
        Showing <span><?php echo e($leaveTypes->firstItem()); ?></span> to <span><?php echo e($leaveTypes->lastItem()); ?></span> of <span><?php echo e($leaveTypes->total()); ?></span> entries
    </p>
    <ul class="pagination m-0 ms-auto">
        <?php echo e($leaveTypes->links()); ?>

    </ul>
</div>
<?php /**PATH C:\rstoresV1R\payflow\resources\views\leave-types\partials\table.blade.php ENDPATH**/ ?>