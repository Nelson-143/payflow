{{-- resources/views/shifts/index.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Shifts')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Work Shifts') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Configure work shifts, grace periods, and overtime rules') }}
                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <a href="{{ route('shifts.create') }}" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                    {{ __('Add Shift') }}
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
            <div class="col-sm-6 col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Total Shifts</div>
                        </div>
                        <div class="h1 mb-2">{{ $stats['total'] }}</div>
                        <div class="d-flex mb-2">
                            <div>Configured work shifts</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Active Shifts</div>
                        </div>
                        <div class="h1 mb-2">{{ $stats['active'] }}</div>
                        <div class="d-flex mb-2">
                            <div>Currently active</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Default Shift</div>
                        </div>
                        <div class="h1 mb-2">{{ $stats['default'] }}</div>
                        <div class="d-flex mb-2">
                            <div>Used when no shift assigned</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title">{{ __('Work Shifts') }}</h3>
                </div>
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
                            <input type="text" id="search" class="form-control form-control-sm" placeholder="Search shifts..." value="{{ request('search') }}">
                        </div>
                    </div>
                </div>
            </div>

            <div id="table-container">
                @include('shifts.partials.table', compact('shifts'))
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

        let url = `{{ route('shifts.index') }}?perPage=${perPage}&search=${search}`;

        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('table-container').innerHTML = data.html;
        })
        .catch(error => showToast('error', 'Error loading data'));
    }

    document.getElementById('perPage').addEventListener('change', loadTable);
    document.getElementById('search').addEventListener('keyup', e => { if (e.key === 'Enter') loadTable(); });

    function showToast(type, message) {
        alert(message); // Simple fallback
    }

    function toggleStatus(uuid, isActive) {
        if (confirm(`Are you sure you want to ${isActive ? 'deactivate' : 'activate'} this shift?`)) {
            fetch(`/shifts/${uuid}/toggle-status`, {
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
            .catch(error => showToast('error', 'Error updating status'));
        }
    }

    function deleteShift(uuid) {
        if (confirm('Are you sure you want to delete this shift? This action cannot be undone.')) {
            fetch(`/shifts/${uuid}`, {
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
            .catch(error => showToast('error', 'Error deleting shift'));
        }
    }
</script>
@endpush
