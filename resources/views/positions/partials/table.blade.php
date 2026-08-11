{{-- resources/views/positions/partials/table.blade.php --}}
<div class="table-responsive">
    <table class="table table-bordered card-table table-vcenter text-nowrap datatable">
        <thead class="thead-light">
        <tr>
            <th class="align-middle text-center w-1">#</th>
            <th scope="col" class="align-middle text-center">{{ __('Position Title') }}</th>
            <th scope="col" class="align-middle text-center d-none d-sm-table-cell">{{ __('Code') }}</th>
            <th scope="col" class="align-middle text-center d-none d-md-table-cell">{{ __('Description') }}</th>
            <th scope="col" class="align-middle text-center">{{ __('Employees') }}</th>
            <th scope="col" class="align-middle text-center">{{ __('Actions') }}</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($positions as $position)
        <tr>
            <td class="align-middle text-center">
                <span class="text-muted">{{ $loop->iteration }}</span>
            </td>
            <td class="align-middle">
                <div class="d-flex align-items-center">
                    <div class="avatar me-2 bg-primary-lt">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M5 7h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2z" />
                            <path d="M12 7V3" />
                            <path d="M9 3h6" />
                        </svg>
                    </div>
                    <div>
                        <div class="fw-bold">{{ $position->title }}</div>
                        @if($position->code)
                            <div class="text-muted small">Code: {{ $position->code }}</div>
                        @endif
                    </div>
                </div>
            </td>
            <td class="align-middle text-center d-none d-sm-table-cell">
                @if($position->code)
                    <span class="badge bg-info">{{ $position->code }}</span>
                @else
                    <span class="text-muted">—</span>
                @endif
            </td>
            <td class="align-middle d-none d-md-table-cell">
                @if($position->description)
                    {{ Str::limit($position->description, 60) }}
                @else
                    <span class="text-muted">—</span>
                @endif
            </td>
            <td class="align-middle text-center">
                <span class="badge bg-primary">{{ $positionCounts[$position->id] ?? 0 }}</span>
            </td>
            <td class="align-middle text-center">
                <button class="btn btn-sm btn-info" onclick="editPosition('{{ $position->uuid }}')" title="Edit Position">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M9 7h-3a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2v-3" />
                        <path d="M9 15h3l8.5 -8.5a1.5 1.5 0 0 0 -3 -3l-8.5 8.5v3" />
                    </svg>
                </button>
                <button class="btn btn-sm btn-danger" onclick="deletePosition('{{ $position->uuid }}', '{{ addslashes($position->title) }}')" title="Delete Position">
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
            <td class="align-middle text-center" colspan="6">
                <div class="empty">
                    <div class="empty-header">No positions found</div>
                    <p class="empty-title">Try adjusting your search or add a new position</p>
                    <div class="empty-action">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPositionModal">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <line x1="12" y1="5" x2="12" y2="19" />
                                <line x1="5" y1="12" x2="19" y2="12" />
                            </svg>
                            Add your first position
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
        Showing <span>{{ $positions->firstItem() }}</span> to <span>{{ $positions->lastItem() }}</span> of <span>{{ $positions->total() }}</span> entries
    </p>
    <ul class="pagination m-0 ms-auto">
        {{ $positions->links() }}
    </ul>
</div>
