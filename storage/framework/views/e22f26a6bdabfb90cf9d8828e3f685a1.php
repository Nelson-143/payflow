<?php $__env->startSection('content'); ?>
    <form class="card card-md" action="<?php echo e(route('password.confirm')); ?>" method="POST" autocomplete="off" novalidate>
        <?php echo csrf_field(); ?>
        <div class="card-body text-center">
            <div class="mb-4">
                <h2 class="card-title">
                    <?php echo e(__('Confirm Password')); ?>

                </h2>
                <p class="text-secondary">
                    <?php echo e(__('This is a secure area of the application. Please confirm your password before continuing.')); ?>

                </p>
            </div>
            <div class="mb-4">
                <span class="avatar avatar-xl mb-3 shadow-none" style="background-image: url(<?php echo e(Avatar::create(Auth::user()->name)->toBase64()); ?>)"></span>
                <h3><?php echo e(Auth::user()->name); ?></h3>
            </div>
            <div class="mb-4">
                <label for="password" class="visually-hidden">
                    Password
                </label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Password&hellip;">
            </div>
            <div>
                <button type="submit" class="btn btn-primary w-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 11m0 2a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2z" /><path d="M12 16m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" /><path d="M8 11v-5a4 4 0 0 1 8 0" /></svg>
                    <?php echo e(__('Confirm')); ?>

                </button>
            </div>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\auth\confirm-password.blade.php ENDPATH**/ ?>