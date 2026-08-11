{{-- resources/views/leave-types/partials/table.blade.php --}}
<div class="table-responsive">
    <table class="table table-bordered card-table table-vcenter text-nowrap datatable">
        <thead class="thead-light">
        <tr>
            <th class="align-middle text-center w-1">#</th>
            <th scope="col" class="align-middle text-center">{{ __('Leave Type') }}</th>
            <th scope="col" class="align-middle text-center d-none d-sm-table-cell">{{ __('Code') }}</th>
            <th scope="col" class="align-middle text-center">{{ __('Days/Year') }}</th>
            <th scope="col" class="align-middle text-center d-none d-md-table-cell">{{ __('Carry Forward') }}</th>
            <th scope="col" class="align-middle text-center">{{ __('Encashment') }}</th>
            <th scope="col" class="align-middle text-center">{{ __('Paid') }}</th>
            <th scope="col" class="align-middle text-center">{{ __('Applications') }}</th>
            <th scope="col" class="align-middle text-center">{{ __('Actions') }}</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($leaveTypes as $leaveType)
            <tr>
                <td class="align-middle text-center">
                    <span class="text-muted">{{ $loop->iteration }}</span>
                </td>
                <td class="align-middle">
                    <div class="d-flex align-items-center">
                        <div class="avatar me-2 bg-{{ $leaveType->is_paid ? 'success' : 'warning' }}-lt">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-10z" />
                                <path d="M8 3v4" />
                                <path d="M16 3v4" />
                                <path d="M4 11h16" />
                                <path d="M8 15h2" />
                                <path d="M12 15h4" />
                            </svg>
                        </div>
                        <div>
                            <div class="fw-bold">{{ $leaveType->name }}</div>
                            @if($leaveType->description)
                                <div class="text-muted small">{{ Str::limit($leaveType->description, 40) }}</div>
                            @endif
                        </div>
                    </div>
                </td>
                <td class="align-middle text-center d-none d-sm-table-cell">
                    @if($leaveType->code)
                        <span class="badge bg-info">{{ $leaveType->code }}</span>
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td class="align-middle text-center">
                    <span class="badge bg-primary">{{ $leaveType->days_per_year }}</span>
                 </td>
                <td class="align-middle text-center d-none d-md-table-cell">
                    @if($leaveType->carry_forward)
                        <span class="badge bg-success" title="Max: {{ $leaveType->max_carry_forward }} days">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M7 7l-3 3l3 3" />
                                <path d="M17 7l3 3l-3 3" />
                                <path d="M12 4v16" />
                            </svg>
                            Up to {{ $leaveType->max_carry_forward }} days
                        </span>
                    @else
                        <span class="badge bg-secondary">Not allowed</span>
                    @endif
                 </td>
                {{-- Encashment Column --}}
                <td class="align-middle text-center">
                    @if($leaveType->allow_encashment)
                        <span class="badge bg-success">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M7 7l-3 3l3 3" />
                                <path d="M17 7l3 3l-3 3" />
                                <path d="M12 4v16" />
                            </svg>
                            Allowed
                        </span>
                        <div class="small text-muted mt-1">
                            @if($leaveType->encashment_condition == 'end_of_year')
                                End of Year
                            @elseif($leaveType->encashment_condition == 'termination')
                                Termination
                            @else
                                Both
                            @endif
                            @if($leaveType->max_encashable_days)
                                <br>Max: {{ $leaveType->max_encashable_days }} days
                            @endif
                            <br>{{ $leaveType->encashment_rate }}% of salary
                        </div>
                    @else
                        <span class="badge bg-secondary">Not Allowed</span>
                    @endif
                </td>
                {{-- End Encashment Column --}}
                <td class="align-middle text-center">
                    @if($leaveType->is_paid)
                        <span class="badge bg-success">Paid</span>
                    @else
                        <span class="badge bg-warning">Unpaid</span>
                    @endif
                 </td>
                <td class="align-middle text-center">
                    <span class="badge bg-primary">{{ $leaveCounts[$leaveType->id] ?? 0 }}</span>
                 </td>
                <td class="align-middle text-center">
                    <button class="btn btn-sm btn-info" onclick="editLeaveType('{{ $leaveType->uuid }}')" title="Edit Leave Policy">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M9 7h-3a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2v-3" />
                            <path d="M9 15h3l8.5 -8.5a1.5 1.5 0 0 0 -3 -3l-8.5 8.5v3" />
                        </svg>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteLeaveType('{{ $leaveType->uuid }}', '{{ addslashes($leaveType->name) }}')" title="Delete Leave Policy">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <line x1="4" y1="7" x2="20" y2="7" />
                            <line x1="10" y1="11" x2="10" y2="17" />
                            <line x1="14" y1="11" x2="14" y2="17" />
                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                            <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                        </svg>
                    </button>
                 </td>
             </tr>
        @empty
         <tr>
            <td class="align-middle text-center" colspan="9">
                <div class="empty">
                    <div class="empty-header">No leave policies found</div>
                    <p class="empty-title">Create your first leave policy to manage employee leave</p>
                    <div class="empty-action">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createLeaveTypeModal">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <line x1="12" y1="5" x2="12" y2="19" />
                                <line x1="5" y1="12" x2="19" y2="12" />
                            </svg>
                            Add your first leave policy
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
        Showing <span>{{ $leaveTypes->firstItem() }}</span> to <span>{{ $leaveTypes->lastItem() }}</span> of <span>{{ $leaveTypes->total() }}</span> entries
    </p>
    <ul class="pagination m-0 ms-auto">
        {{ $leaveTypes->links() }}
    </ul>
</div>
