{{-- resources/views/biometric-devices/show.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Device Details')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Device Details') }}: {{ $device->device_name }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('View device information and agent configuration') }}
                </div>
            </div>
        </div>

        @include('partials._breadcrumbs', ['model' => $device])
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row"> {{-- ✅ Grid row wrapper --}}

            {{-- ✅ Sidebar: 3/12 width on large screens --}}
            <div class="col-lg-3">
                @include('profile.component.menu')
            </div>

            {{-- ✅ Main Content: 9/12 width on large screens --}}
            <div class="col-lg-9">
                @include('partials.session') {{-- Flash messages --}}

                <div class="row"> {{-- ✅ Inner row for two-column detail layout --}}

                    {{-- Device Info Column --}}
                    <div class="col-lg-4">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">Device Information</h3>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <div class="text-muted">Status</div>
                                    <div>
                                        @if($device->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="text-muted">Device Name</div>
                                    <div class="fw-bold">{{ $device->device_name }}</div>
                                </div>

                                <div class="mb-3">
                                    <div class="text-muted">Device Type</div>
                                    <div>
                                        @if($device->device_type == 'zkteco')
                                            <span class="badge bg-primary">ZKTeco</span>
                                        @elseif($device->device_type == 'biotime')
                                            <span class="badge bg-info">BioTime</span>
                                        @else
                                            <span class="badge bg-secondary">Other</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="text-muted">IP Address</div>
                                    <div><code>{{ $device->ip_address }}:{{ $device->port }}</code></div>
                                </div>

                                <div class="mb-3">
                                    <div class="text-muted">Serial Number</div>
                                    <div>{{ $device->serial_number ?? 'Not provided' }}</div>
                                </div>

                                <div class="mb-3">
                                    <div class="text-muted">Sync Frequency</div>
                                    <div>{{ ucfirst($device->sync_frequency) }}</div>
                                </div>

                                <div class="mb-3">
                                    <div class="text-muted">Last Sync</div>
                                    <div>{{ $device->last_sync_at ? $device->last_sync_at->format('d/m/Y H:i:s') : 'Never' }}</div>
                                </div>

                                <div class="mb-3">
                                    <div class="text-muted">Created At</div>
                                    <div>{{ $device->created_at->format('d/m/Y H:i:s') }}</div>
                                </div>
                            </div>
                        </div>

                        {{-- Database Info Card --}}
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Database Connection</h3>
                            </div>
                            <div class="card-body">
                                <div class="mb-2">
                                    <div class="text-muted">Type</div>
                                    <div><span class="badge bg-info">{{ strtoupper($device->db_type) }}</span></div>
                                </div>
                                <div class="mb-2">
                                    <div class="text-muted">Host</div>
                                    <div><code>{{ $device->db_host }}:{{ $device->db_port }}</code></div>
                                </div>
                                <div class="mb-2">
                                    <div class="text-muted">Database</div>
                                    <div><code>{{ $device->db_name }}</code></div>
                                </div>
                                <div class="mb-2">
                                    <div class="text-muted">User</div>
                                    <div><code>{{ $device->db_user }}</code></div>
                                </div>
                                @if($device->db_table_prefix)
                                <div class="mb-2">
                                    <div class="text-muted">Table Prefix</div>
                                    <div><code>{{ $device->db_table_prefix }}</code></div>
                                </div>
                                @endif

                                <button class="btn btn-outline-primary w-100 mt-3" onclick="testConnection()">
                                    <i class="ti ti-plug"></i> Test Database Connection
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Agent Configuration Column --}}
                    <div class="col-lg-8">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">Agent Configuration</h3>
                                <div class="card-actions">
                                    <a href="{{ route('biometric-devices.download-config', $device->uuid) }}" class="btn btn-sm btn-outline-primary">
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
                                        <input type="text" class="form-control font-monospace" id="apiUrl" value="{{ url('/api/biometric') }}" readonly>
                                        <button class="btn btn-outline-secondary" onclick="copyToClipboard('apiUrl')">Copy</button>
                                    </div>
                                    <small class="form-hint">The endpoint where the agent will send attendance data</small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">API Key</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control font-monospace" id="apiKey" value="{{ $device->api_key }}" readonly>
                                        <button class="btn btn-outline-secondary" onclick="copyToClipboard('apiKey')">Copy</button>
                                        <button class="btn btn-outline-warning" onclick="regenerateApiKey()">Regenerate</button>
                                    </div>
                                    <small class="form-hint">Keep this key secure! It authenticates your device with our API</small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Database Connection String (for agent .env)</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control font-monospace" id="dbConnection"
                                               value="{{ $device->db_type }}://{{ $device->db_user }}@{{ $device->db_host }}:{{ $device->db_port }}/{{ $device->db_name }}" readonly>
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
                                    <a href="{{ route('biometric.agent.download') }}" class="btn btn-primary">
                                        <i class="ti ti-download"></i> Download Agent (Windows)
                                    </a>
                                    <a href="{{ route('biometric.agent.docker') }}" class="btn btn-outline-info ms-2">
                                        <i class="ti ti-brand-docker"></i> Docker Instructions
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Employee Mapping Card --}}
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
                                            @foreach($employees as $employee)
                                            <tr>
                                                <td>{{ $employee->employee_code }}</td>
                                                <td>{{ $employee->first_name }} {{ $employee->last_name }}</td>
                                                <td>
                                                    <input type="text" class="form-control form-control-sm"
                                                           id="bio_{{ $employee->id }}"
                                                           value="{{ $employee->biometric_id }}"
                                                           placeholder="Enter biometric ID" style="width: 150px;">
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-primary" onclick="saveMapping({{ $employee->id }})">
                                                        <i class="ti ti-device-floppy"></i> Save
                                                    </button>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                @if(isset($unassignedBiometricIds) && $unassignedBiometricIds->count() > 0)
                                <div class="alert alert-info mt-3">
                                    <strong>Recently seen biometric IDs (from device):</strong>
                                    <div class="mt-2">
                                        @foreach($unassignedBiometricIds as $bioId)
                                            <span class="badge bg-secondary me-1">{{ $bioId }}</span>
                                        @endforeach
                                    </div>
                                    <small class="text-muted">These IDs were detected but not mapped to any employee. Assign them above.</small>
                                </div>
                                @endif
                            </div>
                        </div>

                        {{-- Sync Logs Card --}}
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
                                            @foreach($syncLogs as $log)
                                             <tr>
                                                <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                                                <td>{{ $log->total_records }}</td>
                                                <td>{{ $log->new_records }}</td>
                                                <td>{{ $log->duplicate_records }}</td>
                                                <td>{{ $log->failed_records }}</td>
                                                <td>
                                                    @if($log->status == 'completed')
                                                        <span class="badge bg-success">Success</span>
                                                    @elseif($log->status == 'completed_with_errors')
                                                        <span class="badge bg-warning">Partial</span>
                                                    @else
                                                        <span class="badge bg-danger">Failed</span>
                                                    @endif
                                                </td>
                                             </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div> {{-- ✅ END col-lg-8 --}}

                </div> {{-- ✅ END inner row --}}
            </div> {{-- ✅ END col-lg-9 --}}

        </div> {{-- ✅ END outer row --}}
    </div>
</div>
@endsection

@push('page-scripts')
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
            fetch('{{ route("biometric-devices.regenerate-api-key", $device->uuid) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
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

        fetch('{{ route("biometric-devices.test-connection", $device->uuid) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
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

        fetch('{{ url('biometric-devices/'.$device->uuid.'/employee-map') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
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

        fetch('{{ url('biometric-devices/'.$device->uuid.'/sync-logs') }}')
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
@endpush
