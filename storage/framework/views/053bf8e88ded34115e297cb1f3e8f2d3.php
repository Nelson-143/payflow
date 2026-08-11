
<div class="table-responsive">
    <table class="table table-bordered card-table table-vcenter text-nowrap datatable">
        <thead class="thead-light">
            <tr></tr>
                <th class="text-center w-1">#</th>
                <th><?php echo e(__('Name')); ?></th>
                <th><?php echo e(__('Code')); ?></th>
                <th><?php echo e(__('Category')); ?></th>
                <th><?php echo e(__('Calculation')); ?></th>
                <th><?php echo e(__('Priority')); ?></th>
                <th><?php echo e(__('Status')); ?></th>
                <th class="text-center"><?php echo e(__('Actions')); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $contributions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contribution): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td class="text-center"><?php echo e($loop->iteration); ?></td>
                <td>
                    <div class="fw-bold"><?php echo e($contribution->name); ?></div>
                    <?php if($contribution->description): ?>
                        <div class="text-muted small"><?php echo e(Str::limit($contribution->description, 50)); ?></div>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if($contribution->code): ?>
                        <span class="badge bg-info"><?php echo e($contribution->code); ?></span>
                    <?php else: ?>
                        <span class="text-muted">—</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php
                        $badgeClass = match($contribution->category) {
                            'statutory' => 'bg-danger',
                            'pension' => 'bg-warning',
                            'health' => 'bg-success',
                            default => 'bg-secondary'
                        };
                    ?>
                    <span class="badge <?php echo e($badgeClass); ?>"><?php echo e(ucfirst($contribution->category)); ?></span>
                </td>
                <td>
                    <?php
                        $config = $contribution->calculation_config;
                        $calcText = match($config['type']) {
                            'percentage' => $config['value'] . '% of ' . str_replace('_', ' ', $config['base']),
                            'fixed' => 'Fixed: ' . number_format($config['value'], 2),
                            default => 'Custom'
                        };
                    ?>
                    <small><?php echo e($calcText); ?></small>
                    <?php if(isset($config['cap'])): ?>
                        <br><small class="text-muted">Cap: <?php echo e(number_format($config['cap'], 2)); ?></small>
                    <?php endif; ?>
                </td>
                <td class="text-center"><?php echo e($contribution->priority_order); ?></td>
                <td class="text-center">
                    <?php if($contribution->is_active): ?>
                        <span class="badge bg-success">Active</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Inactive</span>
                    <?php endif; ?>
                </td>
                <td class="text-center">
                    <div class="btn-group">
                        <a href="<?php echo e(route('contributions.edit', $contribution->uuid)); ?>" class="btn btn-sm btn-primary" title="Edit">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M9 7h-3a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2v-3" />
                                <path d="M9 15h3l8.5 -8.5a1.5 1.5 0 0 0 -3 -3l-8.5 8.5v3" />
                            </svg>
                        </a>
                        <button class="btn btn-sm btn-<?php echo e($contribution->is_active ? 'warning' : 'success'); ?>"
                                onclick="toggleStatus('<?php echo e($contribution->uuid); ?>', <?php echo e($contribution->is_active ? 'true' : 'false'); ?>)"
                                title="<?php echo e($contribution->is_active ? 'Deactivate' : 'Activate'); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <?php if($contribution->is_active): ?>
                                    <line x1="18" y1="6" x2="6" y2="18" />
                                    <line x1="6" y1="6" x2="18" y2="18" />
                                <?php else: ?>
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                <?php endif; ?>
                            </svg>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="deleteContribution('<?php echo e($contribution->uuid); ?>')" title="Delete">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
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
                <td colspan="8" class="text-center py-4">
                    <div class="empty">
                        <div class="empty-header">No contributions found</div>
                        <p class="empty-title">Create your first contribution rule</p>
                        <div class="empty-action">
                            <a href="<?php echo e(route('contributions.create')); ?>" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                </svg>
                                Add Contribution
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
        Showing <span><?php echo e($contributions->firstItem()); ?></span> to <span><?php echo e($contributions->lastItem()); ?></span> of <span><?php echo e($contributions->total()); ?></span> entries
    </p>
    <ul class="pagination m-0 ms-auto">
        <?php echo e($contributions->links()); ?>

    </ul>
</div>
<?php /**PATH C:\rstoresV1R\payflow\resources\views\contributions\partials\table.blade.php ENDPATH**/ ?>