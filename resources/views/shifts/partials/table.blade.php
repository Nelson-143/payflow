{{-- resources/views/shifts/partials/table.blade.php --}}
<div class="table-responsive">
    <table class="table table-bordered card-table table-vcenter text-nowrap datatable">
        <thead class="thead-light">
            <tr>
                <th class="text-center w-1">#</th>
                <th>{{ __('Shift Name') }}</th>
                <th>{{ __('Code') }}</th>
                <th>{{ __('Type') }}</th>
                <th>{{ __('Time') }}</th>
                <th>{{ __('Duration') }}</th>
                <th>{{ __('Grace Period') }}</th>
                <th>{{ __('Status') }}</th>
                <th class="text-center">{{ __('Actions') }}</th>
            </tr>
             </thead>
        <tbody>
            @forelse($shifts as $shift)
             <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>
                    <div class="d-flex align-items-center">
                        @if($shift->is_default)
                            <div class="avatar me-2 bg-primary-lt">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 3v12" />
                                    <path d="M8 11l4 4l4 -4" />
                                </svg>
                            </div>
                        @elseif($shift->shift_type == 'night')
                            <div class="avatar me-2 bg-purple-lt">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.5 7.5c0 .136 0 .267 0 .398a7 7 0 0 1 -8.893 7.898" />
                                </svg>
                            </div>
                        @else
                            <div class="avatar me-2 bg-green-lt">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 8v4l3 3" />
                                </svg>
                            </div>
                        @endif
                        <div>
                            <div class="fw-bold">{{ $shift->name }}</div>
                            @if($shift->description)
                                <div class="text-muted small">{{ Str::limit($shift->description, 40) }}</div>
                            @endif
                        </div>
                    </div>
                </td>
                <td>
                    @if($shift->code)
                        <span class="badge bg-info">{{ $shift->code }}</span>
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td>
                    @if($shift->shift_type == 'fixed')
                        <span class="badge bg-primary">Fixed</span>
                    @elseif($shift->shift_type == 'rotating')
                        <span class="badge bg-warning">Rotating</span>
                    @elseif($shift->shift_type == 'flexible')
                        <span class="badge bg-success">Flexible</span>
                    @endif
                </td>
                <td>
                    <div class="text-nowrap">
                        {{ \Carbon\Carbon::parse($shift->start_time)->format('H:i') }} -
                        {{ \Carbon\Carbon::parse($shift->end_time)->format('H:i') }}
                    </div>
                    @if($shift->break_start && $shift->break_end)
                        <div class="text-muted small">
                            Break: {{ \Carbon\Carbon::parse($shift->break_start)->format('H:i') }} -
                            {{ \Carbon\Carbon::parse($shift->break_end)->format('H:i') }}
                        </div>
                    @endif
                </td>
                <td class="text-end">
                    <span class="fw-bold">{{ number_format($shift->duration, 1) }} hrs</span>
                    @if($shift->break_duration)
                        <div class="text-muted small">({{ number_format($shift->break_duration, 1) }} hrs break)</div>
                    @endif
                </td>
                <td>
                    <div class="small">
                        <div>Late: {{ $shift->grace_minutes_late }} min</div>
                        <div>Early: {{ $shift->grace_minutes_early_departure }} min</div>
                    </div>
                </td>
                <td>
                    <div class="d-flex gap-1">
                        @if($shift->is_default)
                            <span class="badge bg-primary">Default</span>
                        @endif
                        @if($shift->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </div>
                </td>
                <td class="text-center">
                    <div class="btn-group">
                        <a href="{{ route('shifts.show', $shift->uuid) }}" class="btn btn-sm btn-info" title="View Details">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="2" />
                                <path d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7" />
                            </svg>
                        </a>
                        <a href="{{ route('shifts.edit', $shift->uuid) }}" class="btn btn-sm btn-primary" title="Edit">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 7h-3a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2v-3" />
                                <path d="M9 15h3l8.5 -8.5a1.5 1.5 0 0 0 -3 -3l-8.5 8.5v3" />
                            </svg>
                        </a>
                        <button class="btn btn-sm btn-{{ $shift->is_active ? 'warning' : 'success' }}"
                                onclick="toggleStatus('{{ $shift->uuid }}', {{ $shift->is_active ? 'true' : 'false' }})"
                                title="{{ $shift->is_active ? 'Deactivate' : 'Activate' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                @if($shift->is_active)
                                    <line x1="18" y1="6" x2="6" y2="18" />
                                    <line x1="6" y1="6" x2="18" y2="18" />
                                @else
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                @endif
                            </svg>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="deleteShift('{{ $shift->uuid }}')" title="Delete">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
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
                <td colspan="9" class="text-center py-4">
                    <div class="empty">
                        <div class="empty-header">No shifts found</div>
                        <p class="empty-title">Create your first work shift</p>
                        <div class="empty-action">
                            <a href="{{ route('shifts.create') }}" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                </svg>
                                Add Shift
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
        Showing <span>{{ $shifts->firstItem() }}</span> to <span>{{ $shifts->lastItem() }}</span> of <span>{{ $shifts->total() }}</span> entries
    </p>
    <ul class="pagination m-0 ms-auto">
        {{ $shifts->links() }}
    </ul>
</div>
