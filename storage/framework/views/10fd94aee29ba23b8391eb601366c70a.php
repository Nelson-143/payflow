
<div class="card">
    <div class="card-header">
        <div class="card-title"><?php echo e(__('Settings')); ?></div>
    </div>
    <div class="list-group list-group-flush">
        <a href="<?php echo e(route('profile.edit')); ?>" class="list-group-item list-group-item-action <?php echo e(request()->routeIs('profile.edit') ? 'active' : ''); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                <path d="M12 10m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                <path d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855" />
            </svg>
            <?php echo e(__('Profile & Company')); ?>

        </a>
     

          <a href="<?php echo e(route('settings.attendance')); ?>" class="list-group-item list-group-item-action <?php echo e(request()->routeIs('settings.attendance') ? 'active' : ''); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-week">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12" />
                <path d="M16 3v4" />
                <path d="M8 3v4" />
                <path d="M4 11h16" />
                <path d="M7 14h.013" />
                <path d="M10.01 14h.005" />
                <path d="M13.01 14h.005" />
                <path d="M16.015 14h.005" />
                <path d="M13.015 17h.005" />
                <path d="M7.01 17h.005" />
                <path d="M10.01 17h.005" />
            </svg>
            <?php echo e(__('Attendance Modes')); ?>

        </a>




        <?php if(auth()->user()->account->attendance_mode == 'biometric'): ?>
         <a href="<?php echo e(route('biometric-devices.index')); ?>" class="list-group-item list-group-item-action <?php echo e(request()->routeIs('biometric-devices.*') ? 'active' : ''); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-fingerprint-scan">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M9 11a3 3 0 0 1 6 0c0 1.657 .612 3.082 1 4" />
                <path d="M12 11v1.75c-.001 1.11 .661 2.206 1 3.25" />
                <path d="M9 14.25c.068 .58 .358 1.186 .5 1.75" />
                <path d="M4 8v-2a2 2 0 0 1 2 -2h2" />
                <path d="M4 16v2a2 2 0 0 0 2 2h2" />
                <path d="M16 4h2a2 2 0 0 1 2 2v2" />
                <path d="M16 20h2a2 2 0 0 0 2 -2v-2" />
            </svg>
            <?php echo e(__('Biometric Devices')); ?>

        </a>
        <?php endif; ?>


        <?php if(auth()->user()->account->portal_enabled): ?>
        <!-- <a href="<?php echo e(route('profile.company-settings')); ?>" class="list-group-item list-group-item-action <?php echo e(request()->routeIs('profile.company-settings') ? 'active' : ''); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94-1.543.826-3.31 2.37-2.37c1 .608 2.296 .07 2.572 -1.065z" />
                <circle cx="12" cy="12" r="3" />
            </svg>
            <?php echo e(__('Company Settings')); ?>

        </a> -->
        <?php endif; ?>

          <a href="<?php echo e(route('settings.payroll')); ?>" class="list-group-item list-group-item-action <?php echo e(request()->routeIs('settings.payroll') ? 'active' : ''); ?>">
           <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-adjustments-code">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M4 10a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
            <path d="M6 4v4" /><path d="M6 12v8" />
            <path d="M13.557 14.745a2 2 0 1 0 -1.557 3.255" />
            <path d="M12 4v10" />
            <path d="M12 18v2" />
            <path d="M16 7a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
            <path d="M18 4v1" />
            <path d="M18 9v4" /><path d="M20 21l2 -2l-2 -2" /><path d="M17 17l-2 2l2 2" /></svg>
            <?php echo e(__('Payroll Settings')); ?>

        </a>

        <!-- <a href="<?php echo e(route('profile.billing-settings')); ?>" class="list-group-item list-group-item-action <?php echo e(request()->routeIs('profile.billing-settings') ? 'active' : ''); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                <line x1="3" y1="11" x2="21" y2="11" />
                <line x1="7" y1="15" x2="7.01" y2="15" />
                <line x1="11" y1="15" x2="13" y2="15" />
            </svg>
            <?php echo e(__('Billing & Subscription')); ?>

        </a> -->
    </div>
</div>
<?php /**PATH C:\rstoresV1R\payflow\resources\views/profile/component/menu.blade.php ENDPATH**/ ?>