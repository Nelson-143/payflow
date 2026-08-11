{{-- resources/views/payroll/create.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Run Payroll')

@push('page-styles')
<style>
    .accordion-chevron {
        transition: transform .2s ease;
    }
    .accordion-chevron.open {
        transform: rotate(180deg);
    }
    .accordion-body {
        display: none;
    }
    .accordion-body.open {
        display: block;
    }
    .accordion-trigger {
        width: 100%;
        background: none;
        border: none;
        padding: 1rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        text-align: left;
    }
    .accordion-trigger:hover {
        background: var(--tblr-bg-surface-secondary, #f8fafc);
    }
    .payroll-card {
        border-radius: 8px;
        overflow: hidden;
    }
    .payroll-card .section-divider {
        border-top: 1px solid var(--tblr-border-color, #e6e7e9);
    }
    .emp-badge {
        font-size: 11px;
        font-weight: 600;
        background: #e8f0fe;
        color: #206bc4;
        border-radius: 20px;
        padding: 2px 10px;
        margin-left: 8px;
    }
    .check-badge {
        font-size: 11px;
        font-weight: 500;
        background: #f1f3f5;
        color: #868e96;
        border: 1px solid #dee2e6;
        border-radius: 20px;
        padding: 1px 9px;
        margin-left: 8px;
        transition: all .2s;
    }
    .check-badge.complete {
        background: #d3f9d8;
        color: #2f9e44;
        border-color: #b2f2bb;
    }
    .optional-tag {
        font-size: 11px;
        background: #f1f3f5;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 1px 7px;
        margin-left: 8px;
        color: #868e96;
        font-weight: 400;
    }
    #batchEmployeeTable tbody tr:hover {
        background: #f8fafc;
    }
    .section-label {
        font-size: 13px;
        color: #626976;
        font-weight: 500;
    }
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    .spinner-inline {
        display: inline-block;
        width: 13px;
        height: 13px;
        border: 2px solid currentColor;
        border-top-color: transparent;
        border-radius: 50%;
        animation: spin .7s linear infinite;
        vertical-align: -2px;
        margin-right: 6px;
    }
</style>
@endpush

@section('content')

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <p class="text-muted mb-0" style="font-size:12px; text-transform:uppercase; letter-spacing:.4px; font-weight:600;">Payroll</p>
                <h2 class="page-title mb-0">Run payroll</h2>
            </div>
        </div>
        @include('partials._breadcrumbs')
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-xl-5">

                <form action="{{ route('payroll.store') }}" method="POST" id="payrollForm">
                    @csrf

                    {{-- ── Main card ── --}}
                    <div class="card payroll-card mb-3">

                        {{-- Payroll month ── --}}
                        <div class="px-4 py-3 section-divider">
                            <label class="form-label required mb-1" style="font-size:12px; text-transform:uppercase; letter-spacing:.3px; color:#868e96; font-weight:600;">Payroll month</label>
                            <input type="month"
                                   class="form-control @error('payroll_month') is-invalid @enderror"
                                   name="payroll_month"
                                   id="payroll_month"
                                   value="{{ old('payroll_month', now()->format('Y-m')) }}"
                                   style="max-width:200px;"
                                   required>
                            @error('payroll_month')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Payroll cycle ── --}}
                        <div class="px-4 py-3 section-divider">
                            <label class="form-label required mb-1" style="font-size:12px; text-transform:uppercase; letter-spacing:.3px; color:#868e96; font-weight:600;">Payroll cycle</label>
                            <select class="form-select" id="payroll_cycle" style="max-width:220px;">
                                <option value="monthly">Monthly</option>
                                <option value="weekly">Weekly</option>
                                <option value="biweekly">Every 2 weeks</option>
                                <option value="semimonthly">Twice a month</option>
                                <option value="custom">Custom dates</option>
                            </select>
                            <div class="form-hint">This controls the pay period. You can run several periods inside the same month.</div>
                        </div>

                        {{-- Payroll type ── --}}
                        <div class="px-4 py-3 section-divider">
                            <label class="form-label required mb-1" style="font-size:12px; text-transform:uppercase; letter-spacing:.3px; color:#868e96; font-weight:600;">Payroll type</label>
                            <select class="form-select @error('payroll_type') is-invalid @enderror" name="payroll_type" id="payroll_type" style="max-width:240px;" required>
                                <option value="regular" {{ old('payroll_type', 'regular') === 'regular' ? 'selected' : '' }}>Regular payroll</option>
                                <option value="off_cycle" {{ old('payroll_type') === 'off_cycle' ? 'selected' : '' }}>Off-cycle individual payroll</option>
                                <option value="final_settlement" {{ old('payroll_type') === 'final_settlement' ? 'selected' : '' }}>Final settlement</option>
                            </select>
                            @error('payroll_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-hint">Use final settlement when an employee leaves before the next normal payroll.</div>
                            <div id="payroll_reason_wrap" class="mt-3" style="display:none;">
                                <label class="form-label mb-1" style="font-size:12px; color:#868e96;">Reason / note</label>
                                <textarea class="form-control @error('payroll_reason') is-invalid @enderror" name="payroll_reason" rows="2" placeholder="Example: Final pay after resignation on 15 Jun">{{ old('payroll_reason') }}</textarea>
                                @error('payroll_reason')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Payment date ── --}}
                        <div class="px-4 py-3 section-divider">
                            <label class="form-label required mb-1" style="font-size:12px; text-transform:uppercase; letter-spacing:.3px; color:#868e96; font-weight:600;">Payment date</label>
                            <input type="date"
                                   class="form-control @error('payment_date') is-invalid @enderror"
                                   name="payment_date"
                                   value="{{ old('payment_date', now()->endOfMonth()->format('Y-m-d')) }}"
                                   style="max-width:200px;"
                                   required>
                            @error('payment_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- ── Pay period (accordion) ── --}}
                        <div class="section-divider">
                            <button type="button" class="accordion-trigger" onclick="toggleAccordion('cycleBody', 'cycleChevron')" aria-expanded="false" aria-controls="cycleBody">
                                <span class="section-label">
                                    Pay period
                                    <span class="optional-tag">required</span>
                                </span>
                                <svg id="cycleChevron" class="accordion-chevron" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#868e96" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="6 9 12 15 18 9"/>
                                </svg>
                            </button>
                            <div id="cycleBody" class="accordion-body px-4 pb-3">
                                <p class="text-muted mb-2" style="font-size:12px;">Use the cycle selector above, or choose custom dates for a special run.</p>
                                <div class="row g-3">
                                    <div class="col-6">
                                        <label class="form-label mb-1" style="font-size:12px; color:#868e96;">Start date</label>
                                        <input type="date"
                                               class="form-control @error('period_start') is-invalid @enderror"
                                               name="period_start"
                                               id="period_start"
                                               value="{{ old('period_start') }}">
                                        @error('period_start')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label mb-1" style="font-size:12px; color:#868e96;">End date</label>
                                        <input type="date"
                                               class="form-control @error('period_end') is-invalid @enderror"
                                               name="period_end"
                                               id="period_end"
                                               value="{{ old('period_end') }}">
                                        @error('period_end')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ── Employees (accordion) ── --}}
                        <div class="section-divider">
                            <button type="button" class="accordion-trigger" onclick="toggleAccordion('batchBody', 'batchChevron')" aria-expanded="false" aria-controls="batchBody">
                                <span class="section-label">
                                    Employees
                                    <span class="emp-badge" id="selectedCount">{{ $employees }} selected</span>
                                </span>
                                <svg id="batchChevron" class="accordion-chevron" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#868e96" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="6 9 12 15 18 9"/>
                                </svg>
                            </button>
                            <div id="batchBody" class="accordion-body px-4 pb-3">

                                {{-- Filters --}}
                                <div class="row g-2 mb-3">
                                    <div class="col-4">
                                        <select class="form-select form-select-sm batch-filter" name="branch_id" id="branchFilter">
                                            <option value="">All branches</option>
                                            @foreach($branches as $branch)
                                                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-4">
                                        <select class="form-select form-select-sm batch-filter" name="department_id" id="departmentFilter">
                                            <option value="">All departments</option>
                                            @foreach($departments as $department)
                                                <option value="{{ $department->id }}">{{ $department->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-4">
                                        <select class="form-select form-select-sm batch-filter" name="position_id" id="positionFilter">
                                            <option value="">All positions</option>
                                            @foreach($positions as $position)
                                                <option value="{{ $position->id }}">{{ $position->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                {{-- Employee table --}}
                                <div class="table-responsive border rounded" style="max-height:260px; overflow-y:auto;">
                                    <table class="table table-sm table-vcenter mb-0" id="batchEmployeeTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="w-1"></th>
                                                <th style="font-size:11px;">Employee</th>
                                                <th style="font-size:11px;">Department</th>
                                                <th class="text-center" style="font-size:11px;">Skip</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($employeeList as $employee)
                                                <tr data-branch="{{ $employee->branch_id }}"
                                                    data-department="{{ $employee->department_id }}"
                                                    data-position="{{ $employee->position_id }}">
                                                    <td>
                                                        <input class="form-check-input employee-include"
                                                               type="checkbox"
                                                               name="employee_ids[]"
                                                               value="{{ $employee->id }}"
                                                               {{ $employee->employment_status === 'active' ? 'checked' : '' }}>
                                                    </td>
                                                    <td>
                                                        <div class="fw-medium" style="font-size:13px;">{{ $employee->full_name }}</div>
                                                        <div class="text-muted" style="font-size:11px;">
                                                            {{ $employee->employee_code }}
                                                            @if($employee->employment_status === 'terminated')
                                                                <span class="badge bg-secondary-lt ms-1">Terminated</span>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td style="font-size:13px; color:#626976;">{{ $employee->department?->name ?? '—' }}</td>
                                                    <td class="text-center">
                                                        <input class="form-check-input employee-exclude"
                                                               type="checkbox"
                                                               name="excluded_employee_ids[]"
                                                               value="{{ $employee->id }}">
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                {{-- Select / clear --}}
                                <div class="d-flex gap-2 mt-2">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" id="selectVisible" style="font-size:11px;">Select all visible</button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" id="clearVisible" style="font-size:11px;">Clear all visible</button>
                                </div>
                            </div>
                        </div>

                        {{-- ── Pre-run checklist (accordion) ── --}}
                        <div class="section-divider">
                            <button type="button" class="accordion-trigger" onclick="toggleAccordion('checkBody', 'checkChevron')" aria-expanded="false" aria-controls="checkBody">
                                <span class="section-label">
                                    Pre-run checklist
                                    <span class="check-badge" id="checkBadge">0 / 4</span>
                                </span>
                                <svg id="checkChevron" class="accordion-chevron" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#868e96" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="6 9 12 15 18 9"/>
                                </svg>
                            </button>
                            <div id="checkBody" class="accordion-body px-4 pb-3">
                                @php
                                $checks = [
                                    ['Attendance records are up to date',         'ti-calendar-check'],
                                    ['Leave requests have been approved',          'ti-beach'],
                                    ['All employees have valid salary structures', 'ti-building-bank'],
                                    ['Loan and advance deductions are verified',   'ti-receipt'],
                                ];
                                @endphp
                                @foreach($checks as $i => $check)
                                <label class="d-flex align-items-center gap-2 py-2 checklist-row {{ $i < count($checks)-1 ? 'border-bottom' : '' }}"
                                       style="cursor:pointer; font-size:13px; margin:0;">
                                    <input type="checkbox"
                                           class="form-check-input mt-0 checklist-item"
                                           style="flex-shrink:0;"
                                           id="check_{{ $i }}">
                                    <i class="ti {{ $check[1] }} text-muted" style="font-size:15px; flex-shrink:0;" aria-hidden="true"></i>
                                    <span>{{ $check[0] }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                    </div>{{-- /card --}}

                    {{-- ── Actions ── --}}
                    <div class="d-flex align-items-center gap-2">
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polygon points="5 3 19 12 5 21 5 3"/>
                            </svg>
                            Run payroll
                        </button>
                        <a href="{{ route('payroll.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <!-- Payroll processing overlay -->
<div id="payroll-overlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.98); z-index:9999; flex-direction:column; align-items:center; justify-content:center; gap:16px;">
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <lord-icon
        src="https://cdn.lordicon.com/qhviklyi.json"
        trigger="loop"
        colors="primary:#ffffff,secondary:#ff922b"
        style="width:120px;height:120px">
    </lord-icon>
    <div style="text-align:center;">
        <p style="font-size:18px; font-weight:600; margin:0; color:#ffffff;">Processing payroll</p>
        <p style="font-size:14px; color:#ff922b; margin:4px 0 0;">Please don't close this tab<span class="dots"><span>.</span><span>.</span><span>.</span></span></p>
    </div>
    <div style="width:240px; height:4px; background:#2f2f2f; border-radius:99px; overflow:hidden;">
        <div id="payroll-progress-bar" style="height:100%; width:0%; background:#ff922b; border-radius:99px; transition:width 0.4s ease;"></div>
    </div>
    <p id="payroll-step-label" style="font-size:12px; color:#ffffff; margin:0;">Initializing...</p>
</div>

<style>
    .dots span {
        animation: dotblink 1.4s infinite both;
        color: #ff922b;
    }
    .dots span:nth-child(2) { animation-delay: .2s; }
    .dots span:nth-child(3) { animation-delay: .4s; }
    @keyframes dotblink {
        0%, 80%, 100% { opacity: 0; }
        40% { opacity: 1; }
    }
</style>
</div>

@endsection

@push('page-scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Accordion ──────────────────────────────────────────────
    window.toggleAccordion = function (bodyId, chevronId) {
        const body   = document.getElementById(bodyId);
        const chev   = document.getElementById(chevronId);
        const isOpen = body.classList.contains('open');

        body.classList.toggle('open', !isOpen);
        chev.classList.toggle('open', !isOpen);

        const btn = chev.closest('.accordion-trigger');
        if (btn) btn.setAttribute('aria-expanded', String(!isOpen));
    };

    // ── Custom period auto-fill ────────────────────────────────
    const monthInput = document.getElementById('payroll_month');
    const cycleInput = document.getElementById('payroll_cycle');
    const typeInput = document.getElementById('payroll_type');
    const reasonWrap = document.getElementById('payroll_reason_wrap');
    const startInput = document.getElementById('period_start');
    const endInput   = document.getElementById('period_end');
    const paymentInput = document.querySelector('input[name="payment_date"]');

    monthInput.addEventListener('change', function () {
        fillPeriodDates(this.value, cycleInput.value);
    });

    cycleInput.addEventListener('change', function () {
        fillPeriodDates(monthInput.value, this.value);
        if (this.value === 'custom') {
            const body = document.getElementById('cycleBody');
            const chev = document.getElementById('cycleChevron');
            body.classList.add('open');
            chev.classList.add('open');
        }
    });

    typeInput.addEventListener('change', function () {
        updatePayrollTypeUi();
    });

    function updatePayrollTypeUi() {
        const isSpecial = typeInput.value !== 'regular';
        reasonWrap.style.display = isSpecial ? '' : 'none';

        if (typeInput.value === 'final_settlement') {
            document.querySelectorAll('.employee-include').forEach(input => input.checked = false);
            const body = document.getElementById('batchBody');
            const chev = document.getElementById('batchChevron');
            body.classList.add('open');
            chev.classList.add('open');
        }

        updateEmpCount();
    }

    function fillPeriodDates(monthValue, cycle) {
        if (!monthValue) return;
        const [year, month] = monthValue.split('-').map(Number);
        const today = new Date();
        const monthStart = new Date(year, month - 1, 1);
        const monthEnd = new Date(year, month, 0);
        let start = new Date(monthStart);
        let end = new Date(monthEnd);

        if (cycle === 'weekly') {
            const day = today.getFullYear() === year && today.getMonth() === month - 1 ? today.getDate() : 1;
            const weekIndex = Math.floor((day - 1) / 7);
            start = new Date(year, month - 1, weekIndex * 7 + 1);
            end = new Date(year, month - 1, Math.min(weekIndex * 7 + 7, monthEnd.getDate()));
        } else if (cycle === 'biweekly') {
            const day = today.getFullYear() === year && today.getMonth() === month - 1 ? today.getDate() : 1;
            const periodIndex = day <= 14 ? 0 : 1;
            start = new Date(year, month - 1, periodIndex === 0 ? 1 : 15);
            end = periodIndex === 0 ? new Date(year, month - 1, 14) : monthEnd;
        } else if (cycle === 'semimonthly') {
            const day = today.getFullYear() === year && today.getMonth() === month - 1 ? today.getDate() : 1;
            start = new Date(year, month - 1, day <= 15 ? 1 : 16);
            end = day <= 15 ? new Date(year, month - 1, 15) : monthEnd;
        } else if (cycle === 'custom') {
            return;
        }

        startInput.value = formatDate(start);
        endInput.value = formatDate(end);

        if (paymentInput && (!paymentInput.value || new Date(paymentInput.value) < end)) {
            paymentInput.value = formatDate(end);
        }
    }

    function formatDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    // ── Batch filters ──────────────────────────────────────────
    document.querySelectorAll('.batch-filter').forEach(f => f.addEventListener('change', applyFilters));

    function applyFilters() {
        const branch = document.getElementById('branchFilter').value;
        const dept   = document.getElementById('departmentFilter').value;
        const pos    = document.getElementById('positionFilter').value;

        document.querySelectorAll('#batchEmployeeTable tbody tr').forEach(row => {
            const visible =
                (!branch || row.dataset.branch     === branch) &&
                (!dept   || row.dataset.department === dept)   &&
                (!pos    || row.dataset.position   === pos);

            row.style.display = visible ? '' : 'none';
            row.querySelectorAll('input').forEach(i => i.disabled = !visible);
        });

        updateEmpCount();
    }

    // ── Include / exclude mutual exclusion ────────────────────
    document.querySelectorAll('.employee-include, .employee-exclude').forEach(input => {
        input.addEventListener('change', function () {
            const val = this.value;
            if (this.classList.contains('employee-exclude') && this.checked) {
                const inc = document.querySelector(`.employee-include[value="${val}"]`);
                if (inc) inc.checked = false;
            }
            if (this.classList.contains('employee-include') && this.checked) {
                const exc = document.querySelector(`.employee-exclude[value="${val}"]`);
                if (exc) exc.checked = false;
            }
            updateEmpCount();
        });
    });

    // ── Select / clear visible ─────────────────────────────────
    document.getElementById('selectVisible').addEventListener('click', function () {
        visibleRows().forEach(row => {
            row.querySelector('.employee-include').checked = true;
            row.querySelector('.employee-exclude').checked = false;
        });
        updateEmpCount();
    });

    document.getElementById('clearVisible').addEventListener('click', function () {
        visibleRows().forEach(row => row.querySelector('.employee-include').checked = false);
        updateEmpCount();
    });

    function visibleRows() {
        return [...document.querySelectorAll('#batchEmployeeTable tbody tr')]
            .filter(row => row.style.display !== 'none');
    }

    function updateEmpCount() {
        const count = [...document.querySelectorAll('.employee-include:checked:not(:disabled)')]
            .filter(c => {
                const exc = document.querySelector(`.employee-exclude[value="${c.value}"]`);
                return !exc || !exc.checked;
            }).length;
        document.getElementById('selectedCount').textContent = count + ' selected';
    }

    // ── Checklist badge ────────────────────────────────────────
    const checkItems = document.querySelectorAll('.checklist-item');
    const checkBadge = document.getElementById('checkBadge');
    const total      = checkItems.length;

    checkItems.forEach(item => item.addEventListener('change', updateCheckBadge));

    function updateCheckBadge() {
        const done = [...checkItems].filter(c => c.checked).length;
        checkBadge.textContent = done + ' / ' + total;
        checkBadge.classList.toggle('complete', done === total);
    }

// ── Form submit ────────────────────────────────────────────
document.getElementById('payrollForm').addEventListener('submit', function (e) {
    const selectedEmployees = [...document.querySelectorAll('.employee-include:checked:not(:disabled)')]
        .filter(c => {
            const exc = document.querySelector(`.employee-exclude[value="${c.value}"]`);
            return !exc || !exc.checked;
        });

    if (selectedEmployees.length === 0) {
        e.preventDefault();
        alert('Select at least one employee to process.');
        return;
    }

    const allChecked = [...checkItems].every(c => c.checked);
    if (!allChecked) {
        const confirmed = confirm('Some checklist items are not confirmed. Continue anyway?');
        if (!confirmed) { e.preventDefault(); return; }
    }

    // Show overlay
    e.preventDefault();
    const form = this;
    const overlay  = document.getElementById('payroll-overlay');
    const bar      = document.getElementById('payroll-progress-bar');
    const stepLbl  = document.getElementById('payroll-step-label');
    const btn      = document.getElementById('submitBtn');

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-inline"></span> Processing…';
    overlay.style.display = 'flex';

    const steps = [
        { pct: 15, label: 'Validating employee records...' },
        { pct: 35, label: 'Calculating base salaries...' },
        { pct: 55, label: 'Applying deductions & allowances...' },
        { pct: 75, label: 'Processing loans & advances...' },
        { pct: 90, label: 'Finalizing payroll entries...' },
        { pct: 100, label: 'Done! Redirecting...' },
    ];

    let i = 0;
    const interval = setInterval(function () {
        if (i < steps.length) {
            bar.style.width = steps[i].pct + '%';
            stepLbl.textContent = steps[i].label;
            i++;
        } else {
            clearInterval(interval);
            form.submit();
        }
    }, 500);
});

    // ── Init ───────────────────────────────────────────────────
    fillPeriodDates(monthInput.value, cycleInput.value);
    updatePayrollTypeUi();
    applyFilters();
});
</script>
@endpush
