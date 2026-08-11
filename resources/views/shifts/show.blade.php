{{-- resources/views/shifts/show.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Shift Details')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Shift Details') }}: {{ $shift->name }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('View shift information and assigned employees') }}
                </div>
            </div>
        </div>

        @include('partials._breadcrumbs', ['model' => $shift])
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-lg-5">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Shift Information</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="text-muted">Shift Name</div>
                            <div class="fw-bold">{{ $shift->name }}</div>
                        </div>

                        @if($shift->code)
                        <div class="mb-3">
                            <div class="text-muted">Shift Code</div>
                            <div><span class="badge bg-info">{{ $shift->code }}</span></div>
                        </div>
                        @endif

                        <div class="mb-3">
                            <div class="text-muted">Shift Type</div>
                            <div>
                                @if($shift->shift_type == 'fixed')
                                    <span class="badge bg-primary">Fixed Shift</span>
                                @elseif($shift->shift_type == 'rotating')
                                    <span class="badge bg-warning">Rotating Shift</span>
                                @else
                                    <span class="badge bg-success">Flexible Shift</span>
                                @endif
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="text-muted">Timing</div>
                            <div>{{ \Carbon\Carbon::parse($shift->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($shift->end_time)->format('H:i') }}</div>
                            @if($shift->break_start && $shift->break_end)
                                <div class="text-muted small">Break: {{ \Carbon\Carbon::parse($shift->break_start)->format('H:i') }} - {{ \Carbon\Carbon::parse($shift->break_end)->format('H:i') }}</div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <div class="text-muted">Duration</div>
                            <div>{{ number_format($shift->duration, 1) }} hours</div>
                            @if($shift->break_duration)
                                <div class="text-muted small">({{ number_format($shift->break_duration, 1) }} hours break)</div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <div class="text-muted">Grace Periods</div>
                            <div>Late Arrival: {{ $shift->grace_minutes_late }} minutes</div>
                            <div>Early Departure: {{ $shift->grace_minutes_early_departure }} minutes</div>
                        </div>

                        @if($shift->description)
                        <div class="mb-3">
                            <div class="text-muted">Description</div>
                            <div>{{ $shift->description }}</div>
                        </div>
                        @endif

                        @php
                            $overtimeRules = $shift->overtime_rules ?? [];
                        @endphp
                        @if(!empty($overtimeRules))
                        <div class="mb-3">
                            <div class="text-muted">Overtime Rules</div>
                            <div>Regular Hours: {{ $overtimeRules['regular_hours'] ?? 8 }} hours</div>
                            <div>Overtime Multiplier: {{ $overtimeRules['multiplier'] ?? 1.5 }}x</div>
                        </div>
                        @endif

                        @php
                            $nightDiff = $shift->night_shift_differential ?? [];
                        @endphp
                        @if(!empty($nightDiff) && ($nightDiff['enabled'] ?? false))
                        <div class="mb-3">
                            <div class="text-muted">Night Shift Differential</div>
                            <div>Period: {{ $nightDiff['start_time'] ?? '22:00' }} - {{ $nightDiff['end_time'] ?? '06:00' }}</div>
                            <div>Multiplier: {{ $nightDiff['multiplier'] ?? 1.2 }}x</div>
                        </div>
                        @endif

                        <div class="mb-3">
                            <div class="text-muted">Status</div>
                            <div>
                                @if($shift->is_default)
                                    <span class="badge bg-primary me-1">Default Shift</span>
                                @endif
                                @if($shift->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="text-muted">Created At</div>
                            <div>{{ $shift->created_at->format('d/m/Y H:i:s') }}</div>
                        </div>

                        <div class="mb-3">
                            <div class="text-muted">Last Updated</div>
                            <div>{{ $shift->updated_at->format('d/m/Y H:i:s') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Assigned Employees</h3>
                        <div class="card-actions">
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#assignEmployeeModal">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                </svg>
                                Assign Employee
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($assignedEmployees->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-vcenter">
                                    <thead>
                                         <tr class="table-light">
                                            <th>Employee</th>
                                            <th>Effective From</th>
                                            <th>Effective To</th>
                                            <th>Rotation Pattern</th>
                                            <th>Status</th>
                                            <th class="text-center">Actions</th>
                                         </thead>
                                    <tbody>
                                        @foreach($assignedEmployees as $assignment)
                                         <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar me-2 bg-primary-lt">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                            <circle cx="12" cy="7" r="4" />
                                                            <path d="M5.5 21v-2a4 4 0 0 1 4 -4h5a4 4 0 0 1 4 4v2" />
                                                        </svg>
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold">{{ $assignment->employee->full_name }}</div>
                                                        <div class="text-muted small">{{ $assignment->employee->employee_code }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $assignment->effective_from->format('d/m/Y') }}</td>
                                            <td>{{ $assignment->effective_to ? $assignment->effective_to->format('d/m/Y') : 'Current' }}</td>
                                            <td>
                                                @if($assignment->rotation_pattern)
                                                    <span class="badge bg-info">{{ implode(' → ', $assignment->rotation_pattern) }}</span>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($assignment->is_active)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-secondary">Inactive</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-danger" onclick="removeAssignment('{{ $assignment->uuid }}')" title="Remove">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <line x1="18" y1="6" x2="6" y2="18" />
                                                        <line x1="6" y1="6" x2="18" y2="18" />
                                                    </svg>
                                                </button>
                                            </td>
                                         </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty">
                                <div class="empty-header">No employees assigned</div>
                                <p class="empty-title">Assign this shift to employees</p>
                                <div class="empty-action">
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#assignEmployeeModal">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="12" y1="5" x2="12" y2="19" />
                                            <line x1="5" y1="12" x2="19" y2="12" />
                                        </svg>
                                        Assign Employee
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Assign Employee Modal --}}
<div class="modal modal-blur fade" id="assignEmployeeModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Assign Shift to Employee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="assignShiftForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required">Employee</label>
                        <select class="form-select" name="employee_id" required>
                            <option value="">Select Employee</option>
                            @foreach(\App\Models\Employee::where('account_id', auth()->user()->account_id)->where('employment_status', 'active')->get() as $employee)
                                <option value="{{ $employee->id }}">
                                    {{ $employee->full_name }} ({{ $employee->employee_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required">Effective From</label>
                        <input type="date" class="form-control" name="effective_from" value="{{ now()->format('Y-m-d') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Effective To</label>
                        <input type="date" class="form-control" name="effective_to">
                        <small class="form-hint">Leave empty for ongoing assignment</small>
                    </div>

                    @if($shift->shift_type == 'rotating')
                    <div class="mb-3">
                        <label class="form-label">Rotation Pattern</label>
                        <div class="row">
                            <div class="col-10">
                                <input type="text" class="form-control" name="rotation_pattern_text" placeholder="e.g., Morning, Evening, Night">
                            </div>
                            <div class="col-2">
                                <button type="button" class="btn btn-outline-secondary w-100" onclick="addRotationPattern()">Add</button>
                            </div>
                        </div>
                        <div id="rotationPatternsList" class="mt-2"></div>
                        <input type="hidden" name="rotation_pattern" id="rotation_pattern">
                        <small class="form-hint">Define the rotation sequence (e.g., Morning → Evening → Night → Off)</small>
                    </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary ms-auto">Assign Shift</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('page-scripts')
<script>
    let rotationPatterns = [];

    function addRotationPattern() {
        const input = document.querySelector('input[name="rotation_pattern_text"]');
        const value = input.value.trim();
        if (value) {
            rotationPatterns.push(value);
            updateRotationList();
            input.value = '';
        }
    }

    function removeRotationPattern(index) {
        rotationPatterns.splice(index, 1);
        updateRotationList();
    }

    function updateRotationList() {
        const container = document.getElementById('rotationPatternsList');
        const hiddenInput = document.getElementById('rotation_pattern');

        if (rotationPatterns.length === 0) {
            container.innerHTML = '';
            hiddenInput.value = '';
            return;
        }

        container.innerHTML = `
            <div class="d-flex flex-wrap gap-2">
                ${rotationPatterns.map((pattern, i) => `
                    <span class="badge bg-info d-inline-flex align-items-center gap-1">
                        ${pattern}
                        <button type="button" class="btn-close btn-close-white" style="font-size: 8px;" onclick="removeRotationPattern(${i})"></button>
                    </span>
                `).join('')}
            </div>
        `;

        hiddenInput.value = JSON.stringify(rotationPatterns);
    }

    document.getElementById('assignShiftForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('{{ route("shifts.assign", $shift->uuid) }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('assignEmployeeModal')).hide();
                location.reload();
            } else {
                alert(data.message);
            }
        })
        .catch(error => {
            alert('Error assigning shift');
        });
    });

    function removeAssignment(assignmentId) {
        if (confirm('Are you sure you want to remove this employee from this shift?')) {
            fetch(`/employee-shifts/${assignmentId}`, {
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
                    location.reload();
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                alert('Error removing assignment');
            });
        }
    }
</script>
@endpush
