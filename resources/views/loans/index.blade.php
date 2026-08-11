{{-- resources/views/loans/index.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Loans')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Loan Management') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Manage employee loans and advances') }}
                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <a href="{{ route('loans.create') }}" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                    {{ __('New Loan Application') }}
                </a>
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
                        <div class="h1 mb-2">{{ $stats['pending'] ?? 0 }}</div>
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
                            <div class="subheader">Active Loans</div>
                        </div>
                        <div class="h1 mb-2">{{ ($stats['approved'] ?? 0) + ($stats['disbursed'] ?? 0) }}</div>
                        <div class="d-flex mb-2">
                            <div>Approved & Disbursed</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Total Amount</div>
                        </div>
                        <div class="h1 mb-2">{{ number_format($stats['total_amount'] ?? 0, 2) }}</div>
                        <div class="d-flex mb-2">
                            <div>Total loan amount</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Total Outstanding</div>
                        </div>
                        <div class="h1 mb-2">{{ number_format($stats['total_outstanding'] ?? 0, 2) }}</div>
                        <div class="d-flex mb-2">
                            <div>Remaining balance</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title">
                        {{ __('Loan Applications') }}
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
                                    <option value="disbursed" {{ request('status') == 'disbursed' ? 'selected' : '' }}>Disbursed</option>
                                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="defaulted" {{ request('status') == 'defaulted' ? 'selected' : '' }}>Defaulted</option>
                                </select>
                            </div>
                            <div class="col">
                                <select id="loanTypeFilter" class="form-select form-select-sm">
                                    <option value="">All Loan Types</option>
                                    @foreach($loanTypes ?? [] as $type)
                                        <option value="{{ $type->id }}" {{ request('loan_type_id') == $type->id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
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
                @include('loans.partials.table', compact('loans'))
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
    // Load table data with filters
    function loadTable() {
        const perPage = document.getElementById('perPage').value;
        const search = document.getElementById('search').value;
        const status = document.getElementById('statusFilter').value;
        const loanTypeId = document.getElementById('loanTypeFilter').value;
        const employeeId = document.getElementById('employeeFilter').value;

        let url = `{{ route('loans.index') }}?perPage=${perPage}&search=${search}`;
        if (status) url += `&status=${status}`;
        if (loanTypeId) url += `&loan_type_id=${loanTypeId}`;
        if (employeeId) url += `&employee_id=${employeeId}`;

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
    document.getElementById('loanTypeFilter').addEventListener('change', loadTable);
    document.getElementById('employeeFilter').addEventListener('change', loadTable);

    // Show toast notification
    function showToast(type, message) {
        const toast = type === 'success' ? document.getElementById('successToast') : document.getElementById('errorToast');
        const messageSpan = type === 'success' ? document.getElementById('successMessage') : document.getElementById('errorMessage');

        messageSpan.textContent = message;
        const bsToast = new bootstrap.Toast(toast, { delay: 3000 });
        bsToast.show();
    }

    // Approve loan
    function approveLoan(uuid) {
        if (confirm('Are you sure you want to approve this loan application?')) {
            fetch(`/loans/${uuid}/approve`, {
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
            .catch(error => {
                showToast('error', 'Error approving loan');
            });
        }
    }

    // Disburse loan
    function disburseLoan(uuid) {
        if (confirm('Are you sure you want to disburse this loan? This will start the monthly deductions.')) {
            fetch(`/loans/${uuid}/disburse`, {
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
            .catch(error => {
                showToast('error', 'Error disbursing loan');
            });
        }
    }

    // Delete loan
    function deleteLoan(uuid) {
        if (confirm('Are you sure you want to delete this loan? This action cannot be undone.')) {
            fetch(`/loans/${uuid}`, {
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
            .catch(error => {
                showToast('error', 'Error deleting loan');
            });
        }
    }

    // View loan details
    function viewLoan(uuid) {
        window.location.href = `/loans/${uuid}`;
    }

    // Edit loan
    function editLoan(uuid) {
        window.location.href = `/loans/${uuid}/edit`;
    }
</script>
@endpush
