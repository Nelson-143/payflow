<?php $__env->startSection('title', 'Leave Applications'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    <?php echo e(__('Leave Applications')); ?>

                </h2>
                <div class="text-muted mt-1">
                    <?php echo e(__('Manage employee leave requests')); ?>

                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <a href="<?php echo e(route('leave-applications.create')); ?>" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                    <?php echo e(__('New Leave Application')); ?>

                </a>
            </div>
        </div>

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
                            <div class="subheader">Pending</div>
                            <div class="ms-auto lh-1">
                                <div class="dropdown">
                                    <a class="dropdown-toggle text-muted" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Filter</a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a class="dropdown-item" href="<?php echo e(route('leave-applications.index', ['status' => 'pending'])); ?>">View All Pending</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="h1 mb-2"><?php echo e($statusCounts['pending']); ?></div>
                        <div class="d-flex mb-2">
                            <div>Awaiting approval</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Approved</div>
                        </div>
                        <div class="h1 mb-2"><?php echo e($statusCounts['approved']); ?></div>
                        <div class="d-flex mb-2">
                            <div>Approved leaves</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Rejected</div>
                        </div>
                        <div class="h1 mb-2"><?php echo e($statusCounts['rejected']); ?></div>
                        <div class="d-flex mb-2">
                            <div>Rejected applications</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Cancelled</div>
                        </div>
                        <div class="h1 mb-2"><?php echo e($statusCounts['cancelled']); ?></div>
                        <div class="d-flex mb-2">
                            <div>Cancelled applications</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title">
                        <?php echo e(__('Leave Applications List')); ?>

                    </h3>
                </div>
            </div>

            <div class="card-body border-bottom py-3">
                <div class="row g-2">
                    <div class="col">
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
                    </div>
                    <div class="col">
                        <div class="row g-2">
                            <div class="col">
                                <select id="statusFilter" class="form-select form-select-sm">
                                    <option value="">All Status</option>
                                    <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>Pending</option>
                                    <option value="approved" <?php echo e(request('status') == 'approved' ? 'selected' : ''); ?>>Approved</option>
                                    <option value="rejected" <?php echo e(request('status') == 'rejected' ? 'selected' : ''); ?>>Rejected</option>
                                    <option value="cancelled" <?php echo e(request('status') == 'cancelled' ? 'selected' : ''); ?>>Cancelled</option>
                                </select>
                            </div>
                            <div class="col">
                                <select id="employeeFilter" class="form-select form-select-sm">
                                    <option value="">All Employees</option>
                                    <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($employee->id); ?>" <?php echo e(request('employee_id') == $employee->id ? 'selected' : ''); ?>>
                                            <?php echo e($employee->full_name); ?> (<?php echo e($employee->employee_code); ?>)
                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col">
                                <select id="leaveTypeFilter" class="form-select form-select-sm">
                                    <option value="">All Leave Types</option>
                                    <?php $__currentLoopData = $leaveTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($type->id); ?>" <?php echo e(request('leave_type_id') == $type->id ? 'selected' : ''); ?>>
                                            <?php echo e($type->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="text-secondary">
                            Search:
                            <div class="ms-2 d-inline-block">
                                <input type="text" id="search" class="form-control form-control-sm" placeholder="Search by employee..." value="<?php echo e(request('search')); ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="table-container">
                <?php echo $__env->make('leave-applications.partials.table', compact('leaveApplications'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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



<div class="modal modal-blur fade" id="rejectModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Leave Application</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label required">Rejection Reason</label>
                    <textarea class="form-control" id="rejection_reason" rows="3" placeholder="Please provide a reason for rejection..."></textarea>
                    <small class="form-hint">This reason will be visible to the employee</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger ms-auto" id="submitRejection">Confirm Rejection</button>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('page-scripts'); ?>
<script>
    // Load table data with filters
    function loadTable() {
        const perPage = document.getElementById('perPage').value;
        const search = document.getElementById('search').value;
        const status = document.getElementById('statusFilter').value;
        const employeeId = document.getElementById('employeeFilter').value;
        const leaveTypeId = document.getElementById('leaveTypeFilter').value;

        let url = `<?php echo e(route('leave-applications.index')); ?>?perPage=${perPage}&search=${search}`;
        if (status) url += `&status=${status}`;
        if (employeeId) url += `&employee_id=${employeeId}`;
        if (leaveTypeId) url += `&leave_type_id=${leaveTypeId}`;

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('table-container').innerHTML = data.html;
        })
        .catch(error => {
            showToast('error', 'Error loading data');
        });
    }

    // Event listeners for filters
    document.getElementById('perPage').addEventListener('change', loadTable);
    document.getElementById('search').addEventListener('keyup', function(e) {
        if (e.key === 'Enter') loadTable();
    });
    document.getElementById('statusFilter').addEventListener('change', loadTable);
    document.getElementById('employeeFilter').addEventListener('change', loadTable);
    document.getElementById('leaveTypeFilter').addEventListener('change', loadTable);

    // Show toast notification
    function showToast(type, message) {
        const toast = type === 'success' ? document.getElementById('successToast') : document.getElementById('errorToast');
        const messageSpan = type === 'success' ? document.getElementById('successMessage') : document.getElementById('errorMessage');

        messageSpan.textContent = message;
        const bsToast = new bootstrap.Toast(toast, { delay: 3000 });
        bsToast.show();
    }

    // Approve application
    function approveLeave(uuid) {
        if (confirm('Are you sure you want to approve this leave application?')) {
            fetch(`/leave-applications/${uuid}/approve`, {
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
            .catch(error => {
                showToast('error', 'Error approving leave application');
            });
        }
    }

    // Show reject modal
    let currentRejectUuid = null;

    function showRejectModal(uuid) {
        currentRejectUuid = uuid;
        new bootstrap.Modal(document.getElementById('rejectModal')).show();
    }

    // Submit rejection
    document.getElementById('submitRejection').addEventListener('click', function() {
        const reason = document.getElementById('rejection_reason').value;

        if (!reason) {
            alert('Please provide a rejection reason');
            return;
        }

        fetch(`/leave-applications/${currentRejectUuid}/reject`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ rejection_reason: reason })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('rejectModal')).hide();
                document.getElementById('rejection_reason').value = '';
                loadTable();
                showToast('success', data.message);
            } else {
                showToast('error', data.message);
            }
        })
        .catch(error => {
            showToast('error', 'Error rejecting leave application');
        });
    });

    // Cancel application
    function cancelLeave(uuid) {
        if (confirm('Are you sure you want to cancel this leave application?')) {
            fetch(`/leave-applications/${uuid}/cancel`, {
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
            .catch(error => {
                showToast('error', 'Error cancelling leave application');
            });
        }
    }

    // Delete application
    function deleteLeave(uuid) {
        if (confirm('Are you sure you want to delete this leave application? This action cannot be undone.')) {
            fetch(`/leave-applications/${uuid}`, {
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
            .catch(error => {
                showToast('error', 'Error deleting leave application');
            });
        }
    }
</script>
<?php $__env->stopPush(); ?>



<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\leave-applications\index.blade.php ENDPATH**/ ?>