{{-- resources/views/salary-advances/partials/table.blade.php --}}
<div class="table-responsive">
    <table class="table table-bordered card-table table-vcenter text-nowrap datatable">
        <thead class="thead-light">
            <tr>
                <th class="text-center w-1">#</th>
                <th>{{ __('Employee') }}</th>
                <th>{{ __('Amount') }}</th>
                <th>{{ __('Request Date') }}</th>
                <th>{{ __('Status') }}</th>
                <th class="text-center">{{ __('Actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($advances as $advance)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>
                    <div class="d-flex align-items-center">
                        <div class="avatar me-2 bg-primary-lt">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <circle cx="12" cy="7" r="4" />
                                <path d="M5.5 21v-2a4 4 0 0 1 4 -4h5a4 4 0 0 1 4 4v2" />
                            </svg>
                        </div>
                        <div>
                            <div class="fw-bold">{{ $advance->employee->full_name }}</div>
                            <div class="text-muted small">{{ $advance->employee->employee_code }}</div>
                        </div>
                    </div>
                </td>
                <td class="text-end"><strong>{{ number_format($advance->amount, 2) }}</strong></td>
                <td>{{ $advance->request_date->format('d/m/Y') }}</td>
                <td>
                    @if($advance->status == 'pending')
                        <span class="badge bg-warning">Pending</span>
                    @elseif($advance->status == 'approved')
                        <span class="badge bg-info">Approved</span>
                    @elseif($advance->status == 'disbursed')
                        <span class="badge bg-success">Disbursed</span>
                    @elseif($advance->status == 'completed')
                        <span class="badge bg-secondary">Completed</span>
                    @elseif($advance->status == 'cancelled')
                        <span class="badge bg-danger">Cancelled</span>
                    @endif
                </td>
                <td class="text-center">
                    <div class="btn-group">
                        <a href="{{ route('salary-advances.show', $advance->uuid) }}" class="btn btn-sm btn-info" title="View">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="2" />
                                <path d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7" />
                            </svg>
                        </a>

                        @if($advance->status == 'pending')
                            <button class="btn btn-sm btn-success" onclick="approveAdvance('{{ $advance->uuid }}')" title="Approve">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12l5 5l10 -10" />
                                </svg>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="showRejectModal('{{ $advance->uuid }}')" title="Reject">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="18" y1="6" x2="6" y2="18" />
                                    <line x1="6" y1="6" x2="18" y2="18" />
                                </svg>
                            </button>
                        @endif

                        @if($advance->status == 'approved')
                            <button class="btn btn-sm btn-primary" onclick="disburseAdvance('{{ $advance->uuid }}')" title="Disburse">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M7 12h10" />
                                    <path d="M12 7v10" />
                                </svg>
                            </button>
                        @endif

                        @if(in_array($advance->status, ['pending', 'approved']))
                            <button class="btn btn-sm btn-warning" onclick="cancelAdvance('{{ $advance->uuid }}')" title="Cancel">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M18.364 5.636l-12.728 12.728" />
                                    <path d="M5.636 5.636l12.728 12.728" />
                                </svg>
                            </button>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-4">
                    <div class="empty">
                        <div class="empty-header">No salary advances found</div>
                        <p class="empty-title">Try adjusting your search or create a new request</p>
                        <div class="empty-action">
                            <a href="{{ route('salary-advances.create') }}" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                </svg>
                                New Advance Request
                            </a>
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
        Showing <span>{{ $advances->firstItem() }}</span> to <span>{{ $advances->lastItem() }}</span> of <span>{{ $advances->total() }}</span> entries
    </p>
    <ul class="pagination m-0 ms-auto">
        {{ $advances->links() }}
    </ul>
</div>
