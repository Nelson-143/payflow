
<div class="table-responsive">
    <table class="table table-bordered card-table table-vcenter text-nowrap datatable">
        <thead class="thead-light">
        <tr>
            <th class="align-middle text-center w-1">#</th>
            <th scope="col" class="align-middle text-center"><?php echo e(__('Name')); ?></th>
            <th scope="col" class="align-middle text-center d-none d-sm-table-cell"><?php echo e(__('Code')); ?></th>
            <th scope="col" class="align-middle text-center d-none d-md-table-cell"><?php echo e(__('Description')); ?></th>
            <th scope="col" class="align-middle text-center"><?php echo e(__('Employees')); ?></th>
            <th scope="col" class="align-middle text-center"><?php echo e(__('Action')); ?></th>
        </tr>
        </thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td class="align-middle text-center"><?php echo e($loop->iteration); ?></td>
            <td class="align-middle">
                <div class="d-flex align-items-center">
                    <div class="avatar me-2 bg-primary-lt">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M3 21h18" />
                            <path d="M5 21v-14a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v14" />
                            <path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4" />
                        </svg>
                    </div>
                    <div>
                        <div class="fw-bold"><?php echo e($department->name); ?></div>
                        <?php if($department->code): ?>
                            <div class="text-muted small"><?php echo e($department->code); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </td>
            <td class="align-middle text-center d-none d-sm-table-cell">
                <?php if($department->code): ?>
                    <span class="badge bg-info"><?php echo e($department->code); ?></span>
                <?php else: ?>
                    <span class="text-muted">—</span>
                <?php endif; ?>
            </td>
            <td class="align-middle d-none d-md-table-cell">
                <?php echo e(Str::limit($department->description, 50) ?: '—'); ?>

            </td>
            <td class="align-middle text-center">
                <span class="badge bg-primary"><?php echo e($departmentCounts[$department->id] ?? 0); ?></span>
            </td>
            <td class="align-middle text-center">
                <button class="btn btn-sm btn-info" onclick="editDepartment('<?php echo e($department->uuid); ?>')" title="Edit">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M9 7h-3a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2v-3" />
                        <path d="M9 15h3l8.5 -8.5a1.5 1.5 0 0 0 -3 -3l-8.5 8.5v3" />
                    </svg>
                </button>
                <button class="btn btn-sm btn-danger" onclick="deleteDepartment('<?php echo e($department->uuid); ?>', '<?php echo e($department->name); ?>')" title="Delete">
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
            <td class="align-middle text-center" colspan="6">
                <div class="empty">
                    <div class="empty-header">No departments found</div>
                    <p class="empty-title">Try adjusting your search or add a new department</p>
                    <div class="empty-action">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createDepartmentModal">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <line x1="12" y1="5" x2="12" y2="19" />
                                <line x1="5" y1="12" x2="19" y2="12" />
                            </svg>
                            Add your first department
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
        Showing <span><?php echo e($departments->firstItem()); ?></span> to <span><?php echo e($departments->lastItem()); ?></span> of <span><?php echo e($departments->total()); ?></span> entries
    </p>
    <ul class="pagination m-0 ms-auto">
        <?php echo e($departments->links()); ?>

    </ul>
</div>
<?php /**PATH C:\rstoresV1R\payflow\resources\views\departments\partials\table.blade.php ENDPATH**/ ?>