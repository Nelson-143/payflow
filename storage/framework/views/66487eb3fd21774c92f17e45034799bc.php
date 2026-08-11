<?php $__env->startSection('title'); ?>
Payments History
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1><?php echo e(__('Payment History for')); ?> <?php echo e($liability->name); ?></h1> <!-- Updated to show liability name -->

    <?php if($payments->isEmpty()): ?>
        <p>No payment history found.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th><?php echo e(__('Date')); ?></th>
                    <th><?php echo e(__('Amount Paid')); ?></th>
                    <th><?php echo e(__('Account Holder')); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e(\Carbon\Carbon::parse($payment->paid_at)->toFormattedDateString()); ?></td>
                        <td><?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format($payment->amount_paid, 2)); ?></td>
                        <td><?php echo e($payment->account->customer->name ?? 'Personal Debt'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php endif; ?>

    <h2 class="mt-4"><?php echo e(__('Payment Scheme')); ?></h2>
    <div class="card">
        <div class="card-body">
            <h5><?php echo e(__('Total Liability Amount')); ?>: <?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format($liability->amount, 2)); ?></h5>
            <h5><?php echo e(__('Total Amount Paid')); ?>: <?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format($payments->sum('amount_paid'), 2)); ?></h5>
            <h5><?php echo e(__('Remaining Balance')); ?>: <?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format($liability->amount - $payments->sum('amount_paid'), 2)); ?></h5>

            <?php
                $remainingBalance = $liability->amount - $payments->sum('amount_paid');
                $monthlyPayment = 100; // Example fixed monthly payment
                $monthsToPayOff = ceil($remainingBalance / $monthlyPayment);
                $totalPayment = $monthlyPayment * $monthsToPayOff;
            ?>

            <h5><?php echo e(__('Suggested Monthly Payment')); ?>: <?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format($monthlyPayment, 2)); ?></h5>
            <h5><?php echo e(__('Estimated Months to Pay Off')); ?>: <?php echo e($monthsToPayOff); ?></h5>
            <h5><?php echo e(__('Total Payment with Suggested Plan')); ?>: <?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format($totalPayment, 2)); ?></h5>

            <p><?php echo e(__('This payment scheme is based on a fixed monthly payment of ')); ?> <?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format($monthlyPayment, 2)); ?>. <?php echo e(__('Adjust the payment amount according to your financial situation for a more personalized plan')); ?>.</p>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\liabilities\history.blade.php ENDPATH**/ ?>