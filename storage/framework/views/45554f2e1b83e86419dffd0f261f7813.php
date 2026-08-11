<?php $__env->startSection('title', 'Departments'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    <?php echo e(__('Departments')); ?>

                </h2>
                <div class="text-muted mt-1">
                    <?php echo e(__('Manage employee departments')); ?>

                </div>
            </div>
        </div>

        <?php echo $__env->make('partials._breadcrumbs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title">
                        <?php echo e(__('Departments')); ?>

                    </h3>
                </div>
                <div class="card-actions">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createDepartmentModal">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                        <?php echo e(__('Add Department')); ?>

                    </button>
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
                            <input type="text" id="search" class="form-control form-control-sm" placeholder="Search departments..." value="<?php echo e(request('search')); ?>">
                        </div>
                    </div>
                </div>
            </div>

            <div id="table-container">
                <?php echo $__env->make('departments.partials.table', compact('departments', 'departmentCounts'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>
    </div>
</div>


<div class="modal modal-blur fade" id="createDepartmentModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php echo e(__('Create Department')); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createDepartmentForm">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required"><?php echo e(__('Department Name')); ?></label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?php echo e(__('Department Code')); ?></label>
                        <input type="text" class="form-control" name="code" placeholder="e.g., IT001, HR001">
                        <small class="form-hint">Optional unique code for the department</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?php echo e(__('Description')); ?></label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Enter department description"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                        <?php echo e(__('Cancel')); ?>

                    </button>
                    <button type="submit" class="btn btn-primary ms-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                        <?php echo e(__('Create Department')); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal modal-blur fade" id="editDepartmentModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php echo e(__('Edit Department')); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editDepartmentForm">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <input type="hidden" name="uuid" id="edit_uuid">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required"><?php echo e(__('Department Name')); ?></label>
                        <input type="text" class="form-control" name="name" id="edit_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?php echo e(__('Department Code')); ?></label>
                        <input type="text" class="form-control" name="code" id="edit_code" placeholder="e.g., IT001, HR001">
                        <small class="form-hint">Optional unique code for the department</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?php echo e(__('Description')); ?></label>
                        <textarea class="form-control" name="description" id="edit_description" rows="3" placeholder="Enter department description"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                        <?php echo e(__('Cancel')); ?>

                    </button>
                    <button type="submit" class="btn btn-primary ms-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M4 4v16h16" />
                            <path d="M20 4l-8 8l-4 -4l-8 8" />
                        </svg>
                        <?php echo e(__('Update Department')); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal modal-blur fade" id="deleteDepartmentModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-danger"></div>
            <div class="modal-body text-center py-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 9v4" />
                    <path d="M12 17h.01" />
                    <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9-9 9-9-1.8-9-9 1.8-9 9-9z" />
                </svg>
                <h3><?php echo e(__('Delete Department')); ?></h3>
                <div class="text-secondary">
                    <?php echo e(__('Are you sure you want to delete')); ?> <strong id="delete_department_name"></strong>?
                    <br>
                    <?php echo e(__('This action cannot be undone.')); ?>

                </div>
                <form id="deleteDepartmentForm" method="POST" class="mt-3">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger w-100">
                        <?php echo e(__('Confirm Delete')); ?>

                    </button>
                </form>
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

        fetch(`<?php echo e(route('departments.index')); ?>?perPage=${perPage}&search=${search}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('table-container').innerHTML = data.html;
            // Update pagination info
            const paginationInfo = document.querySelector('.card-footer');
            if (paginationInfo) {
                paginationInfo.innerHTML = `
                    <p class="m-0 text-secondary d-none d-sm-block">
                        Showing <span>${data.from}</span> to <span>${data.to}</span> of <span>${data.total}</span> entries
                    </p>
                    <ul class="pagination m-0 ms-auto">
                        ${data.pagination}
                    </ul>
                `;
            }
        });
    }

    // Event listeners for filters
    document.getElementById('perPage').addEventListener('change', loadTable);
    document.getElementById('search').addEventListener('keyup', function(e) {
        if (e.key === 'Enter') loadTable();
    });

    // Create Department
    document.getElementById('createDepartmentForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const form = this;
        const submitBtn = form.querySelector('button[type="submit"]');

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Creating...';

        fetch('<?php echo e(route("departments.store")); ?>', {
            method: 'POST',
            body: new FormData(form),
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('createDepartmentModal')).hide();
                form.reset();
                loadTable();
                showToast('success', data.message);
            } else {
                showToast('error', data.message);
            }
        })
        .catch(error => {
            showToast('error', 'Error creating department');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19" /><line x1="5" y1="12" x2="19" y2="12" /></svg> Create Department';
        });
    });

    // Edit Department
    function editDepartment(uuid) {
        fetch(`/departments/${uuid}/edit`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit_uuid').value = uuid;
            document.getElementById('edit_name').value = data.name;
            document.getElementById('edit_code').value = data.code || '';
            document.getElementById('edit_description').value = data.description || '';

            new bootstrap.Modal(document.getElementById('editDepartmentModal')).show();
        });
    }

    document.getElementById('editDepartmentForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const uuid = document.getElementById('edit_uuid').value;
        const form = this;
        const submitBtn = form.querySelector('button[type="submit"]');
        const formData = new FormData(form);

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Updating...';

        fetch(`/departments/${uuid}`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('editDepartmentModal')).hide();
                loadTable();
                showToast('success', data.message);
            } else {
                showToast('error', data.message);
            }
        })
        .catch(error => {
            showToast('error', 'Error updating department');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 4v16h16" /><path d="M20 4l-8 8l-4 -4l-8 8" /></svg> Update Department';
        });
    });

    // Delete Department
    function deleteDepartment(uuid, name) {
        document.getElementById('delete_department_name').textContent = name;
        const form = document.getElementById('deleteDepartmentForm');
        form.action = `/departments/${uuid}`;
        new bootstrap.Modal(document.getElementById('deleteDepartmentModal')).show();
    }

    document.getElementById('deleteDepartmentForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const form = this;
        const submitBtn = form.querySelector('button[type="submit"]');

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Deleting...';

        fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('deleteDepartmentModal')).hide();
                loadTable();
                showToast('success', data.message);
            } else {
                showToast('error', data.message);
            }
        })
        .catch(error => {
            showToast('error', 'Error deleting department');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Confirm Delete';
        });
    });

    // Toast notification
    function showToast(type, message) {
        // You can implement a proper toast notification here
        alert(message); // Simple fallback
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\departments\index.blade.php ENDPATH**/ ?>