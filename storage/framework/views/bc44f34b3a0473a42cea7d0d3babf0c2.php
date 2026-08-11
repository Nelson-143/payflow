<?php $__env->startSection('title', 'Verification Required'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="page-header">
        <h1 class="page-title">PayFlow ⚡ Verification Required</h1>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="text-center">
                <h2>Please Verify Your Email Address</h2>
                <p class="text-muted">
                    We’ve sent a verification link to your email address. Please check your inbox and click the link to verify your account.
                </p>
                <div class="text-muted">
                    Didn’t get the email?
                    <form action="<?php echo e(route('verification.resend')); ?>" method="POST" class="d-inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-link p-0 align-baseline">
                            Resend verification link
                        </button>
                    </form>
                    ⚡
                </div>
                <p class="text-center text-muted mb-4">
                    Secure payroll access powered by Romansofts 🚀
                </p>
            </div>
        </div>
    </div>

    <div class="text-center text-secondary mt-3">
        Powered by <strong>Romansofts</strong> • Payroll made simple ✨
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\auth\verification-required.blade.php ENDPATH**/ ?>