{{-- resources/views/settings/attendance-mode.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Attendance Settings')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Attendance Settings') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Configure how attendance is recorded for your organization') }}
                </div>
            </div>
        </div>

        @include('partials._breadcrumbs')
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

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Attendance Mode</h3>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <strong>Current Mode:</strong>
                            @if($account->attendance_mode == 'manual')
                                <span class="badge bg-primary">Manual Entry</span>
                            @elseif($account->attendance_mode == 'excel')
                                <span class="badge bg-info">Excel Upload</span>
                            @elseif($account->attendance_mode == 'biometric')
                                <span class="badge bg-success">Biometric Integration</span>
                            @endif
                        </div>

                        <form action="{{ route('settings.attendance.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="card card-sm">
                                        <div class="card-body">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="attendance_mode"
                                                       value="manual" id="mode_manual"
                                                       {{ $account->attendance_mode == 'manual' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="mode_manual">
                                                    <strong>Manual Entry</strong>
                                                </label>
                                                <p class="text-muted small mt-2 mb-0">
                                                    HR manually marks attendance daily. Best for small offices.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card card-sm">
                                        <div class="card-body">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="attendance_mode"
                                                       value="excel" id="mode_excel"
                                                       {{ $account->attendance_mode == 'excel' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="mode_excel">
                                                    <strong>Excel Upload</strong>
                                                </label>
                                                <p class="text-muted small mt-2 mb-0">
                                                    Upload attendance via CSV/Excel files. Good for bulk entry.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card card-sm">
                                        <div class="card-body">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="attendance_mode"
                                                       value="biometric" id="mode_biometric"
                                                       {{ $account->attendance_mode == 'biometric' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="mode_biometric">
                                                    <strong>Biometric Integration</strong>
                                                </label>
                                                <p class="text-muted small mt-2 mb-0">
                                                    Automatic sync from biometric devices. Requires agent installation.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-md-4">
                                    <label class="form-label">Work Start Time</label>
                                    <input type="time" class="form-control" name="work_start_time"
                                           value="{{ $account->settings['work_start_time'] ?? '08:00' }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Work End Time</label>
                                    <input type="time" class="form-control" name="work_end_time"
                                           value="{{ $account->settings['work_end_time'] ?? '17:00' }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Standard Working Hours</label>
                                    <input type="number" class="form-control" name="standard_working_hours"
                                           value="{{ $account->settings['standard_working_hours'] ?? '8' }}" step="0.5">
                                </div>
                            </div>

                            <div class="alert alert-warning mt-4" id="transitionWarning" style="display: none;">
                                <strong>Switching modes will affect how attendance is recorded.</strong><br>
                                Existing attendance records will remain, but new entries will follow the selected mode.
                                Please ensure you have a backup before switching.
                            </div>

                            {{-- ✅ Shift Management Toggle --}}
                            <div class="card mt-4">
                                <div class="card-header">
                                    <h3 class="card-title">Shift Management</h3>
                                </div>
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <!-- Toggle Switch -->
                                            <label class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="shifts_enabled" value="1"
                                                    {{ $account->shifts_enabled ? 'checked' : '' }}>
                                                <span class="form-check-label">
                                                    <strong>Enable Shift Scheduling</strong>
                                                </span>
                                            </label>
                                        </div>
                                        <div class="col">
                                            <p class="text-muted small mb-0 ms-4">
                                                When enabled, users can access shift schedules, assign employees to shifts, and manage shift-based attendance.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="alert alert-info mt-3" id="shiftsInfo">
                                        <small>
                                            <strong>What this enables:</strong>
                                            <ul class="mb-0 mt-1">
                                                <li>Shift Schedule menu item in navigation</li>
                                                <li>Shifts management page</li>
                                                <li>Employee shift assignments</li>
                                                <li>Shift-based attendance tracking</li>
                                            </ul>
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">Save Settings</button>
                                <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Optional: Biometric Devices Section (commented out) --}}
                {{--
                @if($account->attendance_mode == 'biometric')
                <div class="card mt-4">
                    <div class="card-header">
                        <h3 class="card-title">Biometric Devices</h3>
                        <div class="card-actions">
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addDeviceModal">
                                Add Device
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="devicesList">
                            @include('settings.partials.biometric-devices')
                        </div>
                    </div>
                </div>
                @endif
                --}}
            </div> {{-- ✅ END col-lg-9 --}}

        </div> {{-- ✅ END row --}}
    </div>
</div>

{{-- Add Device Modal --}}
<div class="modal modal-blur fade" id="addDeviceModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Biometric Device</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addDeviceForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required">Device Name</label>
                        <input type="text" class="form-control" name="device_name" required>
                        <small class="form-hint">e.g., Main Office, Back Door</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Device Type</label>
                        <select class="form-select" name="device_type" required>
                            <option value="zkteco">ZKTeco</option>
                            <option value="biotime">BioTime</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">IP Address</label>
                        <input type="text" class="form-control" name="ip_address" placeholder="192.168.1.100" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Port</label>
                        <input type="number" class="form-control" name="port" value="4370" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Serial Number</label>
                        <input type="text" class="form-control" name="serial_number">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sync Frequency</label>
                        <select class="form-select" name="sync_frequency">
                            <option value="manual">Manual</option>
                            <option value="hourly">Hourly</option>
                            <option value="daily">Daily</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary ms-auto">Add Device</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('page-scripts')
<script>
    // Show warning when changing mode
    document.querySelectorAll('input[name="attendance_mode"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.getElementById('transitionWarning').style.display = 'block';
        });
    });

    {{--
    // Add device form submission (commented out - uncomment when ready)
    document.getElementById('addDeviceForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const form = this;
        const submitBtn = form.querySelector('button[type="submit"]');

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Adding...';

        fetch('{{ route("api.biometric.devices.store") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(Object.fromEntries(new FormData(form)))
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('addDeviceModal')).hide();
                form.reset();
                location.reload();
            } else {
                alert(data.message || 'Error adding device');
            }
        })
        .catch(error => {
            alert('Error adding device');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Add Device';
        });
    });
    ---}}

</script>
@endpush
