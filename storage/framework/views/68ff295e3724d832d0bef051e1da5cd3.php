
<div class="table-responsive">
    <table class="table table-bordered table-vcenter" id="salaryTable">
        <thead class="thead-light">
            <tr>
                <th class="text-center" style="width: 5%">#</th>
                <th style="width: 12%">Employee Code</th>
                <th style="width: 15%">Employee Name</th>
                <th style="width: 10%">Branch</th>
                <th style="width: 10%">Department</th>
                <?php $__currentLoopData = $components; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $component): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th class="text-end" style="width: <?php echo e(80 / count($components)); ?>%">
                        <?php echo e($component->name); ?>

                        <?php if($component->code): ?>
                            <br><small class="text-muted"><?php echo e($component->code); ?></small>
                        <?php endif; ?>
                    </th>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <th class="text-end" style="width: 10%">Gross Salary</th>
            </tr>
        </thead>
        <tbody id="salaryTableBody">
            <?php $__currentLoopData = $salaryData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr data-employee-id="<?php echo e($employee['employee_id']); ?>">
                    <td class="text-center"><?php echo e($loop->iteration); ?></td>
                    <td>
                        <a href="<?php echo e(route('employee-salary.show', $employee['uuid'])); ?>" class="text-primary">
                            <?php echo e($employee['employee_code']); ?>

                        </a>
                    </td>
                    <td><?php echo e($employee['full_name']); ?></td>
                    <td><?php echo e($employee['branch']); ?></td>
                    <td><?php echo e($employee['department']); ?></td>
                    <?php $__currentLoopData = $components; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $component): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $compData = $employee['components'][$component->id] ?? ['amount' => 0, 'is_part_of_gross' => false];
                        ?>
                        <td class="text-end">
                            <span class="amount-display"><?php echo e(number_format($compData['amount'], 2)); ?></span>
                            <input type="number"
                                   class="form-control form-control-sm amount-input text-end"
                                   data-component-id="<?php echo e($component->id); ?>"
                                   data-is-part-of-gross="<?php echo e($compData['is_part_of_gross'] ? 'true' : 'false'); ?>"
                                   value="<?php echo e($compData['amount']); ?>"
                                   step="1000"
                                   style="display: none; width: 120px; margin-left: auto;">
                        </td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <td class="text-end">
                        <strong class="gross-salary"><?php echo e(number_format($employee['gross_salary'], 2)); ?></strong>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
        <tfoot class="table-light">
            <tr>
                <td colspan="5" class="fw-bold text-end">Totals:</td>
                <?php $__currentLoopData = $components; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $component): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $total = collect($salaryData)->sum(function($emp) use ($component) {
                            return $emp['components'][$component->id]['amount'] ?? 0;
                        });
                    ?>
                    <td class="text-end fw-bold"><?php echo e(number_format($total, 2)); ?></td>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <td class="text-end fw-bold" id="totalGrossDisplay"><?php echo e(number_format($stats['total_gross'], 2)); ?></td>
            </tr>
            <tr>
                <td colspan="5" class="fw-bold text-end">Average:</td>
                <?php $__currentLoopData = $components; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $component): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $avg = $stats['total_employees'] > 0 ?
                            collect($salaryData)->avg(function($emp) use ($component) {
                                return $emp['components'][$component->id]['amount'] ?? 0;
                            }) : 0;
                    ?>
                    <td class="text-end fw-bold"><?php echo e(number_format($avg, 2)); ?></td>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <td class="text-end fw-bold" id="avgGrossDisplay"><?php echo e(number_format($stats['avg_gross'], 2)); ?></td>
            </tr>
        </tfoot>
    </table>
</div>
<?php /**PATH C:\rstoresV1R\payflow\resources\views\employee-salary-management\partials\table.blade.php ENDPATH**/ ?>