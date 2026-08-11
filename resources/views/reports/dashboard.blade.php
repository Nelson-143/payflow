{{-- resources/views/reports/dashboard.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Reports Dashboard')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Reports Dashboard') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Generate and export any report you need') }}
                </div>
            </div>
        </div>

        @include('partials._breadcrumbs')
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        {{-- Executive Summary Cards --}}
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Executive Summary</h3>
                        <div class="card-actions">
                            <a href="{{ route('reports.executive-dashboard') }}" class="btn btn-sm btn-outline-primary">
                                <i class="ti ti-chart-pie"></i> View Full Dashboard
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card bg-primary-lt">
                                    <div class="card-body text-center">
                                        <div class="text-muted">Total Year Payroll</div>
                                        <div class="h2 mb-0">{{ number_format($executiveSummary['year_over_year']['current_total'], 0) }}</div>
                                        <div class="small text-{{ $executiveSummary['year_over_year']['growth_percentage'] >= 0 ? 'success' : 'danger' }}">
                                            {{ $executiveSummary['year_over_year']['growth_percentage'] >= 0 ? '↑' : '↓' }}
                                            {{ abs($executiveSummary['year_over_year']['growth_percentage']) }}% vs last year
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success-lt">
                                    <div class="card-body text-center">
                                        <div class="text-muted">Total Employees</div>
                                        <div class="h2 mb-0">{{ $widgets['employee']['total_employees'] }}</div>
                                        <div class="small text-success">+{{ $widgets['employee']['new_this_month'] }} this month</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning-lt">
                                    <div class="card-body text-center">
                                        <div class="text-muted">Attendance Rate</div>
                                        <div class="h2 mb-0">{{ $widgets['attendance']['avg_attendance_rate'] }}%</div>
                                        <div class="small text-warning">{{ $widgets['attendance']['total_late_arrivals'] }} late arrivals</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info-lt">
                                    <div class="card-body text-center">
                                        <div class="text-muted">Active Loans</div>
                                        <div class="h2 mb-0">{{ $widgets['loan']['active_loans'] }}</div>
                                        <div class="small text-info">{{ number_format($widgets['loan']['total_outstanding'], 0) }} outstanding</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Reports Grid --}}
        <div class="row mb-4">
            <div class="col-md-12">
                <h3 class="mb-3">Quick Reports</h3>
                <div class="row g-3">
                    @foreach($reportCatalog as $report)
                    <div class="col-md-3">
                        <a href="{{ route($report['route']) }}" class="card card-sm text-decoration-none h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <span class="{{ $report['color'] }} text-white avatar rounded">
                                            @switch($report['key'])
                                                @case('employee')
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/></svg>
                                                    @break
                                                @case('attendance')
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M11 14l2 2l4 -4"/><path d="M4 5h16"/><path d="M4 9h16"/><path d="M4 5v14h16v-14"/></svg>
                                                    @break
                                                @case('payroll')
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3"/><path d="M20 12v4h-4a2 2 0 0 1 0 -4h4"/></svg>
                                                    @break
                                                @case('leave')
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12h12l1 -12"/><path d="M9 7v-3h6v3"/></svg>
                                                    @break
                                                @case('loan')
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M3 5m0 3a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3z"/><path d="M3 10h18"/><path d="M7 15h.01"/><path d="M11 15h2"/></svg>
                                                    @break
                                                @case('deduction')
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19l16 0"/><path d="M7 16v-8"/><path d="M12 16v-12"/><path d="M17 16v-6"/></svg>
                                                    @break
                                                @case('contribution')
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a9 9 0 1 0 9 9"/><path d="M12 3v9h9"/><path d="M12 12l5.5 5.5"/></svg>
                                                    @break
                                                @case('employer-cost')
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21v-14l8 -4v18"/><path d="M19 21v-10l-6 -4"/><path d="M9 9v.01"/><path d="M9 13v.01"/><path d="M9 17v.01"/></svg>
                                                    @break
                                                @default
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h6v6h-6z"/><path d="M14 4h6v6h-6z"/><path d="M4 14h6v6h-6z"/><path d="M14 14h6v6h-6z"/></svg>
                                            @endswitch
                                        </span>
                                    </div>
                                    <div>
                                        <div class="h3 mb-0">{{ $report['title'] }}</div>
                                        <div class="text-muted">{{ $report['description'] }}</div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Saved Reports --}}
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Saved Reports</h3>
                        <div class="card-actions">
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#saveReportModal">
                                <i class="ti ti-device-floppy"></i> Save Current Report
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($favoriteReports->count() > 0)
                            <div class="list-group">
                                @foreach($favoriteReports as $report)
                                <div class="list-group-item">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <i class="ti ti-file-text ti-md text-primary"></i>
                                        </div>
                                        <div class="col">
                                            <div class="fw-bold">{{ $report->name }}</div>
                                            <div class="text-muted small">
                                                {{ ucfirst($report->category) }} Report • Last generated {{ $report->updated_at->diffForHumans() }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <button class="btn btn-sm btn-info" onclick="loadReport('{{ $report->uuid }}')">
                                                <i class="ti ti-eye"></i> Load
                                            </button>
                                            <button class="btn btn-sm btn-danger" onclick="deleteReport('{{ $report->uuid }}')">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty">
                                <div class="empty-header">No saved reports</div>
                                <p class="empty-title">Save your favorite reports for quick access</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Reports History --}}
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Reports History</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-vcenter">
                                <thead>
                                    <tr class="table-light">
                                        <th>Report Name</th>
                                        <th>Type</th>
                                        <th>Records</th>
                                        <th>Generated</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentReports as $report)
                                        <tr class="table-light">
                                            <td>{{ $report->name }}</td>
                                            <td>{{ ucfirst(str_replace('_', ' ', $report->type)) }}</td>
                                            <td>{{ number_format($report->record_count) }}</td>
                                            <td>{{ $report->generated_at->format('d/m/Y H:i') }}</td>
                                            <td>
                                            <a href="{{ route('reports.download', $report->uuid) }}" class="btn btn-sm btn-primary">
                                                <i class="ti ti-download"></i> Download
                                            </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">No recent reports found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Save Report Modal --}}
<div class="modal modal-blur fade" id="saveReportModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Save Report Template</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="saveReportForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required">Report Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select class="form-select" name="category">
                            @foreach(collect($reportCatalog)->pluck('category')->unique()->values() as $category)
                                <option value="{{ \Illuminate\Support\Str::slug($category, '_') }}">{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_favorite" value="1">
                            <label class="form-check-label">Add to Favorites</label>
                        </div>
                    </div>
                    <input type="hidden" name="type" id="report_type">
                    <input type="hidden" name="config" id="report_config">
                    <input type="hidden" name="filters" id="report_filters">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary ms-auto">Save Report</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function loadReport(uuid) {
        fetch(`/reports/template/${uuid}`)
            .then(response => response.json())
            .then(data => {
                // Load the report with saved parameters
                window.location.href = `/reports/${data.type}?` + new URLSearchParams(data.filters).toString();
            });
    }

    function deleteReport(uuid) {
        if (confirm('Are you sure you want to delete this saved report?')) {
            fetch(`/reports/template/${uuid}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }
    }
</script>
@endsection
