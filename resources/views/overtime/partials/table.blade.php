{{-- resources/views/overtime/partials/table.blade.php --}}
<div class="table-responsive">
    <table class="table table-bordered card-table table-vcenter text-nowrap datatable">
        <thead class="thead-light">
             <tr>
                <th class="text-center w-1">#</th>
                <th>Date</th>
                <th>Employee</th>
                <th>Hours</th>
                <th>Multiplier</th>
                <th>Amount (TZS)</th>
                <th>Source</th>
                <th>Status</th>
                <th class="text-center">Actions</th>
             </thead>
        <tbody>
            @forelse($overtimeRequests as $request)
             <tr>
                <td class="text-center">{{ $loop->iteration }} </td>
                <td>{{ $request->overtime_date->format('d/m/Y') }} </td>
                <td>
                    <div class="d-flex align-items-center">
                        <div class="avatar me-2 bg-primary-lt">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="7" r="4" />
                                <path d="M5.5 21v-2a4 4 0 0 1 4 -4h5a4 4 0 0 1 4 4v2" />
                            </svg>
                        </div>
                        <div>
                            <div class="fw-bold">{{ $request->employee->full_name }}</div>
                            <div class="text-muted small">{{ $request->employee->employee_code }}</div>
                        </div>
                    </div>
                </td>
                <td class="text-end fw-bold">{{ number_format($request->hours, 1) }} hrs</td>
                <td class="text-center">{{ $request->multiplier }}x</td>
                <td class="text-end text-primary">{{ number_format($request->hours * $request->employee->basic_salary / 30 / 8 * $request->multiplier, 2) }}</td>
                <td class="text-center">
                    @if($request->source == 'auto_calculated')
                        <span class="badge bg-info">Auto</span>
                    @else
                        <span class="badge bg-primary">Manual</span>
                    @endif
                </td>
                <td class="text-center">
                    @if($request->status == 'pending')
                        <span class="badge bg-warning">Pending</span>
                    @elseif($request->status == 'approved')
                        <span class="badge bg-success">Approved</span>
                    @elseif($request->status == 'rejected')
                        <span class="badge bg-danger">Rejected</span>
                    @endif
                </td>
                <td class="text-center">
                    <div class="btn-group">
                        <a href="{{ route('overtime.show', $request->uuid) }}" class="btn btn-sm btn-info" title="View">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="2" />
                                <path d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7" />
                            </svg>
                        </a>

                        @if($request->status == 'pending')
                            <button class="btn btn-sm btn-success" onclick="approveOvertime('{{ $request->uuid }}')" title="Approve">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12l5 5l10 -10" />
                                </svg>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="showRejectModal('{{ $request->uuid }}')" title="Reject">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="18" y1="6" x2="6" y2="18" />
                                    <line x1="6" y1="6" x2="18" y2="18" />
                                </svg>
                            </button>
                        @endif

                        @if(in_array($request->status, ['pending', 'approved']))
                            <button class="btn btn-sm btn-danger" onclick="deleteOvertime('{{ $request->uuid }}')" title="Delete">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="4" y1="7" x2="20" y2="7" />
                                    <line x1="10" y1="11" x2="10" y2="17" />
                                    <line x1="14" y1="11" x2="14" y2="17" />
                                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                </svg>
                            </button>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center py-4">
                    <div class="empty">
                        <div class="empty-header">No overtime requests found</div>
                        <p class="empty-title">Try adjusting your search or create a new request</p>
                        <div class="empty-action">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createOvertimeModal">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                </svg>
                                New Overtime Request
                            </button>
                        </div>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="card-footer d-flex align-items-center">
    <p class="m-0 text-secondary d-none d-sm-block">
        Showing <span>{{ $overtimeRequests->firstItem() }}</span> to <span>{{ $overtimeRequests->lastItem() }}</span> of <span>{{ $overtimeRequests->total() }}</span> entries
    </p>
    <ul class="pagination m-0 ms-auto">
        {{ $overtimeRequests->links() }}
    </ul>
</div>
