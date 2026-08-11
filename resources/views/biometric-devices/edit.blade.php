{{-- resources/views/biometric-devices/edit.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Edit Device')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Edit Device') }}: {{ $device->device_name }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Update biometric device configuration') }}
                </div>
            </div>
        </div>

        @include('partials._breadcrumbs', ['model' => $device])
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row"> {{-- ✅ Grid row wrapper --}}

            {{-- ✅ Sidebar: 3/12 width on large screens --}}
            <div class="col-lg-3">
                @include('profile.component.menu')
            </div>

            {{-- ✅ Main Content: 9/12 width on large screens --}}
            <div class="col-lg-9">
                @include('partials.session') {{-- Flash messages --}}

                <form action="{{ route('biometric-devices.update', $device->uuid) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Device Information</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Device Name</label>
                                    <input type="text" class="form-control @error('device_name') is-invalid @enderror"
                                           name="device_name" value="{{ old('device_name', $device->device_name) }}" required>
                                    @error('device_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Device Type</label>
                                    <select class="form-select @error('device_type') is-invalid @enderror" name="device_type" required>
                                        <option value="zkteco" {{ old('device_type', $device->device_type) == 'zkteco' ? 'selected' : '' }}>ZKTeco</option>
                                        <option value="biotime" {{ old('device_type', $device->device_type) == 'biotime' ? 'selected' : '' }}>BioTime</option>
                                        <option value="other" {{ old('device_type', $device->device_type) == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('device_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">IP Address</label>
                                    <input type="text" class="form-control @error('ip_address') is-invalid @enderror"
                                           name="ip_address" value="{{ old('ip_address', $device->ip_address) }}" required>
                                    @error('ip_address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Port</label>
                                    <input type="number" class="form-control @error('port') is-invalid @enderror"
                                           name="port" value="{{ old('port', $device->port) }}" required>
                                    @error('port')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Serial Number</label>
                                    <input type="text" class="form-control @error('serial_number') is-invalid @enderror"
                                           name="serial_number" value="{{ old('serial_number', $device->serial_number) }}">
                                    @error('serial_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Sync Frequency</label>
                                    <select class="form-select @error('sync_frequency') is-invalid @enderror" name="sync_frequency" required>
                                        <option value="manual" {{ old('sync_frequency', $device->sync_frequency) == 'manual' ? 'selected' : '' }}>Manual</option>
                                        <option value="hourly" {{ old('sync_frequency', $device->sync_frequency) == 'hourly' ? 'selected' : '' }}>Hourly</option>
                                        <option value="daily" {{ old('sync_frequency', $device->sync_frequency) == 'daily' ? 'selected' : '' }}>Daily</option>
                                    </select>
                                    @error('sync_frequency')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-check form-switch mt-3">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ $device->is_active ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                            <small class="form-hint">Inactive devices won't be able to sync attendance</small>
                        </div>
                        <div class="card-footer text-end">
                            <a href="{{ route('biometric-devices.index') }}" class="btn btn-outline-warning me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Device</button>
                        </div>
                    </div>
                </form>
            </div> {{-- ✅ END col-lg-9 --}}

        </div> {{-- ✅ END row --}}
    </div>
</div>
@endsection
