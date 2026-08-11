{{-- resources/views/employees/index.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Employees')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Employees') }}
                </h2>
            </div>
           {{-- employees/index.blade.php --}}
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">

        {{-- Bulk Grant Access (only if portal enabled) --}}
        @if($portalEnabled)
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
                {{ __('Bulk Grant Access') }}
            </button>
        @endif

        {{-- Export dropdown --}}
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
                {{ __('Export') }}
            </button>
            <div class="dropdown-menu">
                <a class="dropdown-item" href="{{ route('employees.export', ['format' => 'csv']) }}">
                    {{ __('Export as CSV') }}
                </a>
                <a class="dropdown-item" href="{{ route('employees.export', ['format' => 'excel']) }}">
                    {{ __('Export as Excel') }}
                </a>
            </div>
        </div>

        {{-- Import --}}
        <a href="{{ route('employees.import') }}" class="btn btn-outline-success">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                 viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                 stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                <polyline points="7 11 12 16 17 11" />
                <line x1="12" y1="4" x2="12" y2="16" />
            </svg>
            {{ __('Import Employees') }}
        </a>

        {{-- Add Employee --}}
        <a href="{{ route('employees.create') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                 viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                 stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <line x1="12" y1="5" x2="12" y2="19" />
                <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            {{ __('Add Employee') }}
        </a>
    </div>
</div>

        </div>

        @include('partials._breadcrumbs')
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
                <h3 class="mb-1">Success</h3>
                <p>{{ session('success') }}</p>
                <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible" role="alert">
                <h3 class="mb-1">Error</h3>
                <p>{{ session('error') }}</p>
                <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
        @endif

        {{-- Statistics Cards --}}
        <div class="row row-deck row-cards mb-3">
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Total Employees</div>
                        </div>
                        <div class="h1 mb-2">{{ $stats['total'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Active Employees</div>
                        </div>
                        <div class="h1 mb-2">{{ $stats['active'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">With Portal Access</div>
                        </div>
                        <div class="h1 mb-2">{{ $stats['with_portal'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Without Access</div>
                        </div>
                        <div class="h1 mb-2">{{ $stats['without_portal'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-actions w-100">
                    <div class="row g-2">
                        <div class="col">
                            <h3 class="card-title">{{ __('Employee List') }}</h3>
                        </div>
                        <div class="col-auto">
                            <form method="GET" action="{{ route('employees.index') }}" class="row g-2">
                                <div class="col-auto">
                                    <select name="branch_id" class="form-select form-select-sm">
                                        <option value="">All Branches</option>
                                        @foreach($branches as $branch)
                                            <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                                {{ $branch->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-auto">
                                    <select name="department_id" class="form-select form-select-sm">
                                        <option value="">All Departments</option>
                                        @foreach($departments as $department)
                                            <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>
                                                {{ $department->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-auto">
                                    <select name="portal_access" class="form-select form-select-sm">
                                        <option value="">All Access</option>
                                        <option value="with_access" {{ request('portal_access') == 'with_access' ? 'selected' : '' }}>With Portal Access</option>
                                        <option value="without_access" {{ request('portal_access') == 'without_access' ? 'selected' : '' }}>Without Access</option>
                                    </select>
                                </div>
                                <div class="col-auto">
                                    <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                                    <a href="{{ route('employees.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                                </div>
                            </form>
                        </div>
                        <div class="col-auto">
                            <form method="GET" action="{{ route('employees.index') }}" class="row g-2">
                                <div class="col-auto">
                                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search..." value="{{ request('search') }}">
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
                                <option value="{{ request()->fullUrlWithQuery(['perPage' => 5]) }}" {{ request('perPage', 15) == 5 ? 'selected' : '' }}>5</option>
                                <option value="{{ request()->fullUrlWithQuery(['perPage' => 10]) }}" {{ request('perPage', 15) == 10 ? 'selected' : '' }}>10</option>
                                <option value="{{ request()->fullUrlWithQuery(['perPage' => 15]) }}" {{ request('perPage', 15) == 15 ? 'selected' : '' }}>15</option>
                                <option value="{{ request()->fullUrlWithQuery(['perPage' => 25]) }}" {{ request('perPage', 15) == 25 ? 'selected' : '' }}>25</option>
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
                                @if($portalEnabled)
                                <input class="form-check-input" type="checkbox" id="selectAllHeader">
                                @endif
                            </th>
                            <th>Photo</th>
                            <th>
                                <a href="{{ request()->fullUrlWithQuery(['sort' => 'employee_code', 'direction' => request('sort') == 'employee_code' && request('direction') == 'asc' ? 'desc' : 'asc']) }}" class="text-decoration-none">
                                    Employee Code
                                    @if(request('sort') == 'employee_code')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-{{ request('direction') == 'asc' ? 'arrow-up' : 'arrow-down' }}" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            @if(request('direction') == 'asc')
                                                <line x1="12" y1="5" x2="12" y2="19" />
                                                <line x1="18" y1="11" x2="12" y2="5" />
                                                <line x1="6" y1="11" x2="12" y2="5" />
                                            @else
                                                <line x1="12" y1="5" x2="12" y2="19" />
                                                <line x1="18" y1="13" x2="12" y2="19" />
                                                <line x1="6" y1="13" x2="12" y2="19" />
                                            @endif
                                        </svg>
                                    @endif
                                </a>
                            </th>
                            <th>
                                <a href="{{ request()->fullUrlWithQuery(['sort' => 'first_name', 'direction' => request('sort') == 'first_name' && request('direction') == 'asc' ? 'desc' : 'asc']) }}" class="text-decoration-none">
                                    Name
                                    @if(request('sort') == 'first_name')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-{{ request('direction') == 'asc' ? 'arrow-up' : 'arrow-down' }}" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            @if(request('direction') == 'asc')
                                                <line x1="12" y1="5" x2="12" y2="19" />
                                                <line x1="18" y1="11" x2="12" y2="5" />
                                                <line x1="6" y1="11" x2="12" y2="5" />
                                            @else
                                                <line x1="12" y1="5" x2="12" y2="19" />
                                                <line x1="18" y1="13" x2="12" y2="19" />
                                                <line x1="6" y1="13" x2="12" y2="19" />
                                            @endif
                                        </svg>
                                    @endif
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
                        @forelse ($employees as $employee)
                        <tr>
                            <td>
                                @if($portalEnabled && !$employee->user)
                                <input class="form-check-input employee-checkbox" type="checkbox" value="{{ $employee->id }}">
                                @endif
                            </td>
                            <td>
                                <span class="avatar" style="background-image: url('{{ $employee->passport_photo ? asset($employee->passport_photo) : 'https://via.placeholder.com/40' }}')"></span>
                            </td>
                            <td>{{ $employee->employee_code }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div>{{ $employee->full_name }}</div>
                                        <div class="text-muted text-h6">{{ $employee->position->title ?? 'No Position' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $employee->branch->name ?? 'N/A' }}</td>
                            <td>{{ $employee->department->name ?? 'N/A' }}</td>
                            <td>{{ $employee->position->title ?? 'N/A' }}</td>
                            <td>
                                @if($employee->employment_status == 'active')
                                    <span class="badge bg-success">Active</span>
                                @elseif($employee->employment_status == 'on_leave')
                                    <span class="badge bg-warning">On Leave</span>
                                @elseif($employee->employment_status == 'suspended')
                                    <span class="badge bg-danger">Suspended</span>
                                @elseif($employee->employment_status == 'terminated')
                                    <span class="badge bg-secondary">Terminated</span>
                                @endif
                            </td>
                            <td>
                                @if($employee->user)
                                    <span class="badge bg-success">Active</span>
                                    <small class="text-muted d-block">{{ $employee->user->created_at->format('d/m/Y') }}</small>
                                @else
                                    @if($portalEnabled)
                                        <button class="btn btn-sm btn-outline-success grant-access" data-uuid="{{ $employee->uuid }}" data-name="{{ $employee->full_name }}">
                                            Grant Access
                                        </button>
                                    @else
                                        <span class="badge bg-secondary">Not Available</span>
                                    @endif
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="{{ route('employees.show', $employee->uuid) }}" class="btn btn-sm btn-info" title="View">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <circle cx="12" cy="12" r="2" />
                                            <path d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('employees.edit', $employee->uuid) }}" class="btn btn-sm btn-primary" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M9 7h-3a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2v-3" />
                                            <path d="M9 15h3l8.5 -8.5a1.5 1.5 0 0 0 -3 -3l-8.5 8.5v3" />
                                        </svg>
                                    </a>
                                    @if($employee->user)
                                    <button class="btn btn-sm btn-danger revoke-access" data-uuid="{{ $employee->uuid }}" data-name="{{ $employee->full_name }}" title="Revoke Access">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <line x1="18" y1="6" x2="6" y2="18" />
                                            <line x1="6" y1="6" x2="18" y2="18" />
                                        </svg>
                                    </button>
                                    @endif
                                    <form action="{{ route('employees.destroy', $employee->uuid) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete {{ $employee->full_name }}?')">
                                        @csrf
                                        @method('DELETE')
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
                        @empty
                        <tr>
                            <td colspan="12" class="text-center py-4">
                                <div class="empty">
                                    <div class="empty-header">No employees found</div>
                                    <p class="empty-title">Try adjusting your search or filter to find what you're looking for.</p>
                                    <div class="empty-action">
                                        <a href="{{ route('employees.create') }}" class="btn btn-primary">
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
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer d-flex align-items-center">
                <p class="m-0 text-secondary">
                    Showing <span>{{ $employees->firstItem() ?? 0 }}</span> to <span>{{ $employees->lastItem() ?? 0 }}</span> of <span>{{ $employees->total() }}</span> entries
                </p>
                <ul class="pagination m-0 ms-auto">
                    {{ $employees->links() }}
                </ul>
            </div>
        </div>
    </div>
</div>

{{-- Add to employees/index.blade.php after the main content --}}
@if(session('import_result'))
<div class="modal modal-blur fade show" id="importResultModal" tabindex="-1" role="dialog" style="display: block;">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Import Results') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="location.reload()"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-success">
                    <strong>{{ __('Successfully imported:') }}</strong> {{ session('import_result.success') }} employees
                </div>
                @if(session('import_result.failed') > 0)
                    <div class="alert alert-danger">
                        <strong>{{ __('Failed:') }}</strong> {{ session('import_result.failed') }} employees
                        @if(count(session('import_result.errors')) > 0)
                            <ul class="mt-2 mb-0">
                                @foreach(session('import_result.errors') as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal" onclick="location.reload()">{{ __('Close') }}</button>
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
@endif
@pushonce('page-scripts')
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
            ? `{{ __('Bulk Grant Access') }} (${checkedCount} selected)`
            : `{{ __('Bulk Grant Access') }}`;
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
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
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
                fetch('{{ route("employees.bulk-grant") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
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
@endpushonce
@endsection
