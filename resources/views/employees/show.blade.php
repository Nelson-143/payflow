{{-- resources/views/employees/show.blade.php --}}
@extends('layouts.tabler')
@section('title', $employee->full_name)

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">{{ $employee->full_name }}</h2>
                <div class="text-muted d-flex align-items-center gap-2">
                    <span>{{ $employee->position->title ?? 'No Position' }}</span>
                    <span class="text-secondary">•</span>
                    <span>{{ $employee->employee_code }}</span>
                </div>
            </div>
            <div class="col-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route('employees.edit', $employee->uuid) }}" class="btn btn-primary d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                            <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                            <path d="M16 5l3 3" />
                        </svg>
                        Edit Profile
                    </a>
                    <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">
                        Back
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row g-4">
            {{-- Left Column: Profile & Quick Stats --}}
            <div class="col-lg-3">
                <div class="card">
                    <div class="card-body text-center p-4">
                        <span class="avatar avatar-xl mb-3" style="background-image: url('{{ $employee->passport_photo ? asset($employee->passport_photo) : 'https://via.placeholder.com/200' }}'); width: 120px; height: 120px;"></span>
                        <h3 class="card-title mb-1">{{ $employee->full_name }}</h3>
                        <div class="text-muted small mb-3">{{ $employee->department->name ?? 'No Department' }}</div>

                        @if($employee->employment_status == 'active')
                            <span class="badge bg-success">Active</span>
                        @elseif($employee->employment_status == 'on_leave')
                            <span class="badge bg-warning">On Leave</span>
                        @elseif($employee->employment_status == 'terminated')
                            <span class="badge bg-secondary">Terminated</span>
                        @endif
                    </div>
                </div>

                {{-- Quick Stats --}}
                <div class="row g-2 mt-2">
                    <div class="col-6">
                        <div class="card card-sm">
                            <div class="card-body text-center p-3">
                                <div class="text-muted small mb-1">Attendance</div>
                                <div class="h3 m-0">{{ $stats['present_days_this_month'] }}/{{ $stats['total_attendance_this_month'] }}</div>
                                <div class="text-muted small">days this month</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card card-sm">
                            <div class="card-body text-center p-3">
                                <div class="text-muted small mb-1">Pending</div>
                                <div class="h3 m-0">{{ $stats['pending_leave'] }}</div>
                                <div class="text-muted small">leave requests</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Portal Access --}}
                @if($portalEnabled)
                <div class="card mt-3">
                    <div class="card-body p-3">
                        @if($employee->user)
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-success-lt rounded p-2 me-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M9 12l2 2l4 -4" />
                                        <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-weight-medium">Portal Active</div>
                                    <div class="text-muted small">{{ $employee->user->username }}</div>
                                </div>
                            </div>
                            <button class="btn btn-outline-primary w-100 resend-welcome" data-uuid="{{ $employee->uuid }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                                    <path d="M3 7l9 6l9 -6" />
                                </svg>
                                Resend Email
                            </button>
                        @else
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-secondary-lt rounded p-2 me-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon text-secondary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                        <path d="M12 9v4" />
                                        <path d="M12 16v.01" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-weight-medium">No Portal Access</div>
                                    <div class="text-muted small">Employee cannot login</div>
                                </div>
                            </div>
                            <button class="btn btn-primary w-100 grant-access" data-uuid="{{ $employee->uuid }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                    <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                </svg>
                                Grant Access
                            </button>
                        @endif
                    </div>
                </div>
                @endif
            </div>

            {{-- Right Column: Details --}}
            <div class="col-lg-9">
                <div class="row g-4">
                    {{-- Personal Information --}}
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                        <path d="M12 10m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                                        <path d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855" />
                                    </svg>
                                    Personal Information
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="datagrid">
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Full Name</div>
                                        <div class="datagrid-content">{{ $employee->full_name }}</div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Gender</div>
                                        <div class="datagrid-content">{{ ucfirst($employee->gender ?? '-') }}</div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Date of Birth</div>
                                        <div class="datagrid-content">{{ $employee->date_of_birth ? $employee->date_of_birth->format('d/m/Y') : '-' }}</div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Marital Status</div>
                                        <div class="datagrid-content">{{ ucfirst($employee->marital_status ?? '-') }}</div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">National ID</div>
                                        <div class="datagrid-content">{{ $employee->national_id ?? '-' }}</div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">TIN</div>
                                        <div class="datagrid-content">{{ $employee->tax_id ?? '-' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Employment Details --}}
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M3 7m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v9a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z" />
                                        <path d="M8 7v-2a2 2 0 0 1 4 0v2" />
                                        <path d="M12 13l0 .01" />
                                        <path d="M3 13a20 20 0 0 0 18 0" />
                                    </svg>
                                    Employment Details
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="datagrid">
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Branch</div>
                                        <div class="datagrid-content">{{ $employee->branch->name ?? '-' }}</div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Department</div>
                                        <div class="datagrid-content">{{ $employee->department->name ?? '-' }}</div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Position</div>
                                        <div class="datagrid-content">{{ $employee->position->title ?? '-' }}</div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Hire Date</div>
                                        <div class="datagrid-content">{{ $employee->hire_date->format('d/m/Y') }}</div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Biometric ID</div>
                                        <div class="datagrid-content">{{ $employee->biometric_id ?? '-' }}</div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Employee Code</div>
                                        <div class="datagrid-content">{{ $employee->employee_code }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Contact Information --}}
                  {{-- resources/views/employees/show.blade.php --}}
{{-- Contact Information Display Section --}}

<div class="card mt-3">
    <div class="card-header">
        <h3 class="card-title">{{ __('Contact Information') }}</h3>
    </div>
    <div class="card-body">
        <div class="row">
            {{-- Email & Phone --}}
            <div class="col-md-6">
                <h4>Primary Contacts</h4>
                <p>
                    <strong>Email:</strong> {{ $primaryEmail->value ?? 'Not provided' }}<br>
                    <strong>Phone:</strong> {{ $primaryPhone->value ?? 'Not provided' }}
                </p>
            </div>

            {{-- Emergency Contact --}}
            <div class="col-md-6">
                <h4>Emergency Contact</h4>
                @if($emergencyContact)
                    <p>
                        <strong>Name:</strong> {{ $emergencyContact->name ?? 'Not provided' }}<br>
                        <strong>Phone:</strong> {{ $emergencyContact->value ?? 'Not provided' }}
                    </p>
                @else
                    <p class="text-muted">No emergency contact provided</p>
                @endif
            </div>
        </div>

        {{-- Address --}}
        <div class="row mt-3">
            <div class="col-md-12">
                <h4>Address</h4>
                @if($residentialAddress)
                    <p>
                        {{ $residentialAddress->address }}<br>
                        @if($residentialAddress->city || $residentialAddress->region)
                            {{ $residentialAddress->city }}, {{ $residentialAddress->region }}<br>
                        @endif
                        {{ $residentialAddress->country }}
                    </p>
                @else
                    <p class="text-muted">No address provided</p>
                @endif
            </div>
        </div>
    </div>
</div>

                    {{-- Emergency Contact --}}
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                        <path d="M12 8v4" />
                                        <path d="M12 16h.01" />
                                    </svg>
                                    Emergency Contact
                                </h3>
                            </div>
                            <div class="card-body">
                                @php
                                    $emergency = $employee->contacts->where('type', 'emergency')->first();
                                @endphp
                                @if($emergency)
                                    <div class="d-flex align-items-center mb-3">
                                        <span class="avatar avatar-md bg-danger-lt text-danger me-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                                <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                            </svg>
                                        </span>
                                        <div>
                                            <div class="font-weight-medium">{{ $emergency->name ?? 'Not provided' }}</div>
                                            <div class="text-muted small">{{ $emergency->relationship ?? 'Emergency Contact' }}</div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-muted" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2" />
                                        </svg>
                                        <span class="font-weight-medium">{{ $emergency->value ?? '-' }}</span>
                                    </div>
                                @else
                                    <div class="empty">
                                        <div class="empty-img">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-muted" width="48" height="48" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                                <path d="M12 8v4" />
                                                <path d="M12 16h.01" />
                                            </svg>
                                        </div>
                                        <p class="empty-title">No emergency contact</p>
                                        <p class="empty-subtitle text-muted">
                                            Add emergency contact information for this employee
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Bank Information --}}
                    @if($employee->bankDetails->where('is_active', true)->isNotEmpty())
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M3 21l18 0" />
                                        <path d="M3 10l18 0" />
                                        <path d="M5 6l7 -3l7 3" />
                                        <path d="M4 10l0 11" />
                                        <path d="M20 10l0 11" />
                                        <path d="M8 14l0 3" />
                                        <path d="M12 14l0 3" />
                                        <path d="M16 14l0 3" />
                                    </svg>
                                    Bank Information
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    @foreach($employee->bankDetails->where('is_active', true) as $bankDetail)
                                    <div class="col-md-6">
                                        <div class="card card-sm bg-light border-0">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <div>
                                                        <div class="font-weight-medium">{{ $bankDetail->bank_name ?? 'Bank' }}</div>
                                                        <div class="text-muted small">{{ $bankDetail->bank_branch ?? 'Main Branch' }}</div>
                                                    </div>
                                                    <span class="badge bg-success">Active</span>
                                                </div>
                                                <div class="mt-2">
                                                    <div class="text-muted small">Account Name</div>
                                                    <div>{{ $bankDetail->account_name }}</div>
                                                </div>
                                                <div class="mt-2">
                                                    <div class="text-muted small">Account Number</div>
                                                    <div class="font-monospace">****{{ substr($bankDetail->account_number, -4) }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Actions Footer --}}
                @if($employee->employment_status != 'terminated' && !$employee->user)
                <div class="card mt-4 border-danger">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="text-danger mb-1">Danger Zone</h4>
                                <p class="text-muted mb-0">Terminate employee access and end employment</p>
                            </div>
                            <button type="button" class="btn btn-outline-danger" onclick="showTerminateModal()">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <line x1="4" y1="7" x2="20" y2="7" />
                                    <line x1="10" y1="11" x2="10" y2="17" />
                                    <line x1="14" y1="11" x2="14" y2="17" />
                                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                </svg>
                                Terminate Employee
                            </button>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Termination Modal --}}
<div class="modal modal-blur fade" id="terminate-modal" tabindex="-1" role="dialog" aria-hidden="true">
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
                <h3>{{ __('Terminate Employee') }}</h3>
                <div class="text-secondary">
                    {{ __('Are you sure you want to terminate') }} <strong>{{ $employee->full_name }}</strong>?
                    <br>
                    {{ __('This action cannot be undone.') }}
                </div>

                <form action="{{ route('employees.terminate', $employee->uuid) }}" method="POST" class="mt-3 text-start">
                    @csrf
                    <div class="mb-3">
                        <label for="termination_date" class="form-label required">{{ __('Termination Date') }}</label>
                        <input type="date" class="form-control" name="termination_date" value="{{ now()->format('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="termination_reason" class="form-label required">{{ __('Reason') }}</label>
                        <textarea class="form-control" name="termination_reason" rows="3" required placeholder="Enter termination reason"></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger w-100">
                        {{ __('Confirm Termination') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@pushonce('page-scripts')
<script>
    function showTerminateModal() {
        var modal = new bootstrap.Modal(document.getElementById('terminate-modal'));
        modal.show();
    }

    // Grant Access
    document.querySelector('.grant-access')?.addEventListener('click', function() {
        const uuid = this.dataset.uuid;
        const btn = this;

        if (confirm('Grant portal access to this employee? A welcome email will be sent.')) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';

            fetch(`/employees/${uuid}/grant-access`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Error granting access');
                    btn.disabled = false;
                    btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /></svg>Grant Access';
                }
            })
            .catch(error => {
                alert('Error granting access. Please try again.');
                btn.disabled = false;
                btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /></svg>Grant Access';
                console.error(error);
            });
        }
    });

    // Resend Welcome Email
    document.querySelector('.resend-welcome')?.addEventListener('click', function() {
        const uuid = this.dataset.uuid;
        const btn = this;

        if (confirm('Resend welcome email to this employee? A new password will be generated.')) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending...';

            fetch(`/employees/${uuid}/resend-welcome`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" /></svg>Sent!';
                    setTimeout(() => {
                        btn.disabled = false;
                        btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" /><path d="M3 7l9 6l9 -6" /></svg>Resend Email';
                    }, 2000);
                } else {
                    alert(data.message || 'Error resending email');
                    btn.disabled = false;
                    btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" /><path d="M3 7l9 6l9 -6" /></svg>Resend Email';
                }
            })
            .catch(error => {
                alert('Error resending email. Please try again.');
                btn.disabled = false;
                btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" /><path d="M3 7l9 6l9 -6" /></svg>Resend Email';
                console.error(error);
            });
        }
    });
</script>
@endpushonce
