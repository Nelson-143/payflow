<?php $__env->startSection('title', 'Deductions'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <?php echo $__env->make('partials._salary-config-tabs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php echo $__env->make('partials._breadcrumbs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        
        <div class="row row-deck row-cards mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Total Deductions</div>
                        </div>
                        <div class="h1 mb-2"><?php echo e($stats['total']); ?></div>
                        <div class="d-flex mb-2">
                            <div>All deduction rules</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Statutory</div>
                        </div>
                        <div class="h1 mb-2"><?php echo e($stats['statutory']); ?></div>
                        <div class="d-flex mb-2">
                            <div>Government mandated</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Voluntary</div>
                        </div>
                        <div class="h1 mb-2"><?php echo e($stats['voluntary']); ?></div>
                        <div class="d-flex mb-2">
                            <div>Employee opted-in</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Active</div>
                        </div>
                        <div class="h1 mb-2"><?php echo e($stats['active']); ?></div>
                        <div class="d-flex mb-2">
                            <div>Currently active</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title"><?php echo e(__('Deductions List')); ?></h3>
                </div>
                <div class="card-actions">
                    <a href="<?php echo e(route('deductions.create')); ?>" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                        <?php echo e(__('Add Deduction')); ?>

                    </a>
                </div>
            </div>

            <div class="card-body border-bottom py-3">
                <div class="d-flex">
                    <div class="text-secondary">
                        Show
                        <div class="mx-2 d-inline-block">
                            <select id="perPage" class="form-select form-select-sm" style="width: 70px;">
                                <option value="5" <?php echo e(request('perPage', 15) == 5 ? 'selected' : ''); ?>>5</option>
                                <option value="10" <?php echo e(request('perPage', 15) == 10 ? 'selected' : ''); ?>>10</option>
                                <option value="15" <?php echo e(request('perPage', 15) == 15 ? 'selected' : ''); ?>>15</option>
                                <option value="25" <?php echo e(request('perPage', 15) == 25 ? 'selected' : ''); ?>>25</option>
                            </select>
                        </div>
                        entries
                    </div>
                    <div class="ms-auto text-secondary">
                        Search:
                        <div class="ms-2 d-inline-block">
                            <input type="text" id="search" class="form-control form-control-sm" placeholder="Search deductions..." value="<?php echo e(request('search')); ?>">
                        </div>
                    </div>
                </div>
            </div>

            <div id="table-container">
                <?php echo $__env->make('deductions.partials.table', compact('deductions'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>
    </div>
</div>


<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1080">
    <div id="successToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M5 12l5 5l10 -10" />
                </svg>
                <span id="successMessage"></span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
    <div id="errorToast" class="toast align-items-center text-white bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <circle cx="12" cy="12" r="9" />
                    <line x1="12" y1="8" x2="12" y2="12" />
                    <line x1="12" y1="16" x2="12.01" y2="16" />
                </svg>
                <span id="errorMessage"></span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('page-styles'); ?>
<style>
    /* Modern Salary Config Tabs - High Contrast & Brand Aligned */
    .salary-config-tabs {
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .salary-config-tabs .nav-link {
        border: 2px solid transparent;
        border-radius: var(--tblr-border-radius);
        color: var(--tblr-secondary);
        font-weight: 600;
        padding: 0.5rem 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s ease;
        background: var(--tblr-bg-surface-tertiary);
        margin: 0;
        position: relative;
        font-size: 0.875rem;
    }

    .salary-config-tabs .nav-link:hover {
        color: #4ba600;
        background: rgba(186, 117, 23, 0.08);
        border-color: rgba(186, 117, 23, 0.3);
        transform: translateY(-1px);
    }

    /* Active Tab - Golden Orange with Dark Text for Max Contrast */
    .salary-config-tabs .nav-link.active {
        color: #1a1a1a;
        background: linear-gradient(135deg, #FFF4E6 0%, #FFE8CC 100%);
        border-color: #4ba600;
        box-shadow: 0 4px 12px rgba(186, 117, 23, 0.15);
        font-weight: 700;
    }

    /* Icon Styling - Consistent coloring */
    .salary-config-tabs .nav-link lord-icon {
        width: 18px !important;
        height: 18px !important;
        flex-shrink: 0;
    }

    /* Inactive icons: brand orange */
    .salary-config-tabs .nav-link:not(.active) lord-icon {
        --primary: #4ba600;
        --secondary: #E0B87A;
    }

    /* Active icons: darker orange for contrast on light bg */
    .salary-config-tabs .nav-link.active lord-icon {
        --primary: #9A5A0F;
        --secondary: #4ba600;
    }

    /* Active indicator dot/badge */
    .salary-config-tabs .nav-link.active::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 50%;
        transform: translateX(-50%);
        width: 20px;
        height: 3px;
        background: #4ba600;
        border-radius: 2px;
    }

    /* Responsive: Icons only on mobile */
    @media (max-width: 768px) {
        .salary-config-tabs .nav-link span {
            display: none;
        }
        .salary-config-tabs .nav-link {
            padding: 0.5rem 0.875rem;
            justify-content: center;
        }
        .salary-config-tabs .nav-link.active::after {
            width: 16px;
        }
    }

    /* Smooth micro-interactions */
    .salary-config-tabs .nav-link {
        will-change: transform;
    }
    .salary-config-tabs .nav-link:hover lord-icon {
        animation: iconPulse 0.3s ease;
    }

    @keyframes iconPulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.15); }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('page-scripts'); ?>
<script>
    function loadTable() {
        const perPage = document.getElementById('perPage').value;
        const search = document.getElementById('search').value;

        let url = `<?php echo e(route('deductions.index')); ?>?perPage=${perPage}&search=${search}`;

        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('table-container').innerHTML = data.html;
        })
        .catch(error => showToast('error', 'Error loading data'));
    }

    document.getElementById('perPage').addEventListener('change', loadTable);
    document.getElementById('search').addEventListener('keyup', e => { if (e.key === 'Enter') loadTable(); });

    function showToast(type, message) {
        const toast = type === 'success' ? document.getElementById('successToast') : document.getElementById('errorToast');
        const messageSpan = type === 'success' ? document.getElementById('successMessage') : document.getElementById('errorMessage');
        messageSpan.textContent = message;
        new bootstrap.Toast(toast, { delay: 3000 }).show();
    }

    function toggleStatus(uuid, isActive) {
        if (confirm(`Are you sure you want to ${isActive ? 'deactivate' : 'activate'} this deduction?`)) {
            fetch(`/deductions/${uuid}/toggle-status`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadTable();
                    showToast('success', data.message);
                } else {
                    showToast('error', data.message);
                }
            })
            .catch(error => showToast('error', 'Error updating status'));
        }
    }

    function deleteDeduction(uuid) {
        if (confirm('Are you sure you want to delete this deduction? This action cannot be undone.')) {
            fetch(`/deductions/${uuid}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadTable();
                    showToast('success', data.message);
                } else {
                    showToast('error', data.message);
                }
            })
            .catch(error => showToast('error', 'Error deleting deduction'));
        }
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\deductions\index.blade.php ENDPATH**/ ?>