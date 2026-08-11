<?php $__env->startSection('title', 'Employee Salary Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    <?php echo e(__('Employee Salary Management')); ?>

                </h2>
                <div class="text-muted mt-1">
                    <?php echo e(__('View and edit employee salaries in bulk')); ?>

                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="<?php echo e(route('employee-salary.bulk-upload')); ?>" class="btn btn-outline-info">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                            <polyline points="7 11 12 16 17 11" />
                            <line x1="12" y1="4" x2="12" y2="16" />
                        </svg>
                        <?php echo e(__('Import')); ?>

                    </a>
                    <a href="<?php echo e(route('employee-salary.export')); ?>" class="btn btn-outline-success">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                            <polyline points="7 11 12 16 17 11" />
                            <line x1="12" y1="4" x2="12" y2="16" />
                        </svg>
                        <?php echo e(__('Export')); ?>

                    </a>
                    <button type="button" class="btn btn-primary" id="editModeBtn">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M4 4v16h16" />
                            <path d="M20 4l-8 8l-4 -4l-8 8" />
                        </svg>
                        <?php echo e(__('Edit Mode')); ?>

                    </button>
                    <button type="button" class="btn btn-success" id="saveBtn" style="display: none;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M5 12l5 5l10 -10" />
                        </svg>
                        <?php echo e(__('Save All Changes')); ?>

                    </button>
                    <button type="button" class="btn btn-outline-danger" id="cancelBtn" style="display: none;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                        <?php echo e(__('Cancel')); ?>

                    </button>
                </div>
            </div>
        </div>

        <?php echo $__env->make('partials._breadcrumbs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        
        <div class="row row-deck row-cards mb-4">
            <div class="col-sm-6 col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Total Employees</div>
                        </div>
                        <div class="h1 mb-2"><?php echo e($stats['total_employees']); ?></div>
                        <div class="d-flex mb-2">
                            <div>Active employees with salary data</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Total Gross Payroll</div>
                        </div>
                        <div class="h1 mb-2"><?php echo e(number_format($stats['total_gross'], 2)); ?></div>
                        <div class="d-flex mb-2">
                            <div>Monthly gross salary total</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Average Gross Salary</div>
                        </div>
                        <div class="h1 mb-2"><?php echo e(number_format($stats['avg_gross'], 2)); ?></div>
                        <div class="d-flex mb-2">
                            <div>Per employee average</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Employee Salaries</h3>
                <div class="card-actions">
                    <div class="row g-2">
                        <div class="col-auto">
                            <label class="form-label mb-0">Effective Date:</label>
                        </div>
                        <div class="col-auto">
                            <input type="date" id="effective_date" class="form-control form-control-sm" value="<?php echo e($effectiveDate); ?>" style="width: 150px;">
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <div id="salaryTableContainer">
                        <?php echo $__env->make('employee-salary-management.partials.table', compact('components', 'salaryData', 'stats', 'effectiveDate'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </div>
                </div>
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
                <?php if(session('import_result.success') > 0): ?>
                    <div class="alert alert-success">
                        <strong><?php echo e(__('Successfully imported:')); ?></strong> <?php echo e(session('import_result.success')); ?> employees
                    </div>
                <?php endif; ?>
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
<?php $__env->stopSection(); ?>

<?php $__env->startPush('page-scripts'); ?>
<script>
    let isEditMode = false;
    let originalData = [];

    // Store original data
    function storeOriginalData() {
        originalData = [];
        document.querySelectorAll('#salaryTableBody tr').forEach(row => {
            const employeeId = row.dataset.employeeId;
            const inputs = row.querySelectorAll('.amount-input');
            const employeeData = {
                employee_id: employeeId,
                components: {}
            };
            inputs.forEach(input => {
                const componentId = input.dataset.componentId;
                employeeData.components[componentId] = parseFloat(input.value) || 0;
            });
            originalData.push(employeeData);
        });
    }

    // Toggle edit mode
    function toggleEditMode(enable) {
        isEditMode = enable;

        const editBtn = document.getElementById('editModeBtn');
        const saveBtn = document.getElementById('saveBtn');
        const cancelBtn = document.getElementById('cancelBtn');
        const effectiveDate = document.getElementById('effective_date');

        if (enable) {
            editBtn.style.display = 'none';
            saveBtn.style.display = 'inline-block';
            cancelBtn.style.display = 'inline-block';
            effectiveDate.disabled = false;

            document.querySelectorAll('#salaryTableBody tr').forEach(row => {
                const displays = row.querySelectorAll('.amount-display');
                const inputs = row.querySelectorAll('.amount-input');
                displays.forEach(display => display.style.display = 'none');
                inputs.forEach(input => input.style.display = 'block');
            });

            storeOriginalData();
        } else {
            editBtn.style.display = 'inline-block';
            saveBtn.style.display = 'none';
            cancelBtn.style.display = 'none';
            effectiveDate.disabled = true;

            document.querySelectorAll('#salaryTableBody tr').forEach(row => {
                const displays = row.querySelectorAll('.amount-display');
                const inputs = row.querySelectorAll('.amount-input');
                displays.forEach(display => display.style.display = 'block');
                inputs.forEach(input => input.style.display = 'none');
            });
        }
    }

    // Calculate gross salary for a row
    function calculateRowGross(row) {
        let gross = 0;
        const inputs = row.querySelectorAll('.amount-input');
        inputs.forEach(input => {
            const isPartOfGross = input.dataset.isPartOfGross === 'true';
            const amount = parseFloat(input.value) || 0;
            if (isPartOfGross) {
                gross += amount;
            }
        });
        return gross;
    }

    // Update gross salary display for a row
    function updateRowGross(row) {
        const gross = calculateRowGross(row);
        const grossCell = row.querySelector('.gross-salary');
        if (grossCell) {
            grossCell.textContent = formatMoney(gross);
        }
    }

    // Update all gross salaries
    function updateAllGrossSalaries() {
        document.querySelectorAll('#salaryTableBody tr').forEach(row => {
            updateRowGross(row);
        });

        // Update totals
        let totalGross = 0;
        let employeeCount = 0;
        document.querySelectorAll('#salaryTableBody tr').forEach(row => {
            const grossCell = row.querySelector('.gross-salary');
            if (grossCell) {
                const gross = parseFloat(grossCell.textContent.replace(/,/g, '')) || 0;
                totalGross += gross;
                employeeCount++;
            }
        });

        const avgGross = employeeCount > 0 ? totalGross / employeeCount : 0;

        document.getElementById('totalGrossDisplay').textContent = formatMoney(totalGross);
        document.getElementById('avgGrossDisplay').textContent = formatMoney(avgGross);
    }

    // Format money
    function formatMoney(value) {
        return new Intl.NumberFormat('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(value);
    }

    // Save all changes
// Save all changes - Updated with better error handling
function saveAllChanges() {
    const effectiveDate = document.getElementById('effective_date').value;
    const employees = [];

    document.querySelectorAll('#salaryTableBody tr').forEach(row => {
        const employeeId = row.dataset.employeeId;
        if (!employeeId) return;

        const inputs = row.querySelectorAll('.amount-input');
        const components = {};

        inputs.forEach(input => {
            const componentId = input.dataset.componentId;
            const value = parseFloat(input.value) || 0;
            if (componentId) {
                components[componentId] = Math.max(0, value);
            }
        });

        employees.push({
            employee_id: parseInt(employeeId),
            components: components
        });
    });

    console.log('Saving data:', { effective_date: effectiveDate, employees: employees });

    if (employees.length === 0) {
        showToast('error', 'No valid employee data to save');
        return;
    }

    const saveBtn = document.getElementById('saveBtn');
    saveBtn.disabled = true;
    saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Saving...';

    fetch('<?php echo e(route("employee-salary.bulk-update")); ?>', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            effective_date: effectiveDate,
            employees: employees
        })
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        if (data.success) {
            // Update displayed amounts
            document.querySelectorAll('#salaryTableBody tr').forEach(row => {
                const displays = row.querySelectorAll('.amount-display');
                const inputs = row.querySelectorAll('.amount-input');
                inputs.forEach((input, idx) => {
                    if (displays[idx]) {
                        displays[idx].textContent = formatMoney(parseFloat(input.value) || 0);
                    }
                });
            });

            updateAllGrossSalaries();
            toggleEditMode(false);
            showToast('success', data.message);
        } else {
            showToast('error', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('error', 'Error saving changes: ' + error.message);
    })
    .finally(() => {
        saveBtn.disabled = false;
        saveBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" /></svg> Save All Changes';
    });
}
    // Cancel changes
    function cancelChanges() {
        originalData.forEach(original => {
            const row = document.querySelector(`#salaryTableBody tr[data-employee-id="${original.employee_id}"]`);
            if (row) {
                const inputs = row.querySelectorAll('.amount-input');
                inputs.forEach(input => {
                    const componentId = input.dataset.componentId;
                    if (original.components[componentId] !== undefined) {
                        input.value = original.components[componentId];
                    }
                });
                updateRowGross(row);
            }
        });

        toggleEditMode(false);
    }

    // Show toast notification
    function showToast(type, message) {
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0`;
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'assertive');
        toast.setAttribute('aria-atomic', 'true');
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        `;

        const container = document.querySelector('.toast-container');
        if (container) {
            container.appendChild(toast);
            const bsToast = new bootstrap.Toast(toast, { delay: 3000 });
            bsToast.show();
            toast.addEventListener('hidden.bs.toast', () => toast.remove());
        } else {
            alert(message);
        }
    }

    // Reload table when effective date changes
    document.getElementById('effective_date').addEventListener('change', function() {
        const effectiveDate = this.value;
        window.location.href = `<?php echo e(route('employee-salary.index')); ?>?effective_date=${effectiveDate}`;
    });

    // Event listeners
    document.getElementById('editModeBtn').addEventListener('click', () => toggleEditMode(true));
    document.getElementById('saveBtn').addEventListener('click', saveAllChanges);
    document.getElementById('cancelBtn').addEventListener('click', cancelChanges);

    // Add input event listeners for real-time gross calculation
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('amount-input') && isEditMode) {
            const row = e.target.closest('tr');
            if (row) {
                updateRowGross(row);
                updateAllGrossSalaries();
            }
        }
    });

    // Initialize
    toggleEditMode(false);
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\employee-salary-management\index.blade.php ENDPATH**/ ?>