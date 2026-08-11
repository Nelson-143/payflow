{{-- resources/views/vendor/backpack/ui/accounts.blade.php --}}
@extends(backpack_view('blank'))

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <i class="la la-building"></i> All Accounts
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ backpack_url('admin/accounts') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-3">
                                <input type="text" name="search" class="form-control" placeholder="Search by name, email..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-2">
                                <select name="status" class="form-select">
                                    <option value="">All Status</option>
                                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                    <option value="trial" {{ request('status') == 'trial' ? 'selected' : '' }}>Trial</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select name="region" class="form-select">
                                    <option value="">All Regions</option>
                                    <option value="mainland" {{ request('region') == 'mainland' ? 'selected' : '' }}>Mainland</option>
                                    <option value="zanzibar" {{ request('region') == 'zanzibar' ? 'selected' : '' }}>Zanzibar</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select name="portal" class="form-select">
                                    <option value="">Portal Access</option>
                                    <option value="enabled" {{ request('portal') == 'enabled' ? 'selected' : '' }}>Enabled</option>
                                    <option value="disabled" {{ request('portal') == 'disabled' ? 'selected' : '' }}>Disabled</option>
                                </select>
                            </div>
                            <div class="col-md-1">
                                <button type="submit" class="btn btn-primary w-100">Filter</button>
                            </div>
                            <div class="col-md-2">
                                <a href="{{ backpack_url('admin/accounts') }}" class="btn btn-outline-secondary w-100">Reset</a>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="thead-light">
                                 <tr class="table-light">
                                    <th>ID</th>
                                    <th>Account Name</th>
                                    <th>Email</th>
                                    <th>Region</th>
                                    <th>Status</th>
                                    <th>Portal</th>
                                    <th>Users</th>
                                    <th>Employees</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                 </thead>
                            <tbody>
                                @forelse($accounts as $account)
                                 <tr>
                                    <td>{{ $account->id }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $account->name }}</div>
                                        <div class="text-muted small">{{ $account->registration_number ?? 'No reg' }}</div>
                                    </td>
                                    <td>{{ $account->email ?? '—' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $account->region == 'mainland' ? 'info' : 'warning' }}">
                                            {{ ucfirst($account->region) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($account->status == 'active')
                                            <span class="badge bg-success">Active</span>
                                        @elseif($account->status == 'suspended')
                                            <span class="badge bg-danger">Suspended</span>
                                        @else
                                            <span class="badge bg-warning">Trial</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($account->portal_enabled)
                                            <span class="badge bg-success">Enabled</span>
                                        @else
                                            <span class="badge bg-secondary">Disabled</span>
                                        @endif
                                    </td>
                                    <td>{{ $account->users_count }}</td>
                                    <td>{{ $account->employees_count }}</td>
                                    <td>{{ $account->created_at->format('d/m/Y') }}</td>

                                       {{-- In accounts.blade.php, update the action buttons --}}
<td class="text-center">
    <div class="btn-group">
        <a href="{{ backpack_url('accounts/'.$account->id) }}" class="btn btn-sm btn-info" title="View Details">
            <i class="la la-eye"></i>
        </a>
        @if($account->status == 'active')
            <a href="{{ backpack_url('accounts/'.$account->id.'/suspend') }}" class="btn btn-sm btn-warning" onclick="return confirm('Suspend this account?')">
                <i class="la la-pause"></i>
            </a>
        @elseif($account->status == 'suspended')
            <a href="{{ backpack_url('accounts/'.$account->id.'/activate') }}" class="btn btn-sm btn-success" onclick="return confirm('Activate this account?')">
                <i class="la la-play"></i>
            </a>
        @endif
        @if($account->portal_enabled)
            <a href="{{ backpack_url('accounts/'.$account->id.'/disable-portal') }}" class="btn btn-sm btn-warning" onclick="return confirm('Disable portal access?')">
                <i class="la la-ban"></i>
            </a>
        @else
            <a href="{{ backpack_url('accounts/'.$account->id.'/enable-portal') }}" class="btn btn-sm btn-success" onclick="return confirm('Enable portal access?')">
                <i class="la la-check"></i>
            </a>
        @endif
    </div>
</td>

                                 </tr>
                                @empty
                                 <tr>
                                    <td colspan="10" class="text-center py-4">
                                        <i class="la la-inbox la-2x text-muted"></i>
                                        <p class="text-muted">No accounts found</p>
                                    </td>
                                 </tr>
                                @endforelse
                            </tbody>
                         </table>
                    </div>

                    <div class="mt-3">
                        {{ $accounts->withQueryString()->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
