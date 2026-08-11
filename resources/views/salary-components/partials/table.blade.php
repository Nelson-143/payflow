{{-- resources/views/salary-components/partials/table.blade.php --}}
<div class="table-responsive">
    <table class="table table-bordered card-table table-vcenter text-nowrap datatable">
        <thead class="thead-light">

            <th class="align-middle text-center w-1">#</th>
            <th class="align-middle text-center">{{ __('Component Name') }}</th>
            <th class="align-middle text-center">{{ __('Code') }}</th>
            <th class="align-middle text-center">{{ __('Type') }}</th>
            <th class="align-middle text-center">{{ __('Taxable') }}</th>
            <th class="align-middle text-center">{{ __('Part of Gross') }}</th>
            <th class="align-middle text-center">{{ __('Mandatory') }}</th>
            <th class="align-middle text-center">{{ __('Status') }}</th>
            <th class="align-middle text-center">{{ __('Actions') }}</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($components as $component)
        <tr>
            <td class="align-middle text-center">
                <span class="text-muted">{{ $loop->iteration }}</span>
            </td>
            <td class="align-middle">
                <div class="d-flex align-items-center">
                    @if($component->component_type == 'basic')
                        <div class="avatar me-2 bg-primary-lt">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M5 12h14" />
                                <path d="M12 5v14" />
                            </svg>
                        </div>
                    @elseif($component->component_type == 'allowance')
                        <div class="avatar me-2 bg-success-lt">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 5v14" />
                                <path d="M5 12h14" />
                            </svg>
                        </div>
                    @elseif($component->component_type == 'deduction')
                        <div class="avatar me-2 bg-danger-lt">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <line x1="5" y1="12" x2="19" y2="12" />
                            </svg>
                        </div>
                    @else
                        <div class="avatar me-2 bg-secondary-lt">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <circle cx="12" cy="12" r="2" />
                                <path d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7" />
                            </svg>
                        </div>
                    @endif
                    <div>
                        <div class="fw-bold">{{ $component->name }}</div>
                        @if($component->description)
                            <div class="text-muted small">{{ Str::limit($component->description, 40) }}</div>
                        @endif
                    </div>
                </div>
            </td>
            <td class="align-middle text-center">
                @if($component->code)
                    <span class="badge bg-info">{{ $component->code }}</span>
                @else
                    <span class="text-muted">—</span>
                @endif
            </td>
            <td class="align-middle text-center">
                @if($component->component_type == 'basic')
                    <span class="badge bg-primary">Basic Salary</span>
                @elseif($component->component_type == 'allowance')
                    <span class="badge bg-success">Allowance</span>
                @elseif($component->component_type == 'deduction')
                    <span class="badge bg-danger">Deduction</span>
                @else
                    <span class="badge bg-secondary">Other</span>
                @endif
            </td>
            <td class="align-middle text-center">
                @if($component->is_taxable)
                    <span class="badge bg-success">Yes</span>
                @else
                    <span class="badge bg-secondary">No</span>
                @endif
            </td>
            <td class="align-middle text-center">
                @if($component->is_part_of_gross)
                    <span class="badge bg-success">Yes</span>
                @else
                    <span class="badge bg-secondary">No</span>
                @endif
            </td>
            <td class="align-middle text-center">
                @if($component->is_mandatory)
                    <span class="badge bg-warning">Yes</span>
                @else
                    <span class="badge bg-secondary">No</span>
                @endif
            </td>
            <td class="align-middle text-center">
                @if($component->is_active)
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-secondary">Inactive</span>
                @endif
            </td>
            <td class="align-middle text-center">
                <div class="btn-group">
                    <a href="{{ route('salary-components.edit', $component->uuid) }}" class="btn btn-sm btn-primary" title="Edit">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M9 7h-3a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2v-3" />
                            <path d="M9 15h3l8.5 -8.5a1.5 1.5 0 0 0 -3 -3l-8.5 8.5v3" />
                        </svg>
                    </a>

                    <button class="btn btn-sm btn-{{ $component->is_active ? 'warning' : 'success' }}"
                            onclick="toggleStatus('{{ $component->uuid }}', {{ $component->is_active ? 'true' : 'false' }})"
                            title="{{ $component->is_active ? 'Deactivate' : 'Activate' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            @if($component->is_active)
                                <path d="M18.364 5.636l-12.728 12.728" />
                                <path d="M5.636 5.636l12.728 12.728" />
                            @else
                                <path d="M5 12h14" />
                                <path d="M12 5v14" />
                            @endif
                        </svg>
                    </button>

                    <button class="btn btn-sm btn-danger" onclick="deleteComponent('{{ $component->uuid }}')" title="Delete">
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
            <td class="align-middle text-center" colspan="9">
                <div class="empty">
                    <div class="empty-header">No salary components found</div>
                    <p class="empty-title">Create your first salary component to get started</p>
                    <div class="empty-action">
                        <a href="{{ route('salary-components.create') }}" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <line x1="12" y1="5" x2="12" y2="19" />
                                <line x1="5" y1="12" x2="19" y2="12" />
                            </svg>
                            Add your first component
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
        Showing <span>{{ $components->firstItem() }}</span> to <span>{{ $components->lastItem() }}</span> of <span>{{ $components->total() }}</span> entries
    </p>
    <ul class="pagination m-0 ms-auto">
        {{ $components->links() }}
    </ul>
</div>
