<?php $__env->startSection('title', 'Employees'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    <?php echo e(__('Employees')); ?>

                </h2>
            </div>
           
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">

        
        <?php if($portalEnabled): ?>
            <button type="button" class="btn btn-success" id="bulkGrantBtn" disabled>
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                     viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <circle cx="9" cy="7" r="4" />
                    <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                </svg>
                <?php echo e(__('Bulk Grant Access')); ?>

            </button>
        <?php endif; ?>

        
        <div class="dropdown">
            <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                     viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                    <polyline points="7 11 12 16 17 11" />
                    <line x1="12" y1="4" x2="12" y2="16" />
                </svg>
                <?php echo e(__('Export')); ?>

            </button>
            <div class="dropdown-menu">
                <a class="dropdown-item" href="<?php echo e(route('employees.export', ['format' => 'csv'])); ?>">
                    <?php echo e(__('Export as CSV')); ?>

                </a>
                <a class="dropdown-item" href="<?php echo e(route('employees.export', ['format' => 'excel'])); ?>">
                    <?php echo e(__('Export as Excel')); ?>

                </a>
            </div>
        </div>

        
        <a href="<?php echo e(route('employees.import')); ?>" class="btn btn-outline-success">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                 viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                 stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                <polyline points="7 11 12 16 17 11" />
                <line x1="12" y1="4" x2="12" y2="16" />
            </svg>
            <?php echo e(__('Import Employees')); ?>

        </a>

        
        <a href="<?php echo e(route('employees.create')); ?>" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                 viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                 stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <line x1="12" y1="5" x2="12" y2="19" />
                <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            <?php echo e(__('Add Employee')); ?>

        </a>
    </div>
</div>

        </div>

        <?php echo $__env->make('partials._breadcrumbs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible" role="alert">
                <h3 class="mb-1">Success</h3>
                <p><?php echo e(session('success')); ?></p>
                <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible" role="alert">
                <h3 class="mb-1">Error</h3>
                <p><?php echo e(session('error')); ?></p>
                <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
        <?php endif; ?>

        
        <div class="row row-deck row-cards mb-3">
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Total Employees</div>
                        </div>
                        <div class="h1 mb-2"><?php echo e($stats['total']); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Active Employees</div>
                        </div>
                        <div class="h1 mb-2"><?php echo e($stats['active']); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">With Portal Access</div>
                        </div>
                        <div class="h1 mb-2"><?php echo e($stats['with_portal']); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Without Access</div>
                        </div>
                        <div class="h1 mb-2"><?php echo e($stats['without_portal']); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-actions w-100">
                    <div class="row g-2">
                        <div class="col">
                            <h3 class="card-title"><?php echo e(__('Employee List')); ?></h3>
                        </div>
                        <div class="col-auto">
                            <form method="GET" action="<?php echo e(route('employees.index')); ?>" class="row g-2">
                                <div class="col-auto">
                                    <select name="branch_id" class="form-select form-select-sm">
                                        <option value="">All Branches</option>
                                        <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($branch->id); ?>" <?php echo e(request('branch_id') == $branch->id ? 'selected' : ''); ?>>
                                                <?php echo e($branch->name); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div class="col-auto">
                                    <select name="department_id" class="form-select form-select-sm">
                                        <option value="">All Departments</option>
                                        <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($department->id); ?>" <?php echo e(request('department_id') == $department->id ? 'selected' : ''); ?>>
                                                <?php echo e($department->name); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div class="col-auto">
                                    <select name="portal_access" class="form-select form-select-sm">
                                        <option value="">All Access</option>
                                        <option value="with_access" <?php echo e(request('portal_access') == 'with_access' ? 'selected' : ''); ?>>With Portal Access</option>
                                        <option value="without_access" <?php echo e(request('portal_access') == 'without_access' ? 'selected' : ''); ?>>Without Access</option>
                                    </select>
                                </div>
                                <div class="col-auto">
                                    <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                                    <a href="<?php echo e(route('employees.index')); ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
                                </div>
                            </form>
                        </div>
                        <div class="col-auto">
                            <form method="GET" action="<?php echo e(route('employees.index')); ?>" class="row g-2">
                                <div class="col-auto">
                                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search..." value="<?php echo e(request('search')); ?>">
                                </div>
                                <div class="col-auto">
                                    <button type="submit" class="btn btn-sm btn-primary">Search</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body border-bottom py-3">
                <div class="d-flex">
                    <div class="text-secondary">
                        Show
                        <div class="mx-2 d-inline-block">
                            <select onchange="window.location.href = this.value" class="form-select form-select-sm">
                                <option value="<?php echo e(request()->fullUrlWithQuery(['perPage' => 5])); ?>" <?php echo e(request('perPage', 15) == 5 ? 'selected' : ''); ?>>5</option>
                                <option value="<?php echo e(request()->fullUrlWithQuery(['perPage' => 10])); ?>" <?php echo e(request('perPage', 15) == 10 ? 'selected' : ''); ?>>10</option>
                                <option value="<?php echo e(request()->fullUrlWithQuery(['perPage' => 15])); ?>" <?php echo e(request('perPage', 15) == 15 ? 'selected' : ''); ?>>15</option>
                                <option value="<?php echo e(request()->fullUrlWithQuery(['perPage' => 25])); ?>" <?php echo e(request('perPage', 15) == 25 ? 'selected' : ''); ?>>25</option>
                            </select>
                        </div>
                        entries
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered card-table table-vcenter text-nowrap datatable">
                    <thead class="thead-light">
                        <tr>
                            <th class="w-1">
                                <?php if($portalEnabled): ?>
                                <input class="form-check-input" type="checkbox" id="selectAllHeader">
                                <?php endif; ?>
                            </th>
                            <th>Photo</th>
                            <th>
                                <a href="<?php echo e(request()->fullUrlWithQuery(['sort' => 'employee_code', 'direction' => request('sort') == 'employee_code' && request('direction') == 'asc' ? 'desc' : 'asc'])); ?>" class="text-decoration-none">
                                    Employee Code
                                    <?php if(request('sort') == 'employee_code'): ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-<?php echo e(request('direction') == 'asc' ? 'arrow-up' : 'arrow-down'); ?>" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <?php if(request('direction') == 'asc'): ?>
                                                <line x1="12" y1="5" x2="12" y2="19" />
                                                <line x1="18" y1="11" x2="12" y2="5" />
                                                <line x1="6" y1="11" x2="12" y2="5" />
                                            <?php else: ?>
                                                <line x1="12" y1="5" x2="12" y2="19" />
                                                <line x1="18" y1="13" x2="12" y2="19" />
                                                <line x1="6" y1="13" x2="12" y2="19" />
                                            <?php endif; ?>
                                        </svg>
                                    <?php endif; ?>
                                </a>
                            </th>
                            <th>
                                <a href="<?php echo e(request()->fullUrlWithQuery(['sort' => 'first_name', 'direction' => request('sort') == 'first_name' && request('direction') == 'asc' ? 'desc' : 'asc'])); ?>" class="text-decoration-none">
                                    Name
                                    <?php if(request('sort') == 'first_name'): ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-<?php echo e(request('direction') == 'asc' ? 'arrow-up' : 'arrow-down'); ?>" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <?php if(request('direction') == 'asc'): ?>
                                                <line x1="12" y1="5" x2="12" y2="19" />
                                                <line x1="18" y1="11" x2="12" y2="5" />
                                                <line x1="6" y1="11" x2="12" y2="5" />
                                            <?php else: ?>
                                                <line x1="12" y1="5" x2="12" y2="19" />
                                                <line x1="18" y1="13" x2="12" y2="19" />
                                                <line x1="6" y1="13" x2="12" y2="19" />
                                            <?php endif; ?>
                                        </svg>
                                    <?php endif; ?>
                                </a>
                            </th>
                            <th>Branch</th>
                            <th>Department</th>
                            <th>Position</th>
                            <th>Status</th>
                            <th>Portal Access</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <?php if($portalEnabled && !$employee->user): ?>
                                <input class="form-check-input employee-checkbox" type="checkbox" value="<?php echo e($employee->id); ?>">
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="avatar" style="background-image: url('<?php echo e($employee->passport_photo ? asset($employee->passport_photo) : 'https://via.placeholder.com/40'); ?>')"></span>
                            </td>
                            <td><?php echo e($employee->employee_code); ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div><?php echo e($employee->full_name); ?></div>
                                        <div class="text-muted text-h6"><?php echo e($employee->position->title ?? 'No Position'); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo e($employee->branch->name ?? 'N/A'); ?></td>
                            <td><?php echo e($employee->department->name ?? 'N/A'); ?></td>
                            <td><?php echo e($employee->position->title ?? 'N/A'); ?></td>
                            <td>
                                <?php if($employee->employment_status == 'active'): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php elseif($employee->employment_status == 'on_leave'): ?>
                                    <span class="badge bg-warning">On Leave</span>
                                <?php elseif($employee->employment_status == 'suspended'): ?>
                                    <span class="badge bg-danger">Suspended</span>
                                <?php elseif($employee->employment_status == 'terminated'): ?>
                                    <span class="badge bg-secondary">Terminated</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($employee->user): ?>
                                    <span class="badge bg-success">Active</span>
                                    <small class="text-muted d-block"><?php echo e($employee->user->created_at->format('d/m/Y')); ?></small>
                                <?php else: ?>
                                    <?php if($portalEnabled): ?>
                                        <button class="btn btn-sm btn-outline-success grant-access" data-uuid="<?php echo e($employee->uuid); ?>" data-name="<?php echo e($employee->full_name); ?>">
                                            Grant Access
                                        </button>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Not Available</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="<?php echo e(route('employees.show', $employee->uuid)); ?>" class="btn btn-sm btn-info" title="View">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <circle cx="12" cy="12" r="2" />
                                            <path d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7" />
                                        </svg>
                                    </a>
                                    <a href="<?php echo e(route('employees.edit', $employee->uuid)); ?>" class="btn btn-sm btn-primary" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M9 7h-3a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2v-3" />
                                            <path d="M9 15h3l8.5 -8.5a1.5 1.5 0 0 0 -3 -3l-8.5 8.5v3" />
                                        </svg>
                                    </a>
                                    <?php if($employee->user): ?>
                                    <button class="btn btn-sm btn-danger revoke-access" data-uuid="<?php echo e($employee->uuid); ?>" data-name="<?php echo e($employee->full_name); ?>" title="Revoke Access">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <line x1="18" y1="6" x2="6" y2="18" />
                                            <line x1="6" y1="6" x2="18" y2="18" />
                                        </svg>
                                    </button>
                                    <?php endif; ?>
                                    <form action="<?php echo e(route('employees.destroy', $employee->uuid)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete <?php echo e($employee->full_name); ?>?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <line x1="4" y1="7" x2="20" y2="7" />
                                                <line x1="10" y1="11" x2="10" y2="17" />
                                                <line x1="14" y1="11" x2="14" y2="17" />
                                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="12" class="text-center py-4">
                                <div class="empty">
                                    <div class="empty-header">No employees found</div>
                                    <p class="empty-title">Try adjusting your search or filter to find what you're looking for.</p>
                                    <div class="empty-action">
                                        <a href="<?php echo e(route('employees.create')); ?>" class="btn btn-primary">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <line x1="12" y1="5" x2="12" y2="19" />
                                                <line x1="5" y1="12" x2="19" y2="12" />
                                            </svg>
                                            Add your first employee
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="card-footer d-flex align-items-center">
                <p class="m-0 text-secondary">
                    Showing <span><?php echo e($employees->firstItem() ?? 0); ?></span> to <span><?php echo e($employees->lastItem() ?? 0); ?></span> of <span><?php echo e($employees->total()); ?></span> entries
                </p>
                <ul class="pagination m-0 ms-auto">
                    <?php echo e($employees->links()); ?>

                </ul>
            </div>
        </div>
    </div>
</div>


<?php if(session('import_result')): ?>
<div class="modal modal-blur fade show" id="importResultModal" tabindex="-1" role="dialog" style="display: block;">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php echo e(__('Import Results')); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="location.reload()"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-success">
                    <strong><?php echo e(__('Successfully imported:')); ?></strong> <?php echo e(session('import_result.success')); ?> employees
                </div>
                <?php if(session('import_result.failed') > 0): ?>
                    <div class="alert alert-danger">
                        <strong><?php echo e(__('Failed:')); ?></strong> <?php echo e(session('import_result.failed')); ?> employees
                        <?php if(count(session('import_result.errors')) > 0): ?>
                            <ul class="mt-2 mb-0">
                                <?php $__currentLoopData = session('import_result.errors'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal" onclick="location.reload()"><?php echo e(__('Close')); ?></button>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var modal = document.getElementById('importResultModal');
        if (modal) {
            setTimeout(function() {
                modal.style.display = 'none';
                location.reload();
            }, 5000);
        }
    });
</script>
<?php endif; ?>
<?php if (! $__env->hasRenderedOnce('d69695e5-e834-4010-9be2-373fd400d1ca')): $__env->markAsRenderedOnce('d69695e5-e834-4010-9be2-373fd400d1ca');
$__env->startPush('page-scripts'); ?>
<script>
    // Select All functionality
    const selectAllHeader = document.getElementById('selectAllHeader');
    const employeeCheckboxes = document.querySelectorAll('.employee-checkbox');
    const bulkGrantBtn = document.getElementById('bulkGrantBtn');

    function updateBulkGrantButton() {
        if (!bulkGrantBtn) return;
        const checkedCount = document.querySelectorAll('.employee-checkbox:checked').length;
        bulkGrantBtn.disabled = checkedCount === 0;
        bulkGrantBtn.innerHTML = checkedCount > 0
            ? `<?php echo e(__('Bulk Grant Access')); ?> (${checkedCount} selected)`
            : `<?php echo e(__('Bulk Grant Access')); ?>`;
    }

    if (selectAllHeader) {
        selectAllHeader.addEventListener('change', function() {
            employeeCheckboxes.forEach(cb => {
                cb.checked = this.checked;
            });
            updateBulkGrantButton();
        });
    }

    employeeCheckboxes.forEach(cb => {
        cb.addEventListener('change', function() {
            if (selectAllHeader) {
                const allChecked = Array.from(employeeCheckboxes).every(c => c.checked);
                selectAllHeader.checked = allChecked;
            }
            updateBulkGrantButton();
        });
    });

    // Single Grant Access
    document.querySelectorAll('.grant-access').forEach(btn => {
        btn.addEventListener('click', function() {
            const uuid = this.dataset.uuid;
            const name = this.dataset.name;

            if (confirm(`Grant portal access to ${name}? A welcome email will be sent.`)) {
                fetch(`/employees/${uuid}/grant-access`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Error granting access');
                    }
                })
                .catch(error => {
                    alert('Error granting access. Please try again.');
                    console.error(error);
                });
            }
        });
    });

    // Single Revoke Access
    document.querySelectorAll('.revoke-access').forEach(btn => {
        btn.addEventListener('click', function() {
            const uuid = this.dataset.uuid;
            const name = this.dataset.name;

            if (confirm(`Revoke portal access from ${name}? They will no longer be able to log in.`)) {
                fetch(`/employees/${uuid}/revoke-access`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Error revoking access');
                    }
                })
                .catch(error => {
                    alert('Error revoking access. Please try again.');
                    console.error(error);
                });
            }
        });
    });

    // Bulk Grant Access
    if (bulkGrantBtn) {
        bulkGrantBtn.addEventListener('click', function() {
            const selectedIds = Array.from(document.querySelectorAll('.employee-checkbox:checked'))
                .map(cb => cb.value);

            if (selectedIds.length === 0) return;

            if (confirm(`Grant portal access to ${selectedIds.length} selected employees?`)) {
                fetch('<?php echo e(route("employees.bulk-grant")); ?>', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ employee_ids: selectedIds })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Error granting access');
                    }
                })
                .catch(error => {
                    alert('Error granting access. Please try again.');
                    console.error(error);
                });
            }
        });
    }
</script>
<?php $__env->stopPush(); endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\employees\index.blade.php ENDPATH**/ ?>