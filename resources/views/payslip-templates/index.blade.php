{{-- resources/views/payslip-templates/index.blade.php --}}
@extends('layouts.tabler')

@section('title', 'Payslip Templates')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">
                    {{ __('Configuration') }}
                </div>
                <h2 class="page-title">
                    {{ __('Payslip Templates') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Design and customize payslip layouts') }}
                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <a href="{{ route('payslip-templates.create') }}" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                    Create Template
                </a>
            </div>
        </div>

        @include('partials._breadcrumbs')
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <!-- Stats -->
        <div class="row row-deck row-cards mb-3">
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <div class="subheader">Total Templates</div>
                            <div class="ms-auto">
                                <span class="bg-primary text-white avatar avatar-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M4 4m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v1a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                        <path d="M4 13m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v3a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                        <path d="M14 4m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v3a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                        <path d="M14 15m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v1a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="h1 mb-0">{{ $templates->total() }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <div class="subheader">Active</div>
                            <div class="ms-auto">
                                <span class="bg-success text-white avatar avatar-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 12l5 5l10 -10" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="h1 mb-0 text-success">{{ $templates->where('is_active', true)->count() }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <div class="subheader">Default</div>
                            <div class="ms-auto">
                                <span class="bg-warning text-white avatar avatar-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="h1 mb-0 text-warning">{{ $templates->where('is_default', true)->count() }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Templates Table -->
        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table table-striped">
                    <thead>
                        <tr>
                            <th class="w-1">#</th>
                            <th>Template</th>
                            <th>Type</th>
                            <th class="text-center">Fields</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Default</th>
                            <th class="text-center w-1">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($templates as $template)
                        <tr>
                            <td class="text-muted">{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary-lt p-2 rounded me-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                            <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="font-weight-medium">{{ $template->name }}</div>
                                        <div class="text-muted small">
                                            <code>{{ $template->code }}</code>
                                            @if($template->description)
                                                <span class="mx-1">&middot;</span>{{ Str::limit($template->description, 40) }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @php
                                    $typeConfig = [
                                        'standard' => ['class' => 'bg-blue', 'icon' => 'file'],
                                        'compact' => ['class' => 'bg-cyan', 'icon' => 'file-minus'],
                                        'detailed' => ['class' => 'bg-purple', 'icon' => 'file-plus'],
                                        'custom' => ['class' => 'bg-secondary', 'icon' => 'file-cog']
                                    ];
                                    $type = $typeConfig[$template->template_type] ?? $typeConfig['custom'];
                                @endphp
                                <span class="badge {{ $type['class'] }}">
                                    {{ ucfirst($template->template_type) }}
                                </span>
                            </td>
                            <td class="text-center">
                                @php
                                    $fieldCount = 0;
                                    if($template->fields_config) {
                                        foreach($template->fields_config as $group => $fields) {
                                            if(is_array($fields)) {
                                                $fieldCount += count(array_filter($fields));
                                            } elseif($fields === true) {
                                                $fieldCount++;
                                            }
                                        }
                                    }
                                @endphp
                                <span class="badge bg-success-lt text-success">{{ $fieldCount }} fields</span>
                            </td>
                            <td class="text-center">
                                @if($template->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($template->is_default)
                                    <span class="badge bg-primary">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z" />
                                        </svg>
                                        Default
                                    </span>
                                @else
                                    <a href="{{ route('payslip-templates.set-default', $template->uuid) }}"
                                       class="btn btn-sm btn-outline-secondary"
                                       onclick="return confirm('Set this as default template?')"
                                       data-bs-toggle="tooltip"
                                       title="Set as default">
                                        Set Default
                                    </a>
                                @endif
                            </td>
                            <td>
                                <div class="btn-list flex-nowrap justify-content-center">
                                    <a href="{{ route('payslip-templates.preview', $template->uuid) }}"
                                       class="btn btn-white btn-sm"
                                       data-bs-toggle="tooltip"
                                       title="Preview">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-eye text-info" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M12 12m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                            <path d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('payslip-templates.edit', $template->uuid) }}"
                                       class="btn btn-white btn-sm"
                                       data-bs-toggle="tooltip"
                                       title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-edit text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                            <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                            <path d="M16 5l3 3" />
                                        </svg>
                                    </a>
                                    @if(!$template->is_default)
                                        <button type="button"
                                                class="btn btn-white btn-sm text-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteModal{{ $template->id }}"
                                                title="Delete">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M4 7l16 0" />
                                                <path d="M10 11l0 6" />
                                                <path d="M14 11l0 6" />
                                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                            </svg>
                                        </button>

                                        <!-- Delete Modal -->
                                        <div class="modal modal-blur fade" id="deleteModal{{ $template->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-sm modal-dialog-centered">
                                                <div class="modal-content">
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    <div class="modal-status bg-danger"></div>
                                                    <div class="modal-body text-center py-4">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                            <path d="M12 9v4" />
                                                            <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z" />
                                                            <path d="M12 16h.01" />
                                                        </svg>
                                                        <h3>Delete Template?</h3>
                                                        <div class="text-muted">This action cannot be undone.</div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <div class="w-100">
                                                            <div class="row">
                                                                <div class="col">
                                                                    <button type="button" class="btn w-100" data-bs-dismiss="modal">Cancel</button>
                                                                </div>
                                                                <div class="col">
                                                                    <form action="{{ route('payslip-templates.destroy', $template->uuid) }}" method="POST" class="d-inline">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" class="btn btn-danger w-100">Delete</button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <div class="empty">
                                    <div class="empty-img">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-template-off" width="64" height="64" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M8 4h11a1 1 0 0 1 1 1v2a1 1 0 0 1 -1 1h-7m-4 0h-3a1 1 0 0 1 -1 -1v-2c0 -.284 .118 -.54 .308 -.722" />
                                            <path d="M4 11m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v3a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                            <path d="M4 7v3" />
                                            <path d="M4 14v4l-1.33 1.333a1.645 1.645 0 0 0 -.67 1.333c0 .184 .013 .364 .038 .54" />
                                            <path d="M20 11v3" />
                                            <path d="M20 18l-1.33 1.333a1.645 1.645 0 0 1 -.67 1.333c-.184 0 -.364 -.013 -.54 -.038" />
                                            <path d="M3 3l18 18" />
                                        </svg>
                                    </div>
                                    <p class="empty-title h3">No templates found</p>
                                    <p class="empty-subtitle text-muted">
                                        Create your first payslip template to get started.
                                    </p>
                                    <div class="empty-action">
                                        <a href="{{ route('payslip-templates.create') }}" class="btn btn-primary">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <line x1="12" y1="5" x2="12" y2="19" />
                                                <line x1="5" y1="12" x2="19" y2="12" />
                                            </svg>
                                            Create Template
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($templates->hasPages())
            <div class="card-footer d-flex align-items-center">
                <p class="m-0 text-muted">
                    Showing <span>{{ $templates->firstItem() }}</span> to <span>{{ $templates->lastItem() }}</span> of <span>{{ $templates->total() }}</span> entries
                </p>
                <ul class="pagination m-0 ms-auto">
                    {{ $templates->links('pagination::bootstrap-4') }}
                </ul>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush
