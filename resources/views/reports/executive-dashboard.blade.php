{{-- resources/views/reports/executive-dashboard.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Executive Dashboard')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Executive Dashboard') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Strategic business insights and KPIs') }}
                </div>
            </div>
        </div>

        @include('partials._breadcrumbs')
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        {{-- Year-over-Year Comparison --}}
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Year-over-Year Comparison</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 text-center">
                                <div class="text-muted">{{ $data['year_over_year']['previous_year'] }} Total</div>
                                <div class="h2">{{ number_format($data['year_over_year']['previous_total'], 2) }}</div>
                            </div>
                            <div class="col-md-6 text-center">
                                <div class="text-muted">{{ $data['year_over_year']['current_year'] }} Total</div>
                                <div class="h2">{{ number_format($data['year_over_year']['current_total'], 2) }}</div>
                                <div class="text-{{ $data['year_over_year']['growth_percentage'] >= 0 ? 'success' : 'danger' }}">
                                    {{ $data['year_over_year']['growth_percentage'] >= 0 ? '↑' : '↓' }}
                                    {{ abs($data['year_over_year']['growth_percentage']) }}% growth
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Monthly Payroll Trends Chart --}}
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Monthly Payroll Trends ({{ date('Y') }})</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="payrollTrendChart" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Department Cost Analysis --}}
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Department Cost Analysis</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-vcenter">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Department</th>
                                        <th class="text-end">Employee Count</th>
                                        <th class="text-end">Total Gross</th>
                                        <th class="text-end">Total Net</th>
                                        <th class="text-end">Average per Employee</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($data['department_costs'] as $dept)
                                        <tr class="table-light">
                                            <td>{{ $dept->department }}</td>
                                            <td class="text-end">{{ number_format($dept->employee_count) }}</td>
                                            <td class="text-end">{{ number_format($dept->total_gross, 2) }}</td>
                                            <td class="text-end">{{ number_format($dept->total_net, 2) }}</td>
                                            <td class="text-end">{{ number_format($dept->total_gross / max($dept->employee_count, 1), 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">No department costs found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Top Employees --}}
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Top Earning Employees ({{ date('Y') }})</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-vcenter">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Employee</th>
                                        <th class="text-end">Total Earnings</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($data['top_earning_employees'] as $employee)
                                        <tr class="table-light">
                                            <td>{{ $employee['employee_name'] }}</td>
                                            <td class="text-end">{{ number_format($employee['total_earnings'], 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-muted py-4">No earnings data found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Top Deducted Employees ({{ date('Y') }})</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-vcenter">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Employee</th>
                                        <th class="text-end">Total Deductions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($data['top_deducted_employees'] as $employee)
                                        <tr class="table-light">
                                            <td>{{ $employee['employee_name'] }}</td>
                                            <td class="text-end">{{ number_format($employee['total_deductions'], 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-muted py-4">No deduction data found.</td>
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

@push('page-scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Monthly Payroll Trends Chart
    const monthlyData = @json($data['monthly_payroll']);
    const months = Object.values(monthlyData).map(m => m.month);
    const grossData = Object.values(monthlyData).map(m => m.gross);
    const netData = Object.values(monthlyData).map(m => m.net);
    const deductionData = Object.values(monthlyData).map(m => m.deductions);

    new Chart(document.getElementById('payrollTrendChart'), {
        type: 'line',
        data: {
            labels: months,
            datasets: [
                {
                    label: 'Gross Salary',
                    data: grossData,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.3,
                    fill: true
                },
                {
                    label: 'Net Pay',
                    data: netData,
                    borderColor: '#22c55e',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    tension: 0.3,
                    fill: true
                },
                {
                    label: 'Deductions',
                    data: deductionData,
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    tension: 0.3,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `${context.dataset.label}: ${new Intl.NumberFormat('en-US').format(context.raw)}`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    ticks: {
                        callback: function(value) {
                            return new Intl.NumberFormat('en-US').format(value);
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection
