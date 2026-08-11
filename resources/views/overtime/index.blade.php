{{-- resources/views/overtime/index.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Overtime Management')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Overtime Management') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Manage employee overtime requests and auto-calculations') }}
                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createOvertimeModal">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                    {{ __('Manual Entry') }}
                </button>
                <button type="button" class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#autoCalculateModal">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 8v4l3 3" />
                        <circle cx="12" cy="12" r="9" />
                    </svg>
                    {{ __('Auto Calculate') }}
                </button>
            </div>
        </div>

        @include('partials._breadcrumbs')
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        {{-- Statistics Cards --}}
        <div class="row row-deck row-cards mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Pending Approval</div>
                        </div>
                        <div class="h1 mb-2">{{ $stats['pending'] }}</div>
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
                        <div class="h1 mb-2">{{ $stats['approved'] }}</div>
                        <div class="d-flex mb-2">
                            <div>Total {{ number_format($stats['total_hours'], 1) }} hours</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Auto Calculated</div>
                        </div>
                        <div class="h1 mb-2">{{ $stats['auto_calculated'] }}</div>
                        <div class="d-flex mb-2">
                            <div>From attendance logs</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Manual Requests</div>
                        </div>
                        <div class="h1 mb-2">{{ $stats['manual_requests'] }}</div>
                        <div class="d-flex mb-2">
                            <div>Entered manually</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title">{{ __('Overtime Requests') }}</h3>
                </div>
            </div>

            <div class="card-body border-bottom py-3">
                <div class="row g-2">
                    <div class="col">
                        <div class="text-secondary">
                            Show
                            <div class="mx-2 d-inline-block">
                                <select id="perPage" class="form-select form-select-sm" style="width: 70px;">
                                    <option value="5" {{ request('perPage', 15) == 5 ? 'selected' : '' }}>5</option>
                                    <option value="10" {{ request('perPage', 15) == 10 ? 'selected' : '' }}>10</option>
                                    <option value="15" {{ request('perPage', 15) == 15 ? 'selected' : '' }}>15</option>
                                    <option value="25" {{ request('perPage', 15) == 25 ? 'selected' : '' }}>25</option>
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
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </div>
                            <div class="col">
                                <select id="sourceFilter" class="form-select form-select-sm">
                                    <option value="">All Sources</option>
                                    <option value="auto_calculated" {{ request('source') == 'auto_calculated' ? 'selected' : '' }}>Auto Calculated</option>
                                    <option value="manual_request" {{ request('source') == 'manual_request' ? 'selected' : '' }}>Manual Entry</option>
                                </select>
                            </div>
                            <div class="col">
                                <select id="employeeFilter" class="form-select form-select-sm">
                                    <option value="">All Employees</option>
                                    @foreach($employees as $employee)
                                        <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->full_name }} ({{ $employee->employee_code }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="text-secondary">
                            Search:
                            <div class="ms-2 d-inline-block">
                                <input type="text" id="search" class="form-control form-control-sm" placeholder="Search by employee..." value="{{ request('search') }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="table-container">
                @include('overtime.partials.table', compact('overtimeRequests'))
            </div>
        </div>
    </div>
</div>

{{-- Create Overtime Modal --}}
<div class="modal modal-blur fade" id="createOvertimeModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 8v4l3 3" />
                        <circle cx="12" cy="12" r="9" />
                    </svg>
                    {{ __('Manual Overtime Entry') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createOvertimeForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required">Employee</label>
                        <select class="form-select" name="employee_id" id="employee_id" required>
                            <option value="">Select Employee</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" data-salary="{{ $employee->basic_salary }}">
                                    {{ $employee->full_name }} ({{ $employee->employee_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required">Date</label>
                        <input type="date" class="form-control" name="overtime_date" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Hours</label>
                            <input type="number" class="form-control" name="hours" step="0.5" min="0.5" max="24" required>
                            <small class="form-hint">Enter hours (e.g., 1.5 for 1 hour 30 mins)</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Multiplier</label>
                            <select class="form-select" name="multiplier" id="multiplier" required>
                                <option value="1.0">1.0x (Normal)</option>
                                <option value="1.5" selected>1.5x (Time and a half)</option>
                                <option value="2.0">2.0x (Double time)</option>
                                <option value="2.5">2.5x</option>
                                <option value="3.0">3.0x</option>
                            </select>
                            <small class="form-hint text-info">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9" /><line x1="12" y1="8" x2="12.01" y2="8" /><polyline points="11 12 12 12 12 16 13 16" /></svg>
                                Multiplier applies to the hourly rate. Use 1.5x for normal overtime, 2.0x for weekends/holidays.
                            </small>
                        </div>
                    </div>

                    <div class="alert alert-success" id="amountPreview" style="display: none;">
                        <strong>Estimated Overtime Amount:</strong> <span id="estimatedAmount">0.00</span> TZS
                        <div class="small text-muted">Based on employee's basic salary and 8-hour working day.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required">Reason</label>
                        <textarea class="form-control" name="reason" rows="3" required placeholder="Provide reason for overtime..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Source</label>
                        <select class="form-select" name="source">
                            <option value="manual_request" selected>Manual Entry</option>
                            <option value="auto_calculated">Auto Calculated</option>
                        </select>
                        <small class="form-hint">Auto calculated overtime comes from attendance logs</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="pending">Pending Approval</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary ms-auto">Create Request</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Auto Calculate Modal --}}
<div class="modal modal-blur fade" id="autoCalculateModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 8v4l3 3" />
                        <circle cx="12" cy="12" r="9" />
                    </svg>
                    {{ __('Auto Calculate Overtime') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="autoCalculateForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required">Employee</label>
                        <select class="form-select" name="employee_id" required>
                            <option value="">Select Employee</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}">
                                    {{ $employee->full_name }} ({{ $employee->employee_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">From Date</label>
                            <input type="date" class="form-control" name="date_from" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label required">To Date</label>
                            <input type="date" class="form-control" name="date_to" required>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <strong>Note:</strong> This will calculate overtime based on attendance records where total hours exceed standard working hours (usually 8 hours). Overtime requests will be created with status "Pending".
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary ms-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 8v4l3 3" />
                            <circle cx="12" cy="12" r="9" />
                        </svg>
                        Calculate
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Reject Modal --}}
<div class="modal modal-blur fade" id="rejectModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Overtime Request</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label required">Rejection Reason</label>
                    <textarea class="form-control" id="rejection_reason" rows="3" placeholder="Please provide a reason..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger ms-auto" id="submitRejection">Confirm Rejection</button>
            </div>
        </div>
    </div>
</div>

{{-- Toast Notifications --}}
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
@endsection

@push('page-scripts')
<script>
    let currentRejectUuid = null;

    // Load table data
    function loadTable() {
        const perPage = document.getElementById('perPage').value;
        const search = document.getElementById('search').value;
        const status = document.getElementById('statusFilter').value;
        const source = document.getElementById('sourceFilter').value;
        const employeeId = document.getElementById('employeeFilter').value;

        let url = `{{ route('overtime.index') }}?perPage=${perPage}&search=${search}`;
        if (status) url += `&status=${status}`;
        if (source) url += `&source=${source}`;
        if (employeeId) url += `&employee_id=${employeeId}`;

        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('table-container').innerHTML = data.html;
        })
        .catch(error => showToast('error', 'Error loading data'));
    }

    // Event listeners
    document.getElementById('perPage').addEventListener('change', loadTable);
    document.getElementById('search').addEventListener('keyup', e => { if (e.key === 'Enter') loadTable(); });
    document.getElementById('statusFilter').addEventListener('change', loadTable);

    // Live calculation for overtime amount
    const employeeSelect = document.getElementById('employee_id');
    const hoursInput = document.querySelector('input[name="hours"]');
    const multiplierSelect = document.getElementById('multiplier');
    const previewDiv = document.getElementById('amountPreview');
    const amountSpan = document.getElementById('estimatedAmount');

    function calculateEstimatedAmount() {
        const selectedOption = employeeSelect.options[employeeSelect.selectedIndex];
        const basicSalary = selectedOption ? parseFloat(selectedOption.dataset.salary) : 0;
        const hours = parseFloat(hoursInput.value) || 0;
        const multiplier = parseFloat(multiplierSelect.value) || 1.5;

        if (basicSalary > 0 && hours > 0) {
            // Formula: (Basic / 30 / 8) * Hours * Multiplier
            const hourlyRate = (basicSalary / 30 / 8);
            const amount = hourlyRate * hours * multiplier;
            amountSpan.textContent = amount.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            previewDiv.style.display = 'block';
        } else {
            previewDiv.style.display = 'none';
        }
    }

    employeeSelect.addEventListener('change', calculateEstimatedAmount);
    hoursInput.addEventListener('input', calculateEstimatedAmount);
    multiplierSelect.addEventListener('change', calculateEstimatedAmount);
    document.getElementById('sourceFilter').addEventListener('change', loadTable);
    document.getElementById('employeeFilter').addEventListener('change', loadTable);

    function showToast(type, message) {
        const toast = type === 'success' ? document.getElementById('successToast') : document.getElementById('errorToast');
        const messageSpan = type === 'success' ? document.getElementById('successMessage') : document.getElementById('errorMessage');
        messageSpan.textContent = message;
        new bootstrap.Toast(toast, { delay: 3000 }).show();
    }

    // Create Overtime
    document.getElementById('createOvertimeForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const form = this;
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalHtml = submitBtn.innerHTML;

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Creating...';

        fetch('{{ route("overtime.store") }}', {
            method: 'POST',
            body: new FormData(form),
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('createOvertimeModal')).hide();
                form.reset();
                loadTable();
                showToast('success', data.message);
            } else {
                showToast('error', data.message);
            }
        })
        .catch(error => showToast('error', 'Error creating request'))
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalHtml;
        });
    });

    // Auto Calculate
    document.getElementById('autoCalculateForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const form = this;
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalHtml = submitBtn.innerHTML;

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Calculating...';

        fetch('{{ route("overtime.auto-calculate") }}', {
            method: 'POST',
            body: new FormData(form),
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('autoCalculateModal')).hide();
                form.reset();
                loadTable();
                showToast('success', data.message);
            } else {
                showToast('error', data.message);
            }
        })
        .catch(error => showToast('error', 'Error calculating overtime'))
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalHtml;
        });
    });

    // Approve Overtime
    function approveOvertime(uuid) {
        if (confirm('Are you sure you want to approve this overtime request?')) {
            fetch(`/overtime/${uuid}/approve`, {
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
                    loadTable();
                    showToast('success', data.message);
                } else {
                    showToast('error', data.message);
                }
            })
            .catch(error => showToast('error', 'Error approving overtime'));
        }
    }

    // Show reject modal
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

        fetch(`/overtime/${currentRejectUuid}/reject`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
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
        .catch(error => showToast('error', 'Error rejecting overtime'));
    });

    // Delete Overtime
    function deleteOvertime(uuid) {
        if (confirm('Are you sure you want to delete this overtime request?')) {
            fetch(`/overtime/${uuid}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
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
            .catch(error => showToast('error', 'Error deleting overtime'));
        }
    }
</script>
@endpush
