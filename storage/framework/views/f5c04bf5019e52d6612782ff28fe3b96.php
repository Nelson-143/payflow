<?php $__env->startSection('title', 'Plans & billing'); ?>
<?php $__env->startSection('content'); ?>
<div class="container-xl py-4 payflow-billing">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div><div class="text-uppercase text-muted small fw-bold">Billing</div><h1 class="mb-1">Choose what fits your team</h1><p class="text-muted mb-0">Simple monthly plans. Your payroll data always remains visible.</p></div>
        <span class="badge bg-<?php echo e($subscription->accessState() === 'read_only' ? 'red' : 'green'); ?>-lt fs-6"><?php echo e(str_replace('_', ' ', ucfirst($subscription->accessState()))); ?></span>
    </div>
    <?php if($subscription->accessState() === 'trial'): ?><div class="alert alert-success">Your 7-day free trial ends <?php echo e($subscription->trial_ends_at->format('d M Y')); ?>.</div><?php endif; ?>
    <?php if($subscription->accessState() === 'grace'): ?><div class="alert alert-warning">You are in the 5-day grace period with full access until <?php echo e($subscription->grace_ends_at->format('d M Y')); ?>.</div><?php endif; ?>
    <?php if($subscription->accessState() === 'read_only'): ?><div class="alert alert-warning">Your workspace is read-only. You can view and export existing data, but cannot create or update records.</div><?php endif; ?>
    <div class="row g-3">
        <?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-6 col-xl-3"><div class="card h-100 <?php echo e($plan->slug === 'flow-core' ? 'border-success' : ''); ?>">
            <div class="card-body d-flex flex-column">
                <h2><?php echo e($plan->name); ?></h2><p class="text-muted" style="min-height:48px"><?php echo e($plan->description); ?></p>
                <div class="display-6 fw-bold mb-3"><?php echo e($plan->price ? 'TZS '.number_format($plan->price) : 'Let’s talk'); ?><small class="fs-6 text-muted"><?php echo e($plan->price ? '/month' : ''); ?></small></div>
                <p><strong><?php echo e($plan->employee_limit ?: 'Flexible'); ?></strong> employees<br><strong><?php echo e($plan->user_limit ?: 'Flexible'); ?></strong> users</p>
                <a class="btn btn-payflow mt-auto" href="<?php echo e(route('subscriptions.pay', $plan)); ?>"><?php echo e($plan->price ? 'Choose plan' : 'Request custom plan'); ?></a>
            </div>
        </div></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php if($payments->isNotEmpty()): ?><div class="card mt-4"><div class="card-header"><h3 class="card-title">Payment requests</h3></div><div class="table-responsive"><table class="table table-vcenter"><thead><tr><th>Date</th><th>Plan</th><th>Amount</th><th>Status</th></tr></thead><tbody><?php $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><?php echo e($payment->created_at->format('d M Y')); ?></td><td><?php echo e($payment->plan->name); ?></td><td>TZS <?php echo e(number_format($payment->amount)); ?></td><td><span class="badge"><?php echo e(ucfirst($payment->status)); ?></span></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tbody></table></div></div><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views/subscriptions/index.blade.php ENDPATH**/ ?>