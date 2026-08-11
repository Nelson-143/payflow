<?php $__env->startSection('title', 'Employee Salary Structure'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    <?php echo e(__('Salary Structure')); ?>: <?php echo e($employee->full_name); ?>

                </h2>
                <div class="text-muted mt-1">
                    <?php echo e(__('Employee Code')); ?>: <?php echo e($employee->employee_code); ?> |
                    <?php echo e(__('Branch')); ?>: <?php echo e($employee->branch->name ?? 'N/A'); ?>

                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <a href="<?php echo e(route('employee-salary.bulk-upload')); ?>" class="btn btn-outline-info me-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                        <polyline points="7 11 12 16 17 11" />
                        <line x1="12" y1="4" x2="12" y2="16" />
                    </svg>
                    <?php echo e(__('Bulk Upload')); ?>

                </a>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editSalaryModal">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M4 4v16h16" />
                        <path d="M20 4l-8 8l-4 -4l-8 8" />
                    </svg>
                    <?php echo e(__('Update Salary')); ?>

                </button>
            </div>
        </div>

        <?php echo $__env->make('partials._breadcrumbs', ['model' => $employee], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-lg-6">
                
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Current Salary Structure</h3>
                        <div class="card-actions">
                            <?php
                                $currentDate = $currentStructures->first()?->effective_from ?? now();
                            ?>
                            <span class="badge bg-success">Effective from: <?php echo e($currentDate->format('d/m/Y')); ?></span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-vcenter">
                                <thead>
                                    <tr>
                                        <th>Component</th>
                                        <th>Type</th>
                                        <th class="text-end">Amount (TZS)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $components; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $component): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $structure = $currentStructures[$component->id] ?? null;
                                            $amount = $structure ? $structure->amount : 0;
                                        ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold"><?php echo e($component->name); ?></div>
                                                <?php if($component->code): ?>
                                                    <div class="text-muted small"><?php echo e($component->code); ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if($component->component_type == 'basic'): ?>
                                                    <span class="badge bg-primary">Basic</span>
                                                <?php elseif($component->component_type == 'allowance'): ?>
                                                    <span class="badge bg-success">Allowance</span>
                                                <?php elseif($component->component_type == 'deduction'): ?>
                                                    <span class="badge bg-danger">Deduction</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Other</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <?php if($amount > 0): ?>
                                                    <strong><?php echo e(number_format($amount, 2)); ?></strong>
                                                <?php else: ?>
                                                    <span class="text-muted">—</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <td colspan="2" class="fw-bold">Basic Salary</td>
                                        <td class="text-end fw-bold"><?php echo e(number_format($basicSalary, 2)); ?></td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" class="fw-bold">Total Allowances</td>
                                        <td class="text-end fw-bold text-success">+ <?php echo e(number_format($grossSalary - $basicSalary, 2)); ?></td>
                                    </tr>
                                    <tr class="table-primary">
                                        <td colspan="2" class="fw-bold">Gross Salary</td>
                                        <td class="text-end fw-bold"><?php echo e(number_format($grossSalary, 2)); ?></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Salary Summary</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card bg-primary-lt">
                                    <div class="card-body text-center">
                                        <div class="text-muted">Basic Salary</div>
                                        <div class="h2 mb-0"><?php echo e(number_format($basicSalary, 2)); ?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card bg-success-lt">
                                    <div class="card-body text-center">
                                        <div class="text-muted">Gross Salary</div>
                                        <div class="h2 mb-0"><?php echo e(number_format($grossSalary, 2)); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="alert alert-info">
                                <strong>Tax Information:</strong><br>
                                Taxable Income: <?php echo e(number_format($grossSalary, 2)); ?><br>
                                <small>Note: Deductions will be applied during payroll run based on configured payroll items</small>
                            </div>
                        </div>
                    </div>
                </div>


               
<div class="card mt-3">
    <div class="card-header">
        <h3 class="card-title">Salary History</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-vcenter table-sm">
                <thead>
                    <tr>
                        <th>Effective From</th>
                        <th>Effective To</th>
                        <th class="text-end">Basic Salary</th>
                        <th class="text-end">Gross Salary</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            // Since we're grouping by effective date, we need to get all records for this period
                            $periodRecords = $history->filter(function($item) use ($record) {
                                return $item->effective_from == $record->effective_from &&
                                       $item->effective_to == $record->effective_to;
                            });

                            $recordBasic = $periodRecords->first(function($item) {
                                return $item->salaryComponent && $item->salaryComponent->component_type === 'basic';
                            });

                            $recordGross = $periodRecords->sum(function($item) {
                                if ($item->salaryComponent && $item->salaryComponent->is_part_of_gross) {
                                    return $item->custom_value;
                                }
                                return 0;
                            });
                        ?>
                        <tr>
                            <td><?php echo e(\Carbon\Carbon::parse($record->effective_from)->format('d/m/Y')); ?></td>
                            <td><?php echo e($record->effective_to ? \Carbon\Carbon::parse($record->effective_to)->format('d/m/Y') : 'Current'); ?></td>
                            <td class="text-end"><?php echo e(number_format($recordBasic->custom_value ?? 0, 2)); ?></td>
                            <td class="text-end"><?php echo e(number_format($recordGross, 2)); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted">No salary history found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php echo e($history->links()); ?>

    </div>
</div>
            </div>
        </div>
    </div>
</div>


<div class="modal modal-blur fade" id="editSalaryModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Salary Structure for <?php echo e($employee->full_name); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo e(route('employee-salary.update-individual', $employee->uuid)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required">Effective Date</label>
                        <input type="date" class="form-control" name="effective_from" value="<?php echo e(now()->format('Y-m-d')); ?>" required>
                        <small class="form-hint">New salary structure will be effective from this date</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Salary Components</label>
                        <div class="table-responsive">
                            <table class="table table-vcenter">
                                <thead>
                                    <tr>
                                        <th>Component</th>
                                        <th>Type</th>
                                        <th class="text-end">Amount (TZS)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $components; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $component): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $currentValue = $currentStructures[$component->id]->amount ?? 0;
                                        ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold"><?php echo e($component->name); ?></div>
                                                <?php if($component->code): ?>
                                                    <div class="text-muted small"><?php echo e($component->code); ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if($component->component_type == 'basic'): ?>
                                                    <span class="badge bg-primary">Basic</span>
                                                <?php elseif($component->component_type == 'allowance'): ?>
                                                    <span class="badge bg-success">Allowance</span>
                                                <?php elseif($component->component_type == 'deduction'): ?>
                                                    <span class="badge bg-danger">Deduction</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Other</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <input type="hidden" name="components[<?php echo e($loop->index); ?>][salary_component_id]" value="<?php echo e($component->id); ?>">
                                                <input type="number"
                                                       class="form-control form-control-sm text-end"
                                                       name="components[<?php echo e($loop->index); ?>][component_id]"
                                                       value="<?php echo e(old("components.{$loop->index}.amount", $currentValue)); ?>"
                                                       step="1000"
                                                       style="width: 150px; text-align: right;">
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="alert alert-info mt-3">
                            <strong>Note:</strong> All amounts are fixed TZS values. Enter the exact amount for each component.
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary ms-auto">Update Salary Structure</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\employee-salary-management\show.blade.php ENDPATH**/ ?>