{{-- resources/views/contributions/partials/table.blade.php --}}
<div class="table-responsive">
    <table class="table table-bordered card-table table-vcenter text-nowrap datatable">
        <thead class="thead-light">
            <tr></tr>
                <th class="text-center w-1">#</th>
                <th>{{ __('Name') }}</th>
                <th>{{ __('Code') }}</th>
                <th>{{ __('Category') }}</th>
                <th>{{ __('Calculation') }}</th>
                <th>{{ __('Priority') }}</th>
                <th>{{ __('Status') }}</th>
                <th class="text-center">{{ __('Actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($contributions as $contribution)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>
                    <div class="fw-bold">{{ $contribution->name }}</div>
                    @if($contribution->description)
                        <div class="text-muted small">{{ Str::limit($contribution->description, 50) }}</div>
                    @endif
                </td>
                <td>
                    @if($contribution->code)
                        <span class="badge bg-info">{{ $contribution->code }}</span>
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td>
                    @php
                        $badgeClass = match($contribution->category) {
                            'statutory' => 'bg-danger',
                            'pension' => 'bg-warning',
                            'health' => 'bg-success',
                            default => 'bg-secondary'
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ ucfirst($contribution->category) }}</span>
                </td>
                <td>
                    @php
                        $config = $contribution->calculation_config;
                        $calcText = match($config['type']) {
                            'percentage' => $config['value'] . '% of ' . str_replace('_', ' ', $config['base']),
                            'fixed' => 'Fixed: ' . number_format($config['value'], 2),
                            default => 'Custom'
                        };
                    @endphp
                    <small>{{ $calcText }}</small>
                    @if(isset($config['cap']))
                        <br><small class="text-muted">Cap: {{ number_format($config['cap'], 2) }}</small>
                    @endif
                </td>
                <td class="text-center">{{ $contribution->priority_order }}</td>
                <td class="text-center">
                    @if($contribution->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
                <td class="text-center">
                    <div class="btn-group">
                        <a href="{{ route('contributions.edit', $contribution->uuid) }}" class="btn btn-sm btn-primary" title="Edit">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M9 7h-3a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2v-3" />
                                <path d="M9 15h3l8.5 -8.5a1.5 1.5 0 0 0 -3 -3l-8.5 8.5v3" />
                            </svg>
                        </a>
                        <button class="btn btn-sm btn-{{ $contribution->is_active ? 'warning' : 'success' }}"
                                onclick="toggleStatus('{{ $contribution->uuid }}', {{ $contribution->is_active ? 'true' : 'false' }})"
                                title="{{ $contribution->is_active ? 'Deactivate' : 'Activate' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                @if($contribution->is_active)
                                    <line x1="18" y1="6" x2="6" y2="18" />
                                    <line x1="6" y1="6" x2="18" y2="18" />
                                @else
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                @endif
                            </svg>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="deleteContribution('{{ $contribution->uuid }}')" title="Delete">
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
                <td colspan="8" class="text-center py-4">
                    <div class="empty">
                        <div class="empty-header">No contributions found</div>
                        <p class="empty-title">Create your first contribution rule</p>
                        <div class="empty-action">
                            <a href="{{ route('contributions.create') }}" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                </svg>
                                Add Contribution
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
        Showing <span>{{ $contributions->firstItem() }}</span> to <span>{{ $contributions->lastItem() }}</span> of <span>{{ $contributions->total() }}</span> entries
    </p>
    <ul class="pagination m-0 ms-auto">
        {{ $contributions->links() }}
    </ul>
</div>
