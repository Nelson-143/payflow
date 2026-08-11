<?php $__env->startSection('content'); ?>
<div class="email-container">
    <div class="email-header">
        <div class="logo-container">
            <p style="font-size: 24px;">PayFlow</p>
            <p style="font-size: 14px;">by Romansofts</p>
        </div>
    </div>
    <div class="email-body">
        <h1>Welcome to PayFlow ⚡</h1>
        <p>You're about to experience payroll like never before. Romansofts combines powerful analytics, intuitive design, and cutting-edge technology to simplify compliance and empower your business.</p>

        <a href="<?php echo e($verificationUrl); ?>" class="btn" style="background-color:#1a3c6e; color:#fff; padding:12px 24px; border-radius:6px; text-decoration:none;">
            Activate Your PayFlow Account 🚀
        </a>

        <p style="font-size: 14px; color: #64748b;">Please verify your email within 24 hours to complete your registration.</p>

        <p>Thank you for choosing PayFlow. We’re excited to have you on board!</p>
    </div>
    <div class="email-footer">
        <p>If you did not request this account, please disregard this email.</p>
        <div class="separator"></div>

        <p>&copy; <?php echo e(date('Y')); ?> PayFlow by Romansofts. All rights reserved.</p>
        <div class="contact-info">
            <p>Romansofts | Tanzania, Dar es Salaam | <a href="mailto:support@romansofts.co.tz" style="color: #1a3c6e; text-decoration: none;">support@romansofts.co.tz</a></p>
            <p><a href="https://romansofts.co.tz" style="color: #76c417; text-decoration: none;">romansofts</a> | <a href="https://romansofts.co.tz" style="color: #e5920e; text-decoration: none;">Romansofts</a></p>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.email', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\emails\verify-email.blade.php ENDPATH**/ ?>