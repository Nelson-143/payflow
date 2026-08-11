{{-- resources/views/employee-shifts/all.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Employee Shift Schedule')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Employee Shift Schedule') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('View and manage employee shift assignments') }}
                </div>
            </div>
        </div>

        @include('partials._breadcrumbs')
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Employee Shifts</h3>
            </div>

            <div class="card-body border-bottom py-3">
                <div class="d-flex">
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
                    <div class="ms-auto text-secondary">
                        Search:
                        <div class="ms-2 d-inline-block">
                            <input type="text" id="search" class="form-control form-control-sm" placeholder="Search employees..." value="{{ request('search') }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered card-table table-vcenter text-nowrap datatable">
                    <thead class="thead-light">
                         <tr class="table-light">
                            <th class="text-center w-1">#</th>
                            <th>Employee</th>
                            <th>Branch</th>
                            <th>Current Shift</th>
                            <th>Shift Timing</th>
                            <th>Effective Period</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                         </thead>
                    <tbody>
                        @forelse($employees as $employee)
                          <tr>
                            <td class="text-center">{{ $loop->iteration }} </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-2 bg-primary-lt">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="7" r="4" />
                                            <path d="M5.5 21v-2a4 4 0 0 1 4 -4h5a4 4 0 0 1 4 4v2" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $employee->full_name }}</div>
                                        <div class="text-muted small">{{ $employee->employee_code }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $employee->branch->name ?? 'N/A' }}</td>
                            <td>
                                @if($employee->activeShift)
                                    <span class="fw-bold">{{ $employee->activeShift->shift->name }}</span>
                                @else
                                    <span class="badge bg-secondary">No Shift</span>
                                @endif
                            </td>
                            <td>
                                @if($employee->activeShift)
                                    {{ \Carbon\Carbon::parse($employee->activeShift->shift->start_time)->format('H:i') }} -
                                    {{ \Carbon\Carbon::parse($employee->activeShift->shift->end_time)->format('H:i') }}
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if($employee->activeShift)
                                    {{ $employee->activeShift->effective_from->format('d/m/Y') }} -
                                    {{ $employee->activeShift->effective_to ? $employee->activeShift->effective_to->format('d/m/Y') : 'Current' }}
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if($employee->activeShift)
                                    <span class="badge bg-success">Assigned</span>
                                @else
                                    <span class="badge bg-secondary">Not Assigned</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('employee-shifts.index', $employee->uuid) }}" class="btn btn-sm btn-info" title="View Schedule">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="2" />
                                        <path d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7" />
                                    </svg>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <div class="empty">
                                    <div class="empty-header">No employees found</div>
                                    <p class="empty-title">Try adjusting your search or filter</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer d-flex align-items-center">
                <p class="m-0 text-secondary d-none d-sm-block">
                    Showing <span>{{ $employees->firstItem() }}</span> to <span>{{ $employees->lastItem() }}</span> of <span>{{ $employees->total() }}</span> entries
                </p>
                <ul class="pagination m-0 ms-auto">
                    {{ $employees->links() }}
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('page-scripts')
<script>
    function loadTable() {
        const perPage = document.getElementById('perPage').value;
        const search = document.getElementById('search').value;

        let url = `{{ route('employee-shifts.all') }}?perPage=${perPage}&search=${search}`;

        window.location.href = url;
    }

    document.getElementById('perPage').addEventListener('change', loadTable);
    document.getElementById('search').addEventListener('keyup', function(e) {
        if (e.key === 'Enter') loadTable();
    });
</script>
@endpush
