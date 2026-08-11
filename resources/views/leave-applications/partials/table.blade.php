{{-- resources/views/leave-applications/partials/table.blade.php --}}
<div class="table-responsive">
    <table class="table table-bordered card-table table-vcenter text-nowrap datatable">
        <thead class="thead-light">
        <tr>
            <th class="align-middle text-center w-1">#</th>
            <th class="align-middle text-center">{{ __('Employee') }}</th>
            <th class="align-middle text-center">{{ __('Leave Type') }}</th>
            <th class="align-middle text-center">{{ __('Period') }}</th>
            <th class="align-middle text-center">{{ __('Days') }}</th>
            <th class="align-middle text-center">{{ __('Status') }}</th>
            <th class="align-middle text-center">{{ __('Applied On') }}</th>
            <th class="align-middle text-center">{{ __('Actions') }}</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($leaveApplications as $application)
        <tr>
            <td class="align-middle text-center">
                <span class="text-muted">{{ $loop->iteration }}</span>
            </td>
            <td class="align-middle">
                <div class="d-flex align-items-center">
                    <div class="avatar me-2 bg-primary-lt">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <circle cx="12" cy="7" r="4" />
                            <path d="M5.5 21v-2a4 4 0 0 1 4 -4h5a4 4 0 0 1 4 4v2" />
                        </svg>
                    </div>
                    <div>
                        <div class="fw-bold">{{ $application->employee->full_name }}</div>
                        <div class="text-muted small">{{ $application->employee->employee_code }}</div>
                    </div>
                </div>
            </td>
            <td class="align-middle">
                <div class="fw-bold">{{ $application->leaveType->name }}</div>
                @if($application->leaveType->is_paid)
                    <span class="badge bg-success">Paid</span>
                @else
                    <span class="badge bg-warning">Unpaid</span>
                @endif
            </td>
            <td class="align-middle">
                <div class="small">
                    <div>{{ \Carbon\Carbon::parse($application->start_date)->format('d M Y') }}</div>
                    <div class="text-muted">to</div>
                    <div>{{ \Carbon\Carbon::parse($application->end_date)->format('d M Y') }}</div>
                </div>
            </td>
            <td class="align-middle text-center">
                <span class="badge bg-primary">{{ $application->days_applied }} day(s)</span>
            </td>
            <td class="align-middle text-center">
                @if($application->status == 'pending')
                    <span class="badge bg-warning">Pending</span>
                @elseif($application->status == 'approved')
                    <span class="badge bg-success">Approved</span>
                @elseif($application->status == 'rejected')
                    <span class="badge bg-danger">Rejected</span>
                @elseif($application->status == 'cancelled')
                    <span class="badge bg-secondary">Cancelled</span>
                @endif
            </td>
            <td class="align-middle text-center">
                <div class="small">
                    {{ $application->created_at->format('d M Y') }}
                    <div class="text-muted">{{ $application->created_at->diffForHumans() }}</div>
                </div>
            </td>
            <td class="align-middle text-center">
                <div class="btn-group">
                    <a href="{{ route('leave-applications.show', $application->uuid) }}" class="btn btn-sm btn-info" title="View Details">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <circle cx="12" cy="12" r="2" />
                            <path d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7" />
                        </svg>
                    </a>

                    @if($application->status == 'pending')
                        <button class="btn btn-sm btn-success" onclick="approveLeave('{{ $application->uuid }}')" title="Approve">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M5 12l5 5l10 -10" />
                            </svg>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="showRejectModal('{{ $application->uuid }}')" title="Reject">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <line x1="18" y1="6" x2="6" y2="18" />
                                <line x1="6" y1="6" x2="18" y2="18" />
                            </svg>
                        </button>
                    @endif

                    @if(in_array($application->status, ['pending', 'approved']))
                        <button class="btn btn-sm btn-warning" onclick="cancelLeave('{{ $application->uuid }}')" title="Cancel">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M18.364 5.636l-12.728 12.728" />
                                <path d="M5.636 5.636l12.728 12.728" />
                            </svg>
                        </button>
                    @endif

                    <button class="btn btn-sm btn-danger" onclick="deleteLeave('{{ $application->uuid }}')" title="Delete">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <line x1="4" y1="7" x2="20" y2="7" />
                            <line x1="10" y1="11" x2="10" y2="17" />
                            <line x1="14" y1="11" x2="14" y2="17" />
                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                            <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                        </svg>
                    </button>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td class="align-middle text-center" colspan="8">
                <div class="empty">
                    <div class="empty-header">No leave applications found</div>
                    <p class="empty-title">Try adjusting your search or filter to find what you're looking for</p>
                    <div class="empty-action">
                        <a href="{{ route('leave-applications.create') }}" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <line x1="12" y1="5" x2="12" y2="19" />
                                <line x1="5" y1="12" x2="19" y2="12" />
                            </svg>
                            Add your first leave application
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
        Showing <span>{{ $leaveApplications->firstItem() }}</span> to <span>{{ $leaveApplications->lastItem() }}</span> of <span>{{ $leaveApplications->total() }}</span> entries
    </p>
    <ul class="pagination m-0 ms-auto">
        {{ $leaveApplications->links() }}
    </ul>
</div>
