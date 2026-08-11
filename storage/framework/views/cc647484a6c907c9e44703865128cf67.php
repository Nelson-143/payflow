<?php $__env->startSection('content'); ?>
<div class="email-container">
    <div class="email-header">
        <div class="logo-container">
            <p style="font-size: 24px; font-weight: 700; margin: 0; color: #1a1a1a;">PayFlow</p>
            <p style="font-size: 13px; margin: 4px 0 0 0; color: #888780;">by Romansofts</p>
        </div>
    </div>

    <div class="email-body">
        <h1 style="font-size: 22px; font-weight: 600; color: #1a1a1a; margin-bottom: 20px;">Welcome to PayFlow</h1>

        <p>Hi <?php echo e($user->first_name ?? $user->name); ?>,</p>

        <p>Your employee portal account is now active. You can sign in below to view payslips, request leave, check attendance, and manage your profile.</p>

        
        <div style="background: #faf9f7; border: 1px solid #e6e7e9; border-radius: 10px; padding: 24px; margin: 24px 0;">
            <p style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.8px; color: #888780; margin: 0 0 16px 0;">Sign-in Details</p>

            <div style="margin-bottom: 16px;">
                <p style="font-size: 12px; color: #888780; margin: 0 0 4px 0;">Email Address</p>
                <p style="font-size: 15px; font-weight: 500; color: #1a1a1a; margin: 0; font-family: monospace; letter-spacing: 0.3px;"><?php echo e($user->email); ?></p>
            </div>

            <div style="margin-bottom: 4px;">
                <p style="font-size: 12px; color: #888780; margin: 0 0 4px 0;">Temporary Password</p>
                <p style="font-size: 15px; font-weight: 600; color: #A32D2D; margin: 0; font-family: monospace; letter-spacing: 0.3px;"><?php echo e($password); ?></p>
            </div>
        </div>

        
        <div style="text-align: center; margin: 28px 0;">
            <a href="<?php echo e(config('app.url')); ?>/employee/login" style="display: inline-block; background: #4ba600; color: #ffffff; padding: 14px 32px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 15px;">
                Sign In to Portal
            </a>
        </div>

        
        <div style="background: rgba(75,166,0,0.08); border-left: 3px solid #4ba600; padding: 14px 16px; border-radius: 0 6px 6px 0; margin: 20px 0;">
            <p style="margin: 0; font-size: 13px; color: #854F0B; line-height: 1.5;">
                <strong style="color: #4ba600;">First time signing in?</strong> You'll be asked to change your password for security.
            </p>
        </div>

        <p style="color: #5F5E5A; font-size: 14px; line-height: 1.6;">Once you're in, you can:</p>
        <ul style="color: #5F5E5A; font-size: 14px; line-height: 1.8; padding-left: 20px; margin: 8px 0 20px 0;">
            <li>View and download monthly payslips</li>
            <li>Submit leave requests and track approvals</li>
            <li>Check your attendance and overtime records</li>
            <li>Update your personal and contact details</li>
        </ul>

        <p style="font-size: 14px; color: #5F5E5A;">Need help? Reach out to your HR team or reply to this email.</p>

        <p style="margin-top: 24px;">— The PayFlow Team</p>
    </div>

    <div class="email-footer">
        <p style="font-size: 13px; color: #888780; margin: 0 0 12px 0;">If you did not expect this email, please contact your HR administrator.</p>
        <div class="separator"></div>

        <p style="font-size: 12px; color: #888780; margin: 12px 0 4px 0;">&copy; <?php echo e(date('Y')); ?> PayFlow by Romansofts. All rights reserved.</p>
        <div class="contact-info">
            <p style="font-size: 12px; color: #888780; margin: 0;">
                Romansofts · Dar es Salaam, Tanzania ·
                <a href="mailto:support@romansofts.co.tz" style="color: #4ba600; text-decoration: none;">support@romansofts.co.tz</a>
            </p>
            <p style="font-size: 12px; margin: 4px 0 0 0;">
                <a href="https://romansofts.co.tz" style="color: #4ba600; text-decoration: none; font-weight: 500;">romansofts.co.tz</a>
            </p>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.email', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\emails\employee-welcome.blade.php ENDPATH**/ ?>