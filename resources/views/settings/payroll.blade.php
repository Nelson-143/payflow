{{-- resources/views/settings/payroll.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Payroll Settings')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Payroll Settings') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Configure how payroll is processed for your organization') }}
                </div>
            </div>
        </div>
        @include('partials._breadcrumbs')
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        {{-- ✅ Grid wrapper: Sidebar + Main Content --}}
        <div class="row">

            {{-- ✅ Sidebar (3/12) --}}
            <div class="col-lg-3">
                @include('profile.component.menu')
            </div>

            {{-- ✅ Main Content (9/12) --}}
            <div class="col-lg-9">
                @include('partials.session')

                {{-- Payroll Mode Selection Card --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title d-flex align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M17 5v14a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2z" />
                                <line x1="7" y1="20" x2="17" y2="20" />
                                <line x1="7" y1="4" x2="17" y2="4" />
                                <line x1="7" y1="8" x2="17" y2="8" />
                                <line x1="7" y1="12" x2="17" y2="12" />
                                <line x1="7" y1="16" x2="17" y2="16" />
                            </svg>
                            Payroll Processing Mode
                        </h3>
                    </div>
                    <div class="card-body">

                        {{-- Current Mode Badge --}}
                        <div class="alert alert-info d-flex align-items-center" role="alert">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <circle cx="12" cy="12" r="9" />
                                <line x1="12" y1="8" x2="12" y2="12" />
                                <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>
                            <div>
                                <strong>Current Mode:</strong>
                                @if($account->payroll_mode == 'manual')
                                    <span class="badge bg-primary ms-2">Manual Only</span>
                                @elseif($account->payroll_mode == 'auto')
                                    <span class="badge bg-success ms-2">Auto-Pilot</span>
                                @elseif($account->payroll_mode == 'hybrid')
                                    <span class="badge bg-warning text-dark ms-2">Hybrid</span>
                                @endif
                            </div>
                        </div>

                        <form action="{{ route('settings.payroll.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            {{-- Mode Selection Cards --}}
                            <div class="row g-4">

                                {{-- Manual Mode --}}
                                <div class="col-md-4">
                                    <label class="card card-sm card-selectable h-100 cursor-pointer {{ $account->payroll_mode == 'manual' ? 'card-selected border-primary' : '' }}">
                                        <input class="form-check-input d-none" type="radio" name="payroll_mode" value="manual" id="mode_manual" {{ $account->payroll_mode == 'manual' ? 'checked' : '' }}>
                                        <div class="card-body">
                                            <div class="d-flex align-items-center mb-2">
                                                <span class="avatar avatar-sm bg-primary-lt me-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                                        <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                                        <path d="M16 5l3 3" />
                                                    </svg>
                                                </span>
                                                <span class="fw-bold">Manual Only</span>
                                            </div>
                                            <p class="text-muted small mb-3">
                                                HR clicks "Run Payroll" button. Full control over each step. Best for companies with irregular payroll cycles.
                                            </p>
                                            <div class="d-flex gap-1 flex-wrap">
                                                <span class="badge bg-secondary-lt text-secondary">Manual Trigger</span>
                                                <span class="badge bg-secondary-lt text-secondary">Full Control</span>
                                            </div>
                                        </div>
                                    </label>
                                </div>

                                {{-- Auto-Pilot Mode --}}
                                <div class="col-md-4">
                                    <label class="card card-sm card-selectable h-100 cursor-pointer {{ $account->payroll_mode == 'auto' ? 'card-selected border-success' : '' }}">
                                        <input class="form-check-input d-none" type="radio" name="payroll_mode" value="auto" id="mode_auto" {{ $account->payroll_mode == 'auto' ? 'checked' : '' }}>
                                        <div class="card-body">
                                            <div class="d-flex align-items-center mb-2">
                                                <span class="avatar avatar-sm bg-success-lt me-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                                        <path d="M12 7v5l3 3" />
                                                    </svg>
                                                </span>
                                                <span class="fw-bold">Auto-Pilot</span>
                                            </div>
                                            <p class="text-muted small mb-3">
                                                System runs automatically on scheduled date. Best for stable companies with regular, predictable payroll.
                                            </p>
                                            <div class="d-flex gap-1 flex-wrap">
                                                <span class="badge bg-success-lt text-success">Automatic</span>
                                                <span class="badge bg-success-lt text-success">Schedule Based</span>
                                            </div>
                                        </div>
                                    </label>
                                </div>

                                {{-- Hybrid Mode --}}
                                <div class="col-md-4">
                                    <label class="card card-sm card-selectable h-100 cursor-pointer {{ $account->payroll_mode == 'hybrid' ? 'card-selected border-warning' : '' }}">
                                        <input class="form-check-input d-none" type="radio" name="payroll_mode" value="hybrid" id="mode_hybrid" {{ $account->payroll_mode == 'hybrid' ? 'checked' : '' }}>
                                        <div class="card-body">
                                            <div class="d-flex align-items-center mb-2">
                                                <span class="avatar avatar-sm bg-warning-lt me-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5" />
                                                        <path d="M12 12l8 -4.5" />
                                                        <path d="M12 12l0 9" />
                                                        <path d="M12 12l-8 -4.5" />
                                                        <path d="M12 7.5l-4 2.25" />
                                                    </svg>
                                                </span>
                                                <span class="fw-bold">Hybrid <span class="text-muted fw-normal">(Recommended)</span></span>
                                            </div>
                                            <p class="text-muted small mb-3">
                                                System pre-calculates draft, HR reviews and approves. Best balance of automation and human oversight.
                                            </p>
                                            <div class="d-flex gap-1 flex-wrap">
                                                <span class="badge bg-warning-lt text-warning">Draft + Review</span>
                                                <span class="badge bg-warning-lt text-warning">Auto-Reminders</span>
                                            </div>
                                        </div>
                                    </label>
                                </div>

                            </div>

                            {{-- Auto-Pilot Settings Panel --}}
                            <div class="mt-4" id="autoSettings" style="display: {{ in_array($account->payroll_mode, ['auto', 'hybrid']) ? 'block' : 'none' }};">
                                <div class="card card-bordered border-success">
                                    <div class="card-header bg-success-lt">
                                        <h4 class="card-title text-success d-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <circle cx="12" cy="12" r="9" />
                                                <polyline points="12 7 12 12 15 15" />
                                            </svg>
                                            Auto-Pilot Settings
                                        </h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label required">Run Day of Month</label>
                                                <select class="form-select" name="auto_payroll_day">
                                                    @for($i = 1; $i <= 28; $i++)
                                                        <option value="{{ $i }}" {{ ($account->auto_payroll_day ?? 25) == $i ? 'selected' : '' }}>
                                                            {{ $i }}{{ $i == 1 ? 'st' : ($i == 2 ? 'nd' : ($i == 3 ? 'rd' : 'th')) }} of each month
                                                        </option>
                                                    @endfor
                                                </select>
                                                <small class="form-hint text-muted">When should payroll automatically run?</small>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label required">Run Time</label>
                                                <input type="time" class="form-control" name="auto_payroll_time"
                                                       value="{{ $account->auto_payroll_time ?? '00:00' }}" step="60">
                                                <small class="form-hint text-muted">Time of day to run payroll (24hr format)</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Hybrid Mode Settings Panel --}}
                            <div class="mt-4" id="hybridSettings" style="display: {{ $account->payroll_mode == 'hybrid' ? 'block' : 'none' }};">
                                <div class="card card-bordered border-warning">
                                    <div class="card-header bg-warning-lt">
                                        <h4 class="card-title text-warning d-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                                                <rect x="9" y="3" width="6" height="4" rx="2" />
                                                <path d="M9 14l2 2l4 -4" />
                                            </svg>
                                            Hybrid Mode Settings
                                        </h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label required">Review Deadline (Days)</label>
                                                <input type="number" class="form-control" name="payroll_review_deadline_days"
                                                       value="{{ $account->payroll_review_deadline_days ?? 3 }}" min="1" max="10">
                                                <small class="form-hint text-muted">Days allowed for HR to review before auto-approval</small>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <div class="form-check form-switch mt-4">
                                                    <input class="form-check-input" type="checkbox" name="auto_approve_payroll"
                                                           id="auto_approve" value="1" {{ ($account->auto_approve_payroll ?? false) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="auto_approve">
                                                        <strong>Auto-Approve After Deadline</strong>
                                                    </label>
                                                </div>
                                                <small class="form-hint text-muted">If unchecked, payroll remains in draft until manually approved</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Warning Alert --}}
                            <div class="alert alert-warning mt-4 d-flex align-items-center" id="modeWarning" style="display: none;" role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 9v4" />
                                    <path d="M12 17h.01" />
                                    <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9-9 9-9-1.8-9-9 1.8-9 9-9z" />
                                </svg>
                                <div>
                                    <strong>Switching modes will affect how payroll is processed.</strong><br>
                                    Existing payroll records will remain, but future payroll runs will follow the selected mode.
                                </div>
                            </div>

                            {{-- Form Actions --}}
                            <div class="card-footer bg-transparent border-top-0 px-0 pb-0">
                                <button type="submit" class="btn btn-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 12l14 0" />
                                        <path d="M12 5l7 7l-7 7" />
                                    </svg>
                                    Save Settings
                                </button>
                                <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
                            </div>

                        </form>
                    </div>
                </div>

                {{-- Payroll Mode Comparison Table --}}
                <div class="card mt-4">
                    <div class="card-header">
                        <h3 class="card-title d-flex align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M3 3v18h18" />
                                <path d="M20 18v3" />
                                <path d="M16 16v5" />
                                <path d="M12 13v8" />
                                <path d="M8 16v5" />
                                <path d="M3 11c6 0 5 -5 9 -5s3 5 9 5" />
                            </svg>
                            Payroll Mode Comparison
                        </h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-vcenter table-bordered table-striped mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="w-50">Feature</th>
                                        <th class="text-center w-16">
                                            <span class="badge bg-primary-lt text-primary">Manual</span>
                                        </th>
                                        <th class="text-center w-16">
                                            <span class="badge bg-success-lt text-success">Auto-Pilot</span>
                                        </th>
                                        <th class="text-center w-16">
                                            <span class="badge bg-warning-lt text-warning">Hybrid</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="fw-medium">HR Intervention Required</td>
                                        <td class="text-center"><span class="badge bg-secondary-lt text-secondary">High</span></td>
                                        <td class="text-center"><span class="badge bg-secondary-lt text-secondary">Low</span></td>
                                        <td class="text-center"><span class="badge bg-warning-lt text-warning">Medium</span></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium">Auto-Calculation</td>
                                        <td class="text-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-danger" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="9" y1="9" x2="15" y2="15"/><line x1="15" y1="9" x2="9" y2="15"/></svg>
                                        </td>
                                        <td class="text-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5l10 -10"/></svg>
                                        </td>
                                        <td class="text-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5l10 -10"/></svg>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium">Review Before Finalizing</td>
                                        <td class="text-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5l10 -10"/></svg>
                                        </td>
                                        <td class="text-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-danger" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="9" y1="9" x2="15" y2="15"/><line x1="15" y1="9" x2="9" y2="15"/></svg>
                                        </td>
                                        <td class="text-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5l10 -10"/></svg>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium">Auto-Reminders</td>
                                        <td class="text-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-danger" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="9" y1="9" x2="15" y2="15"/><line x1="15" y1="9" x2="9" y2="15"/></svg>
                                        </td>
                                        <td class="text-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-danger" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="9" y1="9" x2="15" y2="15"/><line x1="15" y1="9" x2="9" y2="15"/></svg>
                                        </td>
                                        <td class="text-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5l10 -10"/></svg>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium">Schedule-Based Execution</td>
                                        <td class="text-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-danger" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="9" y1="9" x2="15" y2="15"/><line x1="15" y1="9" x2="9" y2="15"/></svg>
                                        </td>
                                        <td class="text-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5l10 -10"/></svg>
                                        </td>
                                        <td class="text-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5l10 -10"/></svg>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium">Manual Adjustments Allowed</td>
                                        <td class="text-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5l10 -10"/></svg>
                                        </td>
                                        <td class="text-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5l10 -10"/></svg>
                                        </td>
                                        <td class="text-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5l10 -10"/></svg>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div> {{-- END col-lg-9 --}}
        </div> {{-- END row --}}
    </div>
</div>
@endsection

@push('page-scripts')
{{-- Optional: Add custom CSS for selectable cards --}}
@pushonce('page-styles')
<style>
    .card-selectable {
        transition: all 0.2s ease;
        cursor: pointer;
        border: 2px solid transparent;
    }
    .card-selectable:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .card-selectable input:checked + .card-body {
        border-color: var(--tblr-primary);
    }
    .cursor-pointer {
        cursor: pointer;
    }
</style>
@endpushonce

<script>
    // Show/hide settings based on selected payroll mode
    const modeManual = document.getElementById('mode_manual');
    const modeAuto = document.getElementById('mode_auto');
    const modeHybrid = document.getElementById('mode_hybrid');
    const autoSettings = document.getElementById('autoSettings');
    const hybridSettings = document.getElementById('hybridSettings');
    const modeWarning = document.getElementById('modeWarning');

    function updateSettingsVisibility() {
        // Show auto settings for auto/hybrid modes
        if (modeAuto?.checked || modeHybrid?.checked) {
            autoSettings.style.display = 'block';
        } else {
            autoSettings.style.display = 'none';
        }

        // Show hybrid settings only for hybrid mode
        if (modeHybrid?.checked) {
            hybridSettings.style.display = 'block';
        } else {
            hybridSettings.style.display = 'none';
        }

        // Show warning when mode changes
        if (modeWarning) {
            modeWarning.style.display = 'block';
        }
    }

    // Attach event listeners safely
    [modeManual, modeAuto, modeHybrid].forEach(radio => {
        radio?.addEventListener('change', updateSettingsVisibility);
    });

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', updateSettingsVisibility);
</script>
@endpush
