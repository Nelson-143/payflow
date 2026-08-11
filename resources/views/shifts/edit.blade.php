{{-- resources/views/shifts/edit.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Edit Shift')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Edit Shift') }}: {{ $shift->name }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Update shift configuration') }}
                </div>
            </div>
        </div>

        @include('partials._breadcrumbs', ['model' => $shift])
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <form action="{{ route('shifts.update', $shift->uuid) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Basic Information Card --}}
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Basic Information</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Shift Name</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                           name="name" value="{{ old('name', $shift->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Shift Code</label>
                                    <input type="text" class="form-control @error('code') is-invalid @enderror"
                                           name="code" value="{{ old('code', $shift->code) }}">
                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror"
                                              name="description" rows="2">{{ old('description', $shift->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Shift Timing Card --}}
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Shift Timing</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label required">Start Time</label>
                                    <input type="time" class="form-control @error('start_time') is-invalid @enderror"
                                           name="start_time" value="{{ old('start_time', \Carbon\Carbon::parse($shift->start_time)->format('H:i')) }}" required>
                                    @error('start_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label required">End Time</label>
                                    <input type="time" class="form-control @error('end_time') is-invalid @enderror"
                                           name="end_time" value="{{ old('end_time', \Carbon\Carbon::parse($shift->end_time)->format('H:i')) }}" required>
                                    @error('end_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label required">Shift Type</label>
                                    <select class="form-select @error('shift_type') is-invalid @enderror" name="shift_type" required id="shift_type">
                                        <option value="fixed" {{ old('shift_type', $shift->shift_type) == 'fixed' ? 'selected' : '' }}>Fixed Shift</option>
                                        <option value="rotating" {{ old('shift_type', $shift->shift_type) == 'rotating' ? 'selected' : '' }}>Rotating Shift</option>
                                        <option value="flexible" {{ old('shift_type', $shift->shift_type) == 'flexible' ? 'selected' : '' }}>Flexible Shift</option>
                                    </select>
                                    @error('shift_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Break Start</label>
                                    <input type="time" class="form-control @error('break_start') is-invalid @enderror"
                                           name="break_start" value="{{ old('break_start', $shift->break_start ? \Carbon\Carbon::parse($shift->break_start)->format('H:i') : '') }}">
                                    @error('break_start')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Break End</label>
                                    <input type="time" class="form-control @error('break_end') is-invalid @enderror"
                                           name="break_end" value="{{ old('break_end', $shift->break_end ? \Carbon\Carbon::parse($shift->break_end)->format('H:i') : '') }}">
                                    @error('break_end')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Grace Periods Card --}}
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Grace Periods</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Late Arrival Grace (minutes)</label>
                                    <input type="number" class="form-control @error('grace_minutes_late') is-invalid @enderror"
                                           name="grace_minutes_late" value="{{ old('grace_minutes_late', $shift->grace_minutes_late) }}" min="0" max="120">
                                    @error('grace_minutes_late')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Early Departure Grace (minutes)</label>
                                    <input type="number" class="form-control @error('grace_minutes_early_departure') is-invalid @enderror"
                                           name="grace_minutes_early_departure" value="{{ old('grace_minutes_early_departure', $shift->grace_minutes_early_departure) }}" min="0" max="120">
                                    @error('grace_minutes_early_departure')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Overtime Rules Card --}}
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Overtime Rules</h3>
                        </div>
                        <div class="card-body">
                            @php
                                $overtimeRules = $shift->overtime_rules ?? ['regular_hours' => 8, 'multiplier' => 1.5];
                            @endphp
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Regular Hours</label>
                                    <input type="number" class="form-control" id="regular_hours" value="{{ $overtimeRules['regular_hours'] ?? 8 }}" step="0.5">
                                    <input type="hidden" name="overtime_rules[regular_hours]" id="regular_hours_input" value="{{ $overtimeRules['regular_hours'] ?? 8 }}">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Overtime Multiplier</label>
                                    <select class="form-select" id="overtime_multiplier">
                                        <option value="1.5" {{ ($overtimeRules['multiplier'] ?? 1.5) == 1.5 ? 'selected' : '' }}>1.5x (Time and a half)</option>
                                        <option value="2.0" {{ ($overtimeRules['multiplier'] ?? 1.5) == 2.0 ? 'selected' : '' }}>2.0x (Double time)</option>
                                        <option value="2.5" {{ ($overtimeRules['multiplier'] ?? 1.5) == 2.5 ? 'selected' : '' }}>2.5x</option>
                                        <option value="3.0" {{ ($overtimeRules['multiplier'] ?? 1.5) == 3.0 ? 'selected' : '' }}>3.0x</option>
                                    </select>
                                    <input type="hidden" name="overtime_rules[multiplier]" id="overtime_multiplier_input" value="{{ $overtimeRules['multiplier'] ?? 1.5 }}">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch mt-4">
                                        <input class="form-check-input" type="checkbox" id="enable_overtime"
                                               {{ isset($overtimeRules['regular_hours']) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="enable_overtime">Enable Overtime Rules</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Night Shift Differential Card --}}
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Night Shift Differential</h3>
                        </div>
                        <div class="card-body">
                            @php
                                $nightDiff = $shift->night_shift_differential ?? [];
                            @endphp
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="enable_night_diff" name="night_shift_differential[enabled]" value="1"
                                       {{ isset($nightDiff['enabled']) && $nightDiff['enabled'] ? 'checked' : '' }}>
                                <label class="form-check-label" for="enable_night_diff">Enable Night Shift Differential</label>
                            </div>

                            <div id="nightDiffFields" style="display: {{ isset($nightDiff['enabled']) && $nightDiff['enabled'] ? 'block' : 'none' }};">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Night Shift Start</label>
                                        <input type="time" class="form-control" name="night_shift_differential[start_time]"
                                               value="{{ $nightDiff['start_time'] ?? '22:00' }}">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Night Shift End</label>
                                        <input type="time" class="form-control" name="night_shift_differential[end_time]"
                                               value="{{ $nightDiff['end_time'] ?? '06:00' }}">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Differential Multiplier</label>
                                        <input type="number" class="form-control" name="night_shift_differential[multiplier]"
                                               step="0.1" min="1.0" max="2.0" value="{{ $nightDiff['multiplier'] ?? 1.2 }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Settings Card --}}
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Settings</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_default" id="is_default" value="1"
                                               {{ old('is_default', $shift->is_default) ? 'checked' : '' }}
                                               @if($hasDefault && !$shift->is_default) disabled @endif>
                                        <label class="form-check-label" for="is_default">
                                            {{ __('Set as Default Shift') }}
                                        </label>
                                    </div>
                                    @if($hasDefault && !$shift->is_default)
                                        <small class="form-hint text-warning">A default shift already exists. Only one default shift is allowed.</small>
                                    @endif
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                                               {{ old('is_active', $shift->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            {{ __('Active') }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-footer text-end">
                            <a href="{{ route('shifts.index') }}" class="btn btn-outline-warning me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Shift</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('page-scripts')
<script>
    const shiftType = document.getElementById('shift_type');
    const shiftTypeHint = document.getElementById('shiftTypeHint');

    shiftType.addEventListener('change', function() {
        if (this.value === 'fixed') {
            shiftTypeHint.innerHTML = 'Fixed: Regular schedule with fixed start/end times';
        } else if (this.value === 'rotating') {
            shiftTypeHint.innerHTML = 'Rotating: Employees rotate through different shifts on a pattern';
        } else if (this.value === 'flexible') {
            shiftTypeHint.innerHTML = 'Flexible: Employees can choose start time but must work required hours';
        }
    });

    const enableOvertime = document.getElementById('enable_overtime');
    const regularHours = document.getElementById('regular_hours');
    const overtimeMultiplier = document.getElementById('overtime_multiplier');
    const regularHoursInput = document.getElementById('regular_hours_input');
    const overtimeMultiplierInput = document.getElementById('overtime_multiplier_input');

    function updateOvertimeInputs() {
        if (enableOvertime.checked) {
            regularHoursInput.value = regularHours.value;
            overtimeMultiplierInput.value = overtimeMultiplier.value;
        } else {
            regularHoursInput.value = null;
            overtimeMultiplierInput.value = null;
        }
    }

    enableOvertime.addEventListener('change', updateOvertimeInputs);
    regularHours.addEventListener('change', updateOvertimeInputs);
    overtimeMultiplier.addEventListener('change', updateOvertimeInputs);
    updateOvertimeInputs();

    const enableNightDiff = document.getElementById('enable_night_diff');
    const nightDiffFields = document.getElementById('nightDiffFields');

    enableNightDiff.addEventListener('change', function() {
        nightDiffFields.style.display = this.checked ? 'block' : 'none';
    });
</script>
@endpush
