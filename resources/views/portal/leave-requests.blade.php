{{-- resources/views/portal/leave-requests.blade.php --}}
@extends('layouts.portal')
@section('title', 'Leave Requests')

@push('page-styles')
<style>
    .stat-icon-wrap {
        width: 44px; height: 44px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .balance-card-accent {
        width: 4px;
        border-radius: 4px 0 0 4px;
        position: absolute;
        left: 0; top: 0; bottom: 0;
        background: #EF9F27;
    }
    .balance-card { position: relative; overflow: hidden; }

    .badge-pending  { background: rgba(239,159,39,0.15); color: #854F0B; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; }
    .badge-approved { background: rgba(99,153,34,0.12);  color: #3B6D11; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; }
    .badge-rejected { background: rgba(226,75,74,0.12);  color: #A32D2D; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; }
    .badge-cancelled{ background: rgba(136,135,128,0.12);color: #5F5E5A; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; }

    .btn-orange         { background: #EF9F27; color: #fff; border: none; }
    .btn-orange:hover   { background: #4ba600; color: #fff; }
    .btn-outline-orange { color: #4ba600; border-color: #EF9F27; background: transparent; }
    .btn-outline-orange:hover { background: rgba(239,159,39,0.1); color: #4ba600; border-color: #4ba600; }
    .btn-outline-danger-soft { color: #A32D2D; border: 0.5px solid rgba(226,75,74,0.4); background: transparent; font-size:12px; padding:3px 10px; border-radius:6px; }
    .btn-outline-danger-soft:hover { background: rgba(226,75,74,0.08); color: #A32D2D; }

    .card { border: 0.5px solid var(--tblr-border-color, #e6e7e9); }
    .card-header { border-bottom: 0.5px solid var(--tblr-border-color, #e6e7e9); }

    .balance-progress {
        height: 4px;
        border-radius: 99px;
        background: rgba(239,159,39,0.12);
        overflow: hidden;
        margin-top: 8px;
    }
    .balance-progress-bar {
        height: 100%;
        border-radius: 99px;
        background: #EF9F27;
        transition: width 0.6s ease;
    }

    .table thead th {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--tblr-muted, #6b7280);
    }
    .table tbody tr:hover { background: rgba(239,159,39,0.03); }

    .reason-text {
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        color: var(--tblr-muted);
        font-size: 13px;
    }
</style>
@endpush

@section('content')

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle text-muted">Employee Portal</div>
                <h2 class="page-title">Leave Requests</h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <button class="btn btn-orange" data-bs-toggle="modal" data-bs-target="#leaveRequestModal">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                    </svg>
                    Request Leave
                </button>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">

        {{-- ============================================================ --}}
        {{-- LEAVE BALANCE CARDS --}}
        {{-- ============================================================ --}}
        <div class="row row-cards mb-4">
            @foreach($leaveBalances as $balance)
            @php
                $usedPct = $balance->total_days > 0 ? round(($balance->used_days / $balance->total_days) * 100) : 0;
            @endphp
            <div class="col-sm-6 col-xl-3">
                <div class="card balance-card">
                    <div class="balance-card-accent"></div>
                    <div class="card-body ps-4">
                        <div class="subheader text-muted mb-2">{{ $balance->leaveType->name }}</div>
                        <div class="d-flex align-items-baseline gap-2 mb-1">
                            <span class="h1 mb-0" style="color:#EF9F27;">{{ $balance->remaining_days }}</span>
                            <span class="text-muted small">/ {{ $balance->total_days }} days left</span>
                        </div>
                        <div class="text-muted small">{{ $balance->used_days }} days used</div>
                        <div class="balance-progress">
                            <div class="balance-progress-bar" style="width:{{ $usedPct }}%;"></div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- ============================================================ --}}
        {{-- LEAVE REQUESTS TABLE --}}
        {{-- ============================================================ --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <lord-icon src="https://cdn.lordicon.com/kydcudfv.json" trigger="hover" colors="primary:#4ba600" style="width:18px;height:18px;margin-right:6px;"></lord-icon>
                    My Leave Requests
                </h3>
                <div class="card-actions">
                    <select class="form-select form-select-sm" id="statusFilter" style="width:140px;">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-vcenter card-table" id="leaveTable">
                    <thead>
                        <tr>
                            <th>Leave Type</th>
                            <th>Period</th>
                            <th>Days</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Applied On</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leaveRequests as $leave)
                            <tr data-status="{{ $leave->status }}">
                                <td class="fw-medium">{{ $leave->leaveType->name }}</td>
                                <td class="text-muted small">
                                    {{ $leave->start_date->format('d M Y') }}<br>
                                    <span style="color:var(--tblr-muted);">to {{ $leave->end_date->format('d M Y') }}</span>
                                </td>
                                <td>
                                    <span class="fw-medium">{{ $leave->days_applied }}</span>
                                    <span class="text-muted small">days</span>
                                </td>
                                <td>
                                    <span class="reason-text" title="{{ $leave->reason }}">
                                        {{ Str::limit($leave->reason, 50) }}
                                    </span>
                                </td>
                                <td>
                                    @if($leave->status == 'pending')
                                        <span class="badge-pending">Pending</span>
                                    @elseif($leave->status == 'approved')
                                        <span class="badge-approved">Approved</span>
                                    @elseif($leave->status == 'rejected')
                                        <span class="badge-rejected">Rejected</span>
                                    @else
                                        <span class="badge-cancelled">Cancelled</span>
                                    @endif
                                </td>
                                <td class="text-muted small">{{ $leave->created_at->format('d M Y') }}</td>
                                <td class="text-end">
                                    @if($leave->status == 'pending')
                                        <button class="btn btn-outline-danger-soft"
                                                onclick="cancelLeave('{{ $leave->uuid }}')">
                                            Cancel
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="text-center py-5">
                                        <lord-icon src="https://cdn.lordicon.com/kydcudfv.json" trigger="hover" colors="primary:#d1d5db" style="width:48px;height:48px;"></lord-icon>
                                        <p class="text-muted mt-3 mb-2">No leave requests found</p>
                                        <button class="btn btn-sm btn-orange" data-bs-toggle="modal" data-bs-target="#leaveRequestModal">
                                            Submit your first request
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($leaveRequests->hasPages())
                <div class="card-footer d-flex align-items-center">
                    <p class="m-0 text-muted small">
                        Showing <strong>{{ $leaveRequests->firstItem() }}</strong> to <strong>{{ $leaveRequests->lastItem() }}</strong>
                        of <strong>{{ $leaveRequests->total() }}</strong> requests
                    </p>
                    <div class="ms-auto">
                        {{ $leaveRequests->links() }}
                    </div>
                </div>
            @endif
        </div>

    </div>{{-- /.container-xl --}}
</div>{{-- /.page-body --}}

{{-- ============================================================ --}}
{{-- LEAVE REQUEST MODAL --}}
{{-- ============================================================ --}}
<div class="modal modal-blur fade" id="leaveRequestModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header" style="border-bottom:0.5px solid var(--tblr-border-color);">
                <h5 class="modal-title">
                    <lord-icon src="https://cdn.lordicon.com/kydcudfv.json" trigger="hover" colors="primary:#4ba600" style="width:20px;height:20px;margin-right:8px;"></lord-icon>
                    Request Leave
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('portal.leave-request.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required">Leave Type</label>
                        <select class="form-select" name="leave_type_id" required id="leaveTypeSelect">
                            <option value="">Select Leave Type</option>
                            @foreach($leaveTypes as $type)
                                @php
                                    $balance = $leaveBalances->where('leave_type_id', $type->id)->first();
                                    $remaining = $balance ? $balance->remaining_days : $type->days_per_year;
                                @endphp
                                <option value="{{ $type->id }}"
                                        data-remaining="{{ $remaining }}">
                                    {{ $type->name }} ({{ $remaining }} days available)
                                </option>
                            @endforeach
                        </select>
                        <div id="leaveTypeHint" class="form-hint" style="display:none;color:#4ba600;"></div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label required">Start Date</label>
                                <input type="date" class="form-control" name="start_date" id="startDate" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label required">End Date</label>
                                <input type="date" class="form-control" name="end_date" id="endDate" required>
                            </div>
                        </div>
                    </div>
                    <div id="daysPreview" class="alert mb-3 py-2" style="display:none;background:rgba(239,159,39,0.1);border:0.5px solid rgba(239,159,39,0.3);color:#854F0B;font-size:13px;border-radius:8px;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Reason</label>
                        <textarea class="form-control" name="reason" rows="3" required placeholder="Please provide reason for leave…"></textarea>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:0.5px solid var(--tblr-border-color);">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-orange ms-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M5 12l5 5l10 -10"/>
                        </svg>
                        Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('page-scripts')
<script>
    // ── Status filter ──────────────────────────────────────────────
    document.getElementById('statusFilter')?.addEventListener('change', function () {
        const status = this.value;
        document.querySelectorAll('#leaveTable tbody tr[data-status]').forEach(function (row) {
            row.style.display = (!status || row.dataset.status === status) ? '' : 'none';
        });
    });

    // ── Cancel leave ───────────────────────────────────────────────
    function cancelLeave(uuid) {
        if (!confirm('Are you sure you want to cancel this leave request?')) return;
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route('portal.leave-request.cancel', '') }}/' + uuid;
        const csrf = document.createElement('input');
        csrf.type  = 'hidden';
        csrf.name  = '_token';
        csrf.value = '{{ csrf_token() }}';
        form.appendChild(csrf);
        document.body.appendChild(form);
        form.submit();
    }

    // ── Live day-count preview in modal ───────────────────────────
    function updateDaysPreview() {
        const start   = document.getElementById('startDate')?.value;
        const end     = document.getElementById('endDate')?.value;
        const preview = document.getElementById('daysPreview');
        if (!start || !end || !preview) return;

        const s = new Date(start);
        const e = new Date(end);
        if (e < s) { preview.style.display = 'none'; return; }

        let days = 0;
        const cur = new Date(s);
        while (cur <= e) {
            const dow = cur.getDay();
            if (dow !== 0 && dow !== 6) days++;
            cur.setDate(cur.getDate() + 1);
        }
        preview.style.display = 'block';
        preview.textContent   = days + ' working day' + (days !== 1 ? 's' : '') + ' selected';
    }

    document.getElementById('startDate')?.addEventListener('change', updateDaysPreview);
    document.getElementById('endDate')?.addEventListener('change', updateDaysPreview);

    // ── Leave type balance hint ────────────────────────────────────
    document.getElementById('leaveTypeSelect')?.addEventListener('change', function () {
        const opt     = this.options[this.selectedIndex];
        const hint    = document.getElementById('leaveTypeHint');
        const remaining = opt.dataset.remaining;
        if (remaining !== undefined && this.value) {
            hint.textContent    = remaining + ' day' + (remaining != 1 ? 's' : '') + ' available for this leave type';
            hint.style.display  = 'block';
        } else {
            hint.style.display  = 'none';
        }
    });
</script>
@endpush
