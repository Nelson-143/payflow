<?php $__env->startSection('title', 'Device Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    <?php echo e(__('Device Details')); ?>: <?php echo e($device->device_name); ?>

                </h2>
                <div class="text-muted mt-1">
                    <?php echo e(__('View device information and agent configuration')); ?>

                </div>
            </div>
        </div>

        <?php echo $__env->make('partials._breadcrumbs', ['model' => $device], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row"> 

            
            <div class="col-lg-3">
                <?php echo $__env->make('profile.component.menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>

            
            <div class="col-lg-9">
                <?php echo $__env->make('partials.session', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> 

                <div class="row"> 

                    
                    <div class="col-lg-4">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">Device Information</h3>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <div class="text-muted">Status</div>
                                    <div>
                                        <?php if($device->is_active): ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Inactive</span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="text-muted">Device Name</div>
                                    <div class="fw-bold"><?php echo e($device->device_name); ?></div>
                                </div>

                                <div class="mb-3">
                                    <div class="text-muted">Device Type</div>
                                    <div>
                                        <?php if($device->device_type == 'zkteco'): ?>
                                            <span class="badge bg-primary">ZKTeco</span>
                                        <?php elseif($device->device_type == 'biotime'): ?>
                                            <span class="badge bg-info">BioTime</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Other</span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="text-muted">IP Address</div>
                                    <div><code><?php echo e($device->ip_address); ?>:<?php echo e($device->port); ?></code></div>
                                </div>

                                <div class="mb-3">
                                    <div class="text-muted">Serial Number</div>
                                    <div><?php echo e($device->serial_number ?? 'Not provided'); ?></div>
                                </div>

                                <div class="mb-3">
                                    <div class="text-muted">Sync Frequency</div>
                                    <div><?php echo e(ucfirst($device->sync_frequency)); ?></div>
                                </div>

                                <div class="mb-3">
                                    <div class="text-muted">Last Sync</div>
                                    <div><?php echo e($device->last_sync_at ? $device->last_sync_at->format('d/m/Y H:i:s') : 'Never'); ?></div>
                                </div>

                                <div class="mb-3">
                                    <div class="text-muted">Created At</div>
                                    <div><?php echo e($device->created_at->format('d/m/Y H:i:s')); ?></div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Database Connection</h3>
                            </div>
                            <div class="card-body">
                                <div class="mb-2">
                                    <div class="text-muted">Type</div>
                                    <div><span class="badge bg-info"><?php echo e(strtoupper($device->db_type)); ?></span></div>
                                </div>
                                <div class="mb-2">
                                    <div class="text-muted">Host</div>
                                    <div><code><?php echo e($device->db_host); ?>:<?php echo e($device->db_port); ?></code></div>
                                </div>
                                <div class="mb-2">
                                    <div class="text-muted">Database</div>
                                    <div><code><?php echo e($device->db_name); ?></code></div>
                                </div>
                                <div class="mb-2">
                                    <div class="text-muted">User</div>
                                    <div><code><?php echo e($device->db_user); ?></code></div>
                                </div>
                                <?php if($device->db_table_prefix): ?>
                                <div class="mb-2">
                                    <div class="text-muted">Table Prefix</div>
                                    <div><code><?php echo e($device->db_table_prefix); ?></code></div>
                                </div>
                                <?php endif; ?>

                                <button class="btn btn-outline-primary w-100 mt-3" onclick="testConnection()">
                                    <i class="ti ti-plug"></i> Test Database Connection
                                </button>
                            </div>
                        </div>
                    </div>

                    
                    <div class="col-lg-8">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">Agent Configuration</h3>
                                <div class="card-actions">
                                    <a href="<?php echo e(route('biometric-devices.download-config', $device->uuid)); ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="ti ti-download"></i> Download safe config
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <strong>📋 Copy these values to your attendance agent configuration:</strong>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">API URL</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control font-monospace" id="apiUrl" value="<?php echo e(url('/api/biometric')); ?>" readonly>
                                        <button class="btn btn-outline-secondary" onclick="copyToClipboard('apiUrl')">Copy</button>
                                    </div>
                                    <small class="form-hint">The endpoint where the agent will send attendance data</small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">API Key</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control font-monospace" id="apiKey" value="<?php echo e($device->api_key); ?>" readonly>
                                        <button class="btn btn-outline-secondary" onclick="copyToClipboard('apiKey')">Copy</button>
                                        <button class="btn btn-outline-warning" onclick="regenerateApiKey()">Regenerate</button>
                                    </div>
                                    <small class="form-hint">Keep this key secure! It authenticates your device with our API</small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Database Connection String (for agent .env)</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control font-monospace" id="dbConnection"
                                               value="<?php echo e($device->db_type); ?>://<?php echo e($device->db_user); ?>{{ $device->db_host }}:<?php echo e($device->db_port); ?>/<?php echo e($device->db_name); ?>" readonly>
                                        <button class="btn btn-outline-secondary" onclick="copyToClipboard('dbConnection')">Copy</button>
                                    </div>
                                </div>

                                <div class="alert alert-warning mt-3">
                                    <strong>Agent Installation Instructions:</strong>
                                    <ol class="mt-2 mb-0">
                                        <li>Download the agent from the link below</li>
                                        <li>Install Node.js 18+ on the computer connected to the biometric device</li>
                                        <li>Extract the agent files and run <code>npm install</code></li>
                                        <li>Copy the .env file (download above) to the agent folder</li>
                                        <li>Start the agent with <code>npm start</code></li>
                                        <li>Access the agent dashboard at <code>http://localhost:3000</code> to monitor sync</li>
                                    </ol>
                                </div>

                                <div class="mt-3">
                                    <a href="<?php echo e(route('biometric.agent.download')); ?>" class="btn btn-primary">
                                        <i class="ti ti-download"></i> Download Agent (Windows)
                                    </a>
                                    <a href="<?php echo e(route('biometric.agent.docker')); ?>" class="btn btn-outline-info ms-2">
                                        <i class="ti ti-brand-docker"></i> Docker Instructions
                                    </a>
                                </div>
                            </div>
                        </div>

                        
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">Employee Biometric Mapping</h3>
                                <div class="card-actions">
                                    <input type="text" id="searchEmployee" class="form-control form-control-sm" placeholder="Search employee..." style="width: 200px;">
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-vcenter table-sm">
                                        <thead>
                                            <tr>
                                                <th>Employee Code</th>
                                                <th>Name</th>
                                                <th>Biometric ID</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="employeeList">
                                            <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td><?php echo e($employee->employee_code); ?></td>
                                                <td><?php echo e($employee->first_name); ?> <?php echo e($employee->last_name); ?></td>
                                                <td>
                                                    <input type="text" class="form-control form-control-sm"
                                                           id="bio_<?php echo e($employee->id); ?>"
                                                           value="<?php echo e($employee->biometric_id); ?>"
                                                           placeholder="Enter biometric ID" style="width: 150px;">
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-primary" onclick="saveMapping(<?php echo e($employee->id); ?>)">
                                                        <i class="ti ti-device-floppy"></i> Save
                                                    </button>
                                                </td>
                                            </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>

                                <?php if(isset($unassignedBiometricIds) && $unassignedBiometricIds->count() > 0): ?>
                                <div class="alert alert-info mt-3">
                                    <strong>Recently seen biometric IDs (from device):</strong>
                                    <div class="mt-2">
                                        <?php $__currentLoopData = $unassignedBiometricIds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bioId): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="badge bg-secondary me-1"><?php echo e($bioId); ?></span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                    <small class="text-muted">These IDs were detected but not mapped to any employee. Assign them above.</small>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Recent Sync Logs</h3>
                                <div class="card-actions">
                                    <button class="btn btn-sm btn-outline-secondary" onclick="loadSyncLogs()">
                                        <i class="ti ti-refresh"></i> Refresh
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-vcenter table-sm">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Total</th>
                                                <th>New</th>
                                                <th>Duplicates</th>
                                                <th>Failed</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody id="syncLogsList">
                                            <?php $__currentLoopData = $syncLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                             <tr>
                                                <td><?php echo e($log->created_at->format('d/m/Y H:i')); ?></td>
                                                <td><?php echo e($log->total_records); ?></td>
                                                <td><?php echo e($log->new_records); ?></td>
                                                <td><?php echo e($log->duplicate_records); ?></td>
                                                <td><?php echo e($log->failed_records); ?></td>
                                                <td>
                                                    <?php if($log->status == 'completed'): ?>
                                                        <span class="badge bg-success">Success</span>
                                                    <?php elseif($log->status == 'completed_with_errors'): ?>
                                                        <span class="badge bg-warning">Partial</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">Failed</span>
                                                    <?php endif; ?>
                                                </td>
                                             </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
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
    function copyToClipboard(elementId) {
        const element = document.getElementById(elementId);
        element.select();
        navigator.clipboard.writeText(element.value).then(() => {
            // Optional: Show Tabler toast if available
            if (typeof Tabler !== 'undefined' && Tabler.toast) {
                Tabler.toast({
                    type: 'success',
                    title: 'Copied!',
                    message: 'Value copied to clipboard'
                });
            } else {
                alert('Copied to clipboard');
            }
        }).catch(() => {
            alert('Failed to copy');
        });
    }

    function regenerateApiKey() {
        if (confirm('Are you sure you want to regenerate the API key? The current key will become invalid immediately.')) {
            fetch('<?php echo e(route("biometric-devices.regenerate-api-key", $device->uuid)); ?>', {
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
                    document.getElementById('apiKey').value = data.api_key;
                    if (typeof Tabler !== 'undefined' && Tabler.toast) {
                        Tabler.toast({ type: 'success', title: 'Success', message: 'API Key regenerated' });
                    } else {
                        alert('API Key regenerated successfully');
                    }
                } else {
                    alert(data.message || 'Error regenerating API key');
                }
            })
            .catch(error => {
                console.error('Regenerate error:', error);
                alert('Error regenerating API key');
            });
        }
    }

    function testConnection() {
        const btn = event.target;
        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Testing...';

        fetch('<?php echo e(route("biometric-devices.test-connection", $device->uuid)); ?>', {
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
                if (typeof Tabler !== 'undefined' && Tabler.toast) {
                    Tabler.toast({ type: 'success', title: 'Connected!', message: 'Database is reachable' });
                } else {
                    alert('Connection successful! Database is reachable.');
                }
            } else {
                alert('Connection failed: ' + (data.message || 'Database not reachable'));
            }
        })
        .catch(error => {
            console.error('Connection test error:', error);
            alert('Connection test failed');
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        });
    }

    function saveMapping(employeeId) {
        const biometricId = document.getElementById(`bio_${employeeId}`).value;
        const btn = event.target;
        const originalHtml = btn.innerHTML;

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

        fetch('<?php echo e(url('biometric-devices/'.$device->uuid.'/employee-map')); ?>', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ employee_id: employeeId, biometric_id: biometricId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (typeof Tabler !== 'undefined' && Tabler.toast) {
                    Tabler.toast({ type: 'success', title: 'Saved', message: 'Mapping updated' });
                } else {
                    alert('Mapping saved successfully');
                }
            } else {
                alert(data.error || 'Error saving mapping');
            }
        })
        .catch(error => {
            console.error('Save mapping error:', error);
            alert('Error saving mapping');
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        });
    }

    function loadSyncLogs() {
        const btn = event.target;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

        fetch('<?php echo e(url('biometric-devices/'.$device->uuid.'/sync-logs')); ?>')
            .then(response => response.json())
            .then(data => {
                // Update sync logs table with new data
                // You can implement DOM update logic here
                if (typeof Tabler !== 'undefined' && Tabler.toast) {
                    Tabler.toast({ type: 'success', title: 'Refreshed', message: 'Sync logs updated' });
                }
            })
            .catch(error => {
                console.error('Load logs error:', error);
                alert('Error loading sync logs');
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = '<i class="ti ti-refresh"></i> Refresh';
            });
    }

    // Search employees
    document.getElementById('searchEmployee')?.addEventListener('keyup', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('#employeeList tr');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\biometric-devices\show.blade.php ENDPATH**/ ?>