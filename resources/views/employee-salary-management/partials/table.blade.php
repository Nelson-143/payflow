{{-- resources/views/employee-salary-management/partials/table.blade.php --}}
<div class="table-responsive">
    <table class="table table-bordered table-vcenter" id="salaryTable">
        <thead class="thead-light">
            <tr>
                <th class="text-center" style="width: 5%">#</th>
                <th style="width: 12%">Employee Code</th>
                <th style="width: 15%">Employee Name</th>
                <th style="width: 10%">Branch</th>
                <th style="width: 10%">Department</th>
                @foreach($components as $component)
                    <th class="text-end" style="width: {{ 80 / count($components) }}%">
                        {{ $component->name }}
                        @if($component->code)
                            <br><small class="text-muted">{{ $component->code }}</small>
                        @endif
                    </th>
                @endforeach
                <th class="text-end" style="width: 10%">Gross Salary</th>
            </tr>
        </thead>
        <tbody id="salaryTableBody">
            @foreach($salaryData as $index => $employee)
                <tr data-employee-id="{{ $employee['employee_id'] }}">
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>
                        <a href="{{ route('employee-salary.show', $employee['uuid']) }}" class="text-primary">
                            {{ $employee['employee_code'] }}
                        </a>
                    </td>
                    <td>{{ $employee['full_name'] }}</td>
                    <td>{{ $employee['branch'] }}</td>
                    <td>{{ $employee['department'] }}</td>
                    @foreach($components as $component)
                        @php
                            $compData = $employee['components'][$component->id] ?? ['amount' => 0, 'is_part_of_gross' => false];
                        @endphp
                        <td class="text-end">
                            <span class="amount-display">{{ number_format($compData['amount'], 2) }}</span>
                            <input type="number"
                                   class="form-control form-control-sm amount-input text-end"
                                   data-component-id="{{ $component->id }}"
                                   data-is-part-of-gross="{{ $compData['is_part_of_gross'] ? 'true' : 'false' }}"
                                   value="{{ $compData['amount'] }}"
                                   step="1000"
                                   style="display: none; width: 120px; margin-left: auto;">
                        </td>
                    @endforeach
                    <td class="text-end">
                        <strong class="gross-salary">{{ number_format($employee['gross_salary'], 2) }}</strong>
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot class="table-light">
            <tr>
                <td colspan="5" class="fw-bold text-end">Totals:</td>
                @foreach($components as $component)
                    @php
                        $total = collect($salaryData)->sum(function($emp) use ($component) {
                            return $emp['components'][$component->id]['amount'] ?? 0;
                        });
                    @endphp
                    <td class="text-end fw-bold">{{ number_format($total, 2) }}</td>
                @endforeach
                <td class="text-end fw-bold" id="totalGrossDisplay">{{ number_format($stats['total_gross'], 2) }}</td>
            </tr>
            <tr>
                <td colspan="5" class="fw-bold text-end">Average:</td>
                @foreach($components as $component)
                    @php
                        $avg = $stats['total_employees'] > 0 ?
                            collect($salaryData)->avg(function($emp) use ($component) {
                                return $emp['components'][$component->id]['amount'] ?? 0;
                            }) : 0;
                    @endphp
                    <td class="text-end fw-bold">{{ number_format($avg, 2) }}</td>
                @endforeach
                <td class="text-end fw-bold" id="avgGrossDisplay">{{ number_format($stats['avg_gross'], 2) }}</td>
            </tr>
        </tfoot>
    </table>
</div>
