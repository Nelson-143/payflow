{{-- resources/views/deductions/partials/table.blade.php --}}
<div class="table-responsive">
    <table class="table table-bordered card-table table-vcenter text-nowrap datatable">
        <thead class="thead-light">
            <tr>
                <th class="text-center w-1">#</th>
                <th>{{ __('Name') }}</th>
                <th>{{ __('Code') }}</th>
                <th>{{ __('Category') }}</th>
                <th>{{ __('Calculation') }}</th>
                <th>{{ __('Reduces Tax') }}</th>
                <th>{{ __('Priority') }}</th>
                <th>{{ __('Status') }}</th>
                <th class="text-center">{{ __('Actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($deductions as $deduction)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>
                    <div class="fw-bold">{{ $deduction->name }}</div>
                    @if($deduction->description)
                        <div class="text-muted small">{{ Str::limit($deduction->description, 50) }}</div>
                    @endif
                </td>
                <td>
                    @if($deduction->code)
                        <span class="badge bg-info">{{ $deduction->code }}</span>
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td>
                    @php
                        $badgeClass = match($deduction->category) {
                            'statutory' => 'bg-danger',
                            'voluntary' => 'bg-info',
                            'loan' => 'bg-warning',
                            'advance' => 'bg-primary',
                            'penalty' => 'bg-dark',
                            default => 'bg-secondary'
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ ucfirst($deduction->category) }}</span>
                </td>
                <td>
                    @php
                        $config = $deduction->calculation_config;
                        $calcText = match($config['type']) {
                            'percentage' => $config['value'] . '% of ' . str_replace('_', ' ', $config['base']),
                            'fixed' => 'Fixed: ' . number_format($config['value'], 2),
                            'progressive' => 'Progressive Tax',
                            default => 'Custom'
                        };
                    @endphp
                    <small>{{ $calcText }}</small>
                    @if(isset($config['cap']))
                        <br><small class="text-muted">Cap: {{ number_format($config['cap'], 2) }}</small>
                    @endif
                </td>
                <td class="text-center">
                    @if($deduction->reduces_taxable_income)
                        <span class="badge bg-success">Yes</span>
                    @else
                        <span class="badge bg-secondary">No</span>
                    @endif
                 </td>
                <td class="text-center">{{ $deduction->priority_order }}</td>
                <td class="text-center">
                    @if($deduction->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
                <td class="text-center">
                    <div class="btn-group">
                        <a href="{{ route('deductions.edit', $deduction->uuid) }}" class="btn btn-sm btn-primary" title="Edit">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M9 7h-3a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2v-3" />
                                <path d="M9 15h3l8.5 -8.5a1.5 1.5 0 0 0 -3 -3l-8.5 8.5v3" />
                            </svg>
                        </a>
                        <button class="btn btn-sm btn-{{ $deduction->is_active ? 'warning' : 'success' }}"
                                onclick="toggleStatus('{{ $deduction->uuid }}', {{ $deduction->is_active ? 'true' : 'false' }})"
                                title="{{ $deduction->is_active ? 'Deactivate' : 'Activate' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                @if($deduction->is_active)
                                    <line x1="18" y1="6" x2="6" y2="18" />
                                    <line x1="6" y1="6" x2="18" y2="18" />
                                @else
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                @endif
                            </svg>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="deleteDeduction('{{ $deduction->uuid }}')" title="Delete">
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
                        <div class="empty-header">No deductions found</div>
                        <p class="empty-title">Create your first deduction rule</p>
                        <div class="empty-action">
                            <a href="{{ route('deductions.create') }}" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                </svg>
                                Add Deduction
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
        Showing <span>{{ $deductions->firstItem() }}</span> to <span>{{ $deductions->lastItem() }}</span> of <span>{{ $deductions->total() }}</span> entries
    </p>
    <ul class="pagination m-0 ms-auto">
        {{ $deductions->links() }}
    </ul>
</div>
