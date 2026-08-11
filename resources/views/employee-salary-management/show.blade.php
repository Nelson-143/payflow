{{-- resources/views/employee-salary/index.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Employee Salary Structure')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Salary Structure') }}: {{ $employee->full_name }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Employee Code') }}: {{ $employee->employee_code }} |
                    {{ __('Branch') }}: {{ $employee->branch->name ?? 'N/A' }}
                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <a href="{{ route('employee-salary.bulk-upload') }}" class="btn btn-outline-info me-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                        <polyline points="7 11 12 16 17 11" />
                        <line x1="12" y1="4" x2="12" y2="16" />
                    </svg>
                    {{ __('Bulk Upload') }}
                </a>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editSalaryModal">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M4 4v16h16" />
                        <path d="M20 4l-8 8l-4 -4l-8 8" />
                    </svg>
                    {{ __('Update Salary') }}
                </button>
            </div>
        </div>

        @include('partials._breadcrumbs', ['model' => $employee])
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-lg-6">
                {{-- Current Salary Structure Card --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Current Salary Structure</h3>
                        <div class="card-actions">
                            @php
                                $currentDate = $currentStructures->first()?->effective_from ?? now();
                            @endphp
                            <span class="badge bg-success">Effective from: {{ $currentDate->format('d/m/Y') }}</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-vcenter">
                                <thead>
                                    <tr>
                                        <th>Component</th>
                                        <th>Type</th>
                                        <th class="text-end">Amount (TZS)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($components as $component)
                                        @php
                                            $structure = $currentStructures[$component->id] ?? null;
                                            $amount = $structure ? $structure->amount : 0;
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="fw-bold">{{ $component->name }}</div>
                                                @if($component->code)
                                                    <div class="text-muted small">{{ $component->code }}</div>
                                                @endif
                                            </td>
                                            <td>
                                                @if($component->component_type == 'basic')
                                                    <span class="badge bg-primary">Basic</span>
                                                @elseif($component->component_type == 'allowance')
                                                    <span class="badge bg-success">Allowance</span>
                                                @elseif($component->component_type == 'deduction')
                                                    <span class="badge bg-danger">Deduction</span>
                                                @else
                                                    <span class="badge bg-secondary">Other</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                @if($amount > 0)
                                                    <strong>{{ number_format($amount, 2) }}</strong>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <td colspan="2" class="fw-bold">Basic Salary</td>
                                        <td class="text-end fw-bold">{{ number_format($basicSalary, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" class="fw-bold">Total Allowances</td>
                                        <td class="text-end fw-bold text-success">+ {{ number_format($grossSalary - $basicSalary, 2) }}</td>
                                    </tr>
                                    <tr class="table-primary">
                                        <td colspan="2" class="fw-bold">Gross Salary</td>
                                        <td class="text-end fw-bold">{{ number_format($grossSalary, 2) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                {{-- Salary Summary Card --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Salary Summary</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card bg-primary-lt">
                                    <div class="card-body text-center">
                                        <div class="text-muted">Basic Salary</div>
                                        <div class="h2 mb-0">{{ number_format($basicSalary, 2) }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card bg-success-lt">
                                    <div class="card-body text-center">
                                        <div class="text-muted">Gross Salary</div>
                                        <div class="h2 mb-0">{{ number_format($grossSalary, 2) }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="alert alert-info">
                                <strong>Tax Information:</strong><br>
                                Taxable Income: {{ number_format($grossSalary, 2) }}<br>
                                <small>Note: Deductions will be applied during payroll run based on configured payroll items</small>
                            </div>
                        </div>
                    </div>
                </div>


               {{-- Salary History Card --}}
<div class="card mt-3">
    <div class="card-header">
        <h3 class="card-title">Salary History</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-vcenter table-sm">
                <thead>
                    <tr>
                        <th>Effective From</th>
                        <th>Effective To</th>
                        <th class="text-end">Basic Salary</th>
                        <th class="text-end">Gross Salary</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($history as $record)
                        @php
                            // Since we're grouping by effective date, we need to get all records for this period
                            $periodRecords = $history->filter(function($item) use ($record) {
                                return $item->effective_from == $record->effective_from &&
                                       $item->effective_to == $record->effective_to;
                            });

                            $recordBasic = $periodRecords->first(function($item) {
                                return $item->salaryComponent && $item->salaryComponent->component_type === 'basic';
                            });

                            $recordGross = $periodRecords->sum(function($item) {
                                if ($item->salaryComponent && $item->salaryComponent->is_part_of_gross) {
                                    return $item->custom_value;
                                }
                                return 0;
                            });
                        @endphp
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($record->effective_from)->format('d/m/Y') }}</td>
                            <td>{{ $record->effective_to ? \Carbon\Carbon::parse($record->effective_to)->format('d/m/Y') : 'Current' }}</td>
                            <td class="text-end">{{ number_format($recordBasic->custom_value ?? 0, 2) }}</td>
                            <td class="text-end">{{ number_format($recordGross, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">No salary history found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $history->links() }}
    </div>
</div>
            </div>
        </div>
    </div>
</div>

{{-- Edit Salary Modal --}}
<div class="modal modal-blur fade" id="editSalaryModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Salary Structure for {{ $employee->full_name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('employee-salary.update-individual', $employee->uuid) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required">Effective Date</label>
                        <input type="date" class="form-control" name="effective_from" value="{{ now()->format('Y-m-d') }}" required>
                        <small class="form-hint">New salary structure will be effective from this date</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Salary Components</label>
                        <div class="table-responsive">
                            <table class="table table-vcenter">
                                <thead>
                                    <tr>
                                        <th>Component</th>
                                        <th>Type</th>
                                        <th class="text-end">Amount (TZS)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($components as $component)
                                        @php
                                            $currentValue = $currentStructures[$component->id]->amount ?? 0;
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="fw-bold">{{ $component->name }}</div>
                                                @if($component->code)
                                                    <div class="text-muted small">{{ $component->code }}</div>
                                                @endif
                                            </td>
                                            <td>
                                                @if($component->component_type == 'basic')
                                                    <span class="badge bg-primary">Basic</span>
                                                @elseif($component->component_type == 'allowance')
                                                    <span class="badge bg-success">Allowance</span>
                                                @elseif($component->component_type == 'deduction')
                                                    <span class="badge bg-danger">Deduction</span>
                                                @else
                                                    <span class="badge bg-secondary">Other</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <input type="hidden" name="components[{{ $loop->index }}][salary_component_id]" value="{{ $component->id }}">
                                                <input type="number"
                                                       class="form-control form-control-sm text-end"
                                                       name="components[{{ $loop->index }}][component_id]"
                                                       value="{{ old("components.{$loop->index}.amount", $currentValue) }}"
                                                       step="1000"
                                                       style="width: 150px; text-align: right;">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="alert alert-info mt-3">
                            <strong>Note:</strong> All amounts are fixed TZS values. Enter the exact amount for each component.
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary ms-auto">Update Salary Structure</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
