{{-- resources/views/salary-breakdown/index.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Salary Breakdown')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Salary Breakdown') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('View complete salary breakdown for all employees') }}
                </div>
            </div>
        </div>

        @include('partials._breadcrumbs')
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        {{-- Filters Card --}}
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Filters</h3>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('salary-breakdown.index') }}" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Effective Date</label>
                        <input type="date" class="form-control" name="payroll_date" value="{{ $payrollDate->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Search Employee</label>
                        <input type="text" class="form-control" name="search" placeholder="Name or Code" value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Branch</label>
                        <select class="form-select" name="branch_id">
                            <option value="">All Branches</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Department</label>
                        <select class="form-select" name="department_id">
                            <option value="">All Departments</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Summary Statistics Cards --}}
        <div class="row row-deck row-cards mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Total Employees</div>
                        </div>
                        <div class="h1 mb-2">{{ $summaryTotals['employee_count'] }}</div>
                        <div class="d-flex mb-2">
                            <div>Active employees</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Total Gross Salary</div>
                        </div>
                        <div class="h1 mb-2">{{ number_format($summaryTotals['gross_salary'], 0) }}</div>
                        <div class="d-flex mb-2">
                            <div>Monthly gross payroll</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Total Deductions</div>
                        </div>
                        <div class="h1 mb-2">{{ number_format($summaryTotals['total_deductions'], 0) }}</div>
                        <div class="d-flex mb-2">
                            <div>PAYE, NSSF, Loans, etc.</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Total Net Pay</div>
                        </div>
                        <div class="h1 mb-2">{{ number_format($summaryTotals['net_salary'], 0) }}</div>
                        <div class="d-flex mb-2">
                            <div>Take home pay</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Component Summary Row --}}
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Salary Components</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                     <tr>
                                        <th>Component</th>
                                        <th class="text-end">Total (TZS)</th>
                                     </tr>
                                </thead>
                                <tbody>
                                    @foreach($componentTotals as $component)
                                     <tr>
                                        <td>{{ $component['name'] }}</td>
                                        <td class="text-end">{{ number_format($component['total'], 2) }}</td>
                                     </tr>
                                    @endforeach
                                    <tr class="table-primary">
                                        <td class="fw-bold">Gross Salary Total</td>
                                        <td class="text-end fw-bold">{{ number_format($summaryTotals['gross_salary'], 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Deductions</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                     <tr>
                                        <th>Deduction</th>
                                        <th class="text-end">Total (TZS)</th>
                                     </tr>
                                </thead>
                                <tbody>
                                    @forelse($deductionTotals as $deduction)
                                     <tr>
                                        <td>{{ $deduction['name'] }}</td>
                                        <td class="text-end">{{ number_format($deduction['total'], 2) }}</td>
                                     </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-muted">No deductions configured</td>
                                        </tr>
                                    @endforelse
                                    <tr class="table-danger">
                                        <td class="fw-bold">Total Deductions</td>
                                        <td class="text-end fw-bold">{{ number_format($summaryTotals['total_deductions'], 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Employer Contributions</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                     <tr>
                                        <th>Contribution</th>
                                        <th class="text-end">Total (TZS)</th>
                                     </tr>
                                </thead>
                                <tbody>
                                    @forelse($contributionTotals as $contribution)
                                     <tr>
                                        <td>{{ $contribution['name'] }}</td>
                                        <td class="text-end">{{ number_format($contribution['total'], 2) }}</td>
                                     </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-muted">No contributions configured</td>
                                        </tr>
                                    @endforelse
                                    <tr class="table-info">
                                        <td class="fw-bold">Total Employer Cost</td>
                                        <td class="text-end fw-bold">{{ number_format($summaryTotals['total_employer_cost'], 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Employee Salary Breakdown Table --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Employee Salary Breakdown</h3>
                <div class="card-actions">
                    <button type="button" class="btn btn-outline-info btn-sm" onclick="window.print()">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M17 17h2a2 2 0 0 0 2 -2v-4a2 2 0 0 0 -2 -2h-14a2 2 0 0 0 -2 2v4a2 2 0 0 0 2 2h2" />
                            <path d="M17 9v-4a2 2 0 0 0 -2 -2h-6a2 2 0 0 0 -2 2v4" />
                            <rect x="7" y="13" width="10" height="8" rx="2" />
                        </svg>
                        Print
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-vcenter table-striped">
                        <thead class="thead-light">
                             <tr>
                                <th class="text-center">#</th>
                                <th>Employee</th>
                                <th>Branch</th>
                                <th>Department</th>
                                @foreach($salaryComponents as $component)
                                    <th class="text-end">{{ $component->name }}</th>
                                @endforeach
                                <th class="text-end bg-primary-lt">Gross Salary</th>
                                @foreach($deductions as $deduction)
                                    <th class="text-end bg-danger-lt">{{ $deduction->name }}</th>
                                @endforeach
                                <th class="text-end bg-danger-lt">Total Deductions</th>
                                <th class="text-end bg-success-lt">Net Pay</th>
                                <th class="text-center">Details</th>
                             </tr>
                        </thead>
                        <tbody>
                            @forelse($employees as $employee)
                                @php
                                    $breakdown = $payrollData[$employee->id] ?? null;
                                @endphp
                                @if($breakdown)
                                 <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>
                                        <div>
                                            <div class="fw-bold">{{ $breakdown['employee_name'] }}</div>
                                            <div class="text-muted small">{{ $breakdown['employee_code'] }}</div>
                                        </div>
                                    </td>
                                    <td>{{ $breakdown['branch'] }}</td>
                                    <td>{{ $breakdown['department'] }}</td>
                                    @foreach($salaryComponents as $component)
                                        @php
                                            $compValue = collect($breakdown['earnings']['components'])->firstWhere('code', $component->code);
                                        @endphp
                                        <td class="text-end">{{ number_format($compValue['amount'] ?? 0, 2) }}</td>
                                    @endforeach
                                    <td class="text-end fw-bold bg-primary-lt">{{ number_format($breakdown['gross_salary'], 2) }}</td>
                                    @foreach($deductions as $deduction)
                                        @php
                                            $dedValue = collect($breakdown['deductions']['items'])->firstWhere('code', $deduction->code);
                                        @endphp
                                        <td class="text-end text-danger">{{ number_format($dedValue['amount'] ?? 0, 2) }}</td>
                                    @endforeach
                                    <td class="text-end fw-bold bg-danger-lt">{{ number_format($breakdown['total_deductions'], 2) }}</td>
                                    <td class="text-end fw-bold bg-success-lt">{{ number_format($breakdown['net_salary'], 2) }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('salary-breakdown.index', array_merge(request()->query(), ['view_employee' => $employee->id])) }}" class="btn btn-sm btn-info">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="2" />
                                                <path d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7" />
                                            </svg>
                                            View
                                        </a>
                                    </td>
                                 </tr>
                                @endif
                            @empty
                                 <tr>
                                    <td colspan="100%" class="text-center py-4">
                                        <div class="empty">
                                            <div class="empty-header">No employees found</div>
                                            <p class="empty-title">Try adjusting your search filters</p>
                                        </div>
                                    </td>
                                 </tr>
                            @endforelse
                        </tbody>
                        @if(count($employees) > 0)
                        <tfoot class="table-light">
                             <tr>
                                <td colspan="4" class="fw-bold text-end">Totals:</td>
                                @foreach($salaryComponents as $component)
                                    <td class="text-end fw-bold">{{ number_format($componentTotals[$component->code]['total'] ?? 0, 2) }}</td>
                                @endforeach
                                <td class="text-end fw-bold">{{ number_format($summaryTotals['gross_salary'], 2) }}</td>
                                @foreach($deductions as $deduction)
                                    <td class="text-end fw-bold">{{ number_format($deductionTotals[$deduction->code]['total'] ?? 0, 2) }}</td>
                                @endforeach
                                <td class="text-end fw-bold">{{ number_format($summaryTotals['total_deductions'], 2) }}</td>
                                <td class="text-end fw-bold">{{ number_format($summaryTotals['net_salary'], 2) }}</td>
                                <td></td>
                             </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        {{-- Detailed View Modal for Selected Employee --}}
        @if($selectedEmployee && $selectedEmployeePayroll)
        <div class="modal modal-blur fade show" id="employeeDetailModal" tabindex="-1" role="dialog" style="display: block;">
            <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Salary Breakdown: {{ $selectedEmployee->full_name }} ({{ $selectedEmployee->employee_code }})</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="window.location.href='{{ route('salary-breakdown.index', request()->except('view_employee')) }}'"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Salary Components</h3>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-sm">
                                            <thead>
                                                 <tr>
                                                    <th>Component</th>
                                                    <th class="text-end">Amount (TZS)</th>
                                                 </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($selectedEmployeePayroll['earnings']['components'] as $component)
                                                 <tr>
                                                    <td>{{ $component['name'] }}</td>
                                                    <td class="text-end">{{ number_format($component['amount'], 2) }}</td>
                                                 </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="2" class="text-center text-muted">No salary components configured</td>
                                                    </tr>
                                                @endforelse
                                                <tr class="table-primary">
                                                    <td class="fw-bold">Gross Salary</td>
                                                    <td class="text-end fw-bold">{{ number_format($selectedEmployeePayroll['gross_salary'], 2) }}</td>
                                                 </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Deductions</h3>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-sm">
                                            <thead>
                                                 <tr>
                                                    <th>Deduction</th>
                                                    <th class="text-end">Amount (TZS)</th>
                                                 </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($selectedEmployeePayroll['deductions']['items'] as $deduction)
                                                 <tr>
                                                    <td>{{ $deduction['name'] }}</td>
                                                    <td class="text-end text-danger">{{ number_format($deduction['amount'], 2) }}</td>
                                                 </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="2" class="text-center text-muted">No deductions applied</td>
                                                    </tr>
                                                @endforelse
                                                <tr class="table-danger">
                                                    <td class="fw-bold">Total Deductions</td>
                                                    <td class="text-end fw-bold">{{ number_format($selectedEmployeePayroll['total_deductions'], 2) }}</td>
                                                 </tr>
                                                 <tr class="table-success">
                                                    <td class="fw-bold">Net Pay (Take Home)</td>
                                                    <td class="text-end fw-bold">{{ number_format($selectedEmployeePayroll['net_salary'], 2) }}</td>
                                                 </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Employer Contributions</h3>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-sm">
                                            <thead>
                                                  <tr>
                                                    <th>Contribution</th>
                                                    <th class="text-end">Amount (TZS)</th>
                                                  </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($selectedEmployeePayroll['employer_contributions']['items'] as $contribution)
                                                 <tr>
                                                    <td>{{ $contribution['name'] }}</td>
                                                    <td class="text-end text-info">{{ number_format($contribution['amount'], 2) }}</td>
                                                 </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="2" class="text-center text-muted">No employer contributions configured</td>
                                                    </tr>
                                                @endforelse
                                                <tr class="table-info">
                                                    <td class="fw-bold">Total Employer Cost</td>
                                                    <td class="text-end fw-bold">{{ number_format($selectedEmployeePayroll['total_employer_cost'], 2) }}</td>
                                                 </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" onclick="window.location.href='{{ route('salary-breakdown.index', request()->except('view_employee')) }}'">Close</button>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('page-scripts')
<style media="print">
    @page { size: A4 landscape; margin: 0.5cm; }
    .page-header, .card-header .card-actions, .btn, form, .toast-container, .navbar, .sidebar, .modal {
        display: none !important;
    }
    .card { break-inside: avoid; page-break-inside: avoid; }
    body { background: white; padding: 0; margin: 0; }
    .container-xl { max-width: 100%; padding: 0; margin: 0; }
</style>

<script>
    // Auto-close modal on backdrop click
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('employeeDetailModal');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    window.location.href = '{{ route("salary-breakdown.index", request()->except("view_employee")) }}';
                }
            });
        }
    });
</script>
@endpush
