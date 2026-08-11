<?php $__env->startSection('title', 'Import Employees'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    <?php echo e(__('Import Employees')); ?>

                </h2>
                <div class="text-muted mt-1">
                    <?php echo e(__('Upload a CSV or Excel file to bulk import employees')); ?>

                </div>
            </div>
        </div>

        <?php echo $__env->make('partials._breadcrumbs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-lg-8">
                
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                <polyline points="7 11 12 16 17 11" />
                                <line x1="12" y1="4" x2="12" y2="16" />
                            </svg>
                            <?php echo e(__('Upload File')); ?>

                        </h3>
                    </div>
                    <div class="card-body">
                        <form action="<?php echo e(route('employees.import.preview')); ?>" method="POST" enctype="multipart/form-data" id="importForm">
                            <?php echo csrf_field(); ?>
                            <div class="mb-3">
                                <label class="form-label required"><?php echo e(__('Choose File')); ?></label>
                                <input type="file" class="form-control <?php $__errorArgs = ['file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       name="file" accept=".csv,.xlsx,.xls" required>
                                <small class="form-hint">
                                    Supported formats: CSV, Excel (.xlsx, .xls). Maximum size: 5MB
                                </small>
                                <?php $__errorArgs = ['file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="skip_first_row" name="skip_first_row" value="1" checked>
                                    <label class="form-check-label" for="skip_first_row">
                                        <?php echo e(__('Skip first row (headers)')); ?>

                                    </label>
                                </div>
                            </div>

                            <div class="alert alert-info">
                                <div class="d-flex">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <circle cx="12" cy="12" r="9" />
                                            <line x1="12" y1="8" x2="12" y2="12" />
                                            <line x1="12" y1="16" x2="12.01" y2="16" />
                                        </svg>
                                    </div>
                                    <div class="ms-2">
                                        <strong><?php echo e(__('File Requirements:')); ?></strong><br>
                                        <ul class="mb-0 mt-1">
                                            <li>Required fields: <strong>first_name, last_name, branch_code, hire_date</strong></li>
                                            <li>Branch code must match existing branch codes in your system (see list below)</li>
                                            <li>Department code and position code are optional and must match existing codes</li>
                                            <li>Date format: YYYY-MM-DD (e.g., 2024-01-15)</li>
                                            <li>You can also use branch/department/position NAMES instead of codes</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="form-footer">
                                <button type="submit" class="btn btn-primary" id="uploadBtn">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                        <polyline points="7 11 12 16 17 11" />
                                        <line x1="12" y1="4" x2="12" y2="16" />
                                    </svg>
                                    <?php echo e(__('Upload & Preview')); ?>

                                </button>
                                <a href="<?php echo e(route('employees.import.sample')); ?>" class="btn btn-outline-info ms-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                        <polyline points="7 11 12 16 17 11" />
                                        <line x1="12" y1="4" x2="12" y2="16" />
                                    </svg>
                                    <?php echo e(__('Download Sample Template')); ?>

                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <circle cx="12" cy="12" r="9" />
                                <line x1="12" y1="8" x2="12" y2="12" />
                                <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>
                            <?php echo e(__('Import Guide')); ?>

                        </h3>
                    </div>
                    <div class="card-body">
                        <h4><?php echo e(__('Step 1: Prepare Your Data')); ?></h4>
                        <p>Download the sample template and fill in your employee data. Make sure to:</p>
                        <ul>
                            <li>Use the exact column names as in the template</li>
                            <li>Use branch codes or names from the list below</li>
                            <li>Use correct date format (YYYY-MM-DD)</li>
                            <li>You can use either codes OR names for branches, departments, and positions</li>
                        </ul>

                        <h4 class="mt-3"><?php echo e(__('Step 2: Map Your Columns')); ?></h4>
                        <p>After uploading, you'll be able to map your CSV columns to our system fields.</p>

                        <h4 class="mt-3"><?php echo e(__('Step 3: Review & Confirm')); ?></h4>
                        <p>Review the preview data and confirm the import. We'll show you any validation errors before processing.</p>

                        <div class="alert alert-warning mt-3">
                            <strong><?php echo e(__('Note:')); ?></strong> Employees will be created with "Active" status by default. You can grant portal access later from the employee list.
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <?php echo e(__('Reference Codes')); ?>

                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <input type="text" class="form-control" id="searchRef" placeholder="Search branches, departments, positions...">
                        </div>
                    </div>
                </div>

                
               
<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">
            <span class="badge bg-primary me-2"><?php echo e($branches->count()); ?></span>
            <?php echo e(__('Branches (Use UUID)')); ?>

        </h3>
        <button class="btn btn-sm btn-outline-primary" onclick="copyToClipboard('branches')">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <rect x="8" y="8" width="12" height="12" rx="2" />
                <path d="M16 8v-2a2 2 0 0 0 -2 -2h-8a2 2 0 0 0 -2 2v8a2 2 0 0 0 2 2h2" />
            </svg>
            Copy UUIDs
        </button>
    </div>
    <div class="card-body p-0">
        <div class="list-group list-group-flush" id="branchesList">
            <?php $__empty_1 = true; $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="list-group-item ref-item" data-name="<?php echo e(strtolower($branch->name)); ?> <?php echo e(strtolower($branch->uuid)); ?>">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="badge bg-primary" style="font-family: monospace; font-size: 10px;"><?php echo e(substr($branch->uuid, 0, 8)); ?>...</span>
                        </div>
                        <div class="col">
                            <strong><?php echo e($branch->name); ?></strong>
                            <div class="text-muted small" style="font-family: monospace; font-size: 10px;">UUID: <?php echo e($branch->uuid); ?></div>
                        </div>
                        <div class="col-auto">
                            <button class="btn btn-sm btn-outline-secondary" onclick="copyCode('<?php echo e($branch->uuid); ?>')" title="Copy UUID">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <rect x="8" y="8" width="12" height="12" rx="2" />
                                    <path d="M16 8v-2a2 2 0 0 0 -2 -2h-8a2 2 0 0 0 -2 2v8a2 2 0 0 0 2 2h2" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="list-group-item text-muted">No branches found. Please create branches first.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

                
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <span class="badge bg-info me-2"><?php echo e($departments->count()); ?></span>
                            <?php echo e(__('Departments')); ?>

                        </h3>
                        <button class="btn btn-sm btn-outline-info" onclick="copyToClipboard('departments')">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <rect x="8" y="8" width="12" height="12" rx="2" />
                                <path d="M16 8v-2a2 2 0 0 0 -2 -2h-8a2 2 0 0 0 -2 2v8a2 2 0 0 0 2 2h2" />
                            </svg>
                            Copy Codes
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush" id="departmentsList">
                            <?php $__empty_1 = true; $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="list-group-item ref-item" data-name="<?php echo e(strtolower($department->name)); ?> <?php echo e(strtolower($department->code ?? '')); ?>">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <span class="badge bg-info"><?php echo e($department->code ?? 'N/A'); ?></span>
                                        </div>
                                        <div class="col">
                                            <strong><?php echo e($department->name); ?></strong>
                                            <?php if($department->code): ?>
                                                <div class="text-muted small">Code: <?php echo e($department->code); ?></div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-auto">
                                            <button class="btn btn-sm btn-outline-secondary" onclick="copyCode('<?php echo e($department->code ?? $department->name); ?>')" title="Copy code">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <rect x="8" y="8" width="12" height="12" rx="2" />
                                                    <path d="M16 8v-2a2 2 0 0 0 -2 -2h-8a2 2 0 0 0 -2 2v8a2 2 0 0 0 2 2h2" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="list-group-item text-muted">No departments found.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <span class="badge bg-success me-2"><?php echo e($positions->count()); ?></span>
                            <?php echo e(__('Positions')); ?>

                        </h3>
                        <button class="btn btn-sm btn-outline-success" onclick="copyToClipboard('positions')">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <rect x="8" y="8" width="12" height="12" rx="2" />
                                <path d="M16 8v-2a2 2 0 0 0 -2 -2h-8a2 2 0 0 0 -2 2v8a2 2 0 0 0 2 2h2" />
                            </svg>
                            Copy Codes
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush" id="positionsList">
                            <?php $__empty_1 = true; $__currentLoopData = $positions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $position): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="list-group-item ref-item" data-name="<?php echo e(strtolower($position->title)); ?> <?php echo e(strtolower($position->code ?? '')); ?>">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <span class="badge bg-success"><?php echo e($position->code ?? 'N/A'); ?></span>
                                        </div>
                                        <div class="col">
                                            <strong><?php echo e($position->title); ?></strong>
                                            <?php if($position->code): ?>
                                                <div class="text-muted small">Code: <?php echo e($position->code); ?></div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-auto">
                                            <button class="btn btn-sm btn-outline-secondary" onclick="copyCode('<?php echo e($position->code ?? $position->title); ?>')" title="Copy code">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <rect x="8" y="8" width="12" height="12" rx="2" />
                                                    <path d="M16 8v-2a2 2 0 0 0 -2 -2h-8a2 2 0 0 0 -2 2v8a2 2 0 0 0 2 2h2" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="list-group-item text-muted">No positions found.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('page-scripts'); ?>
<script>
    // Form submission loading state
    document.getElementById('importForm').addEventListener('submit', function() {
        const btn = document.getElementById('uploadBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Processing...';
    });

    // Search/filter functionality
    document.getElementById('searchRef').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const items = document.querySelectorAll('.ref-item');

        items.forEach(item => {
            const name = item.getAttribute('data-name') || '';
            if (name.includes(searchTerm) || searchTerm === '') {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    });

    // Copy single code to clipboard
    function copyCode(code) {
        navigator.clipboard.writeText(code).then(() => {
            // Show temporary tooltip/notification
            const btn = event.target.closest('button');
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" /></svg>';
            setTimeout(() => {
                btn.innerHTML = originalHtml;
            }, 1500);

            // Show notification
            showToast('Copied: ' + code);
        }).catch(err => {
            console.error('Failed to copy: ', err);
        });
    }

   // Update the copyToClipboard function for branches
function copyToClipboard(section) {
    let codes = [];

    if (section === 'branches') {
        const items = document.querySelectorAll('#branchesList .ref-item');
        items.forEach(item => {
            const uuidText = item.querySelector('.text-muted.small');
            if (uuidText) {
                const uuid = uuidText.textContent.replace('UUID: ', '');
                codes.push(uuid);
            }
        });
    } else if (section === 'departments') {
        const items = document.querySelectorAll('#departmentsList .ref-item');
        items.forEach(item => {
            const codeSpan = item.querySelector('.badge');
            if (codeSpan && codeSpan.textContent !== 'N/A') {
                codes.push(codeSpan.textContent);
            }
        });
    } else if (section === 'positions') {
        const items = document.querySelectorAll('#positionsList .ref-item');
        items.forEach(item => {
            const codeSpan = item.querySelector('.badge');
            if (codeSpan && codeSpan.textContent !== 'N/A') {
                codes.push(codeSpan.textContent);
            }
        });
    }

    if (codes.length > 0) {
        navigator.clipboard.writeText(codes.join('\n')).then(() => {
            showToast(`Copied ${codes.length} ${section} ${section === 'branches' ? 'UUIDs' : 'codes'}`);
        });
    } else {
        showToast('No items found to copy', 'warning');
    }
}
    // Simple toast notification
    function showToast(message, type = 'success') {
        // Check if toast container exists
        let toastContainer = document.querySelector('.toast-container');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.className = 'toast-container position-fixed bottom-0 end-0 p-3';
            toastContainer.style.zIndex = '9999';
            document.body.appendChild(toastContainer);
        }

        const toastId = 'toast-' + Date.now();
        const bgClass = type === 'success' ? 'bg-success' : 'bg-warning';

        const toastHtml = `
            <div id="${toastId}" class="toast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="2000">
                <div class="toast-header ${bgClass} text-white">
                    <strong class="me-auto">${type === 'success' ? '✓ Success' : ' Notice'}</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    ${message}
                </div>
            </div>
        `;

        toastContainer.insertAdjacentHTML('beforeend', toastHtml);
        const toastElement = document.getElementById(toastId);
        const toast = new bootstrap.Toast(toastElement);
        toast.show();

        // Remove toast after it's hidden
        toastElement.addEventListener('hidden.bs.toast', () => {
            toastElement.remove();
        });
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\employees\import.blade.php ENDPATH**/ ?>