{{-- resources/views/vendor/backpack/ui/account-show.blade.php --}}
@extends(backpack_view('blank'))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <i class="la la-building"></i> Account Details: {{ $account->name }}
                    <div class="float-end">
                        <a href="{{ backpack_url('admin/accounts') }}" class="btn btn-sm btn-light">
                            <i class="la la-arrow-left"></i> Back to Accounts
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Company Information</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td class="fw-bold" style="width: 150px">Company Name</td>
                                            <td>{{ $account->name }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Registration Number</td>
                                            <td>{{ $account->registration_number ?? '—' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">TIN</td>
                                            <td>{{ $account->tax_id ?? '—' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Email</td>
                                            <td>{{ $account->email ?? '—' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Phone</td>
                                            <td>{{ $account->phone ?? '—' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Address</td>
                                            <td>{{ $account->address ?? '—' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Region</td>
                                            <td>
                                                <span class="badge bg-{{ $account->region == 'mainland' ? 'info' : 'warning' }}">
                                                    {{ ucfirst($account->region) }}
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Account Status</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td class="fw-bold" style="width: 150px">Status</td>
                                            <td>
                                                @if($account->status == 'active')
                                                    <span class="badge bg-success">Active</span>
                                                @elseif($account->status == 'suspended')
                                                    <span class="badge bg-danger">Suspended</span>
                                                @else
                                                    <span class="badge bg-warning">Trial</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Subscription Plan</td>
                                            <td>{{ ucfirst($account->subscription_plan) }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Portal Access</td>
                                            <td>
                                                @if($account->portal_enabled)
                                                    <span class="badge bg-success">Enabled</span>
                                                    <small class="text-muted d-block">
                                                        Enabled: {{ $account->portal_enabled_at->format('d/m/Y H:i') }}
                                                    </small>
                                                @else
                                                    <span class="badge bg-secondary">Disabled</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Shifts Enabled</td>
                                            <td>
                                                @if($account->shifts_enabled)
                                                    <span class="badge bg-success">Yes</span>
                                                @else
                                                    <span class="badge bg-secondary">No</span>
                                                @endif
                                               </tr>
                                         ,<tr>
                                            <td class="fw-bold">Created At</td>
                                            <td>{{ $account->created_at->format('d/m/Y H:i:s') }}</td>
                                         </tr>
                                         <tr>
                                            <td class="fw-bold">Last Updated</td>
                                            <td>{{ $account->updated_at->format('d/m/Y H:i:s') }}</td>
                                         </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Employee Statistics</h5>
                                </div>
                                <div class="card-body">
                                    <div class="text-center mb-3">
                                        <h1 class="display-4">{{ $employeeStats['total'] }}</h1>
                                        <p class="text-muted">Total Employees</p>
                                    </div>
                                    <div class="row">
                                        <div class="col-6 text-center">
                                            <h4 class="text-success">{{ $employeeStats['active'] }}</h4>
                                            <small>Active</small>
                                        </div>
                                        <div class="col-6 text-center">
                                            <h4 class="text-warning">{{ $employeeStats['on_leave'] }}</h4>
                                            <small>On Leave</small>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-12 text-center">
                                            <h4 class="text-danger">{{ $employeeStats['terminated'] }}</h4>
                                            <small>Terminated</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">User Statistics</h5>
                                </div>
                                <div class="card-body">
                                    <div class="text-center mb-3">
                                        <h1 class="display-4">{{ $userStats['total'] }}</h1>
                                        <p class="text-muted">Total Users</p>
                                    </div>
                                    <div class="row">
                                        <div class="col-6 text-center">
                                            <h4>{{ $userStats['active_24h'] }}</h4>
                                            <small>Active (24h)</small>
                                        </div>
                                        <div class="col-6 text-center">
                                            <h4>{{ $userStats['banned'] }}</h4>
                                            <small>Banned</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Quick Actions</h5>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        @if($account->portal_enabled)
                                            <a href="{{ backpack_url('admin/accounts/'.$account->id.'/disable-portal') }}" class="btn btn-warning" onclick="return confirm('Disable portal access for this account?')">
                                                <i class="la la-ban"></i> Disable Portal Access
                                            </a>
                                        @else
                                            <a href="{{ backpack_url('admin/accounts/'.$account->id.'/enable-portal') }}" class="btn btn-success" onclick="return confirm('Enable portal access for this account?')">
                                                <i class="la la-check"></i> Enable Portal Access
                                            </a>
                                        @endif

                                        @if($account->status == 'active')
                                            <a href="{{ backpack_url('admin/accounts/'.$account->id.'/suspend') }}" class="btn btn-danger" onclick="return confirm('Suspend this account?')">
                                                <i class="la la-pause"></i> Suspend Account
                                            </a>
                                        @elseif($account->status == 'suspended')
                                            <a href="{{ backpack_url('admin/accounts/'.$account->id.'/activate') }}" class="btn btn-success" onclick="return confirm('Activate this account?')">
                                                <i class="la la-play"></i> Activate Account
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Recent Activity</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="thead-light">
                                         <tr class="table-light">
                                            <th>Time</th>
                                            <th>User</th>
                                            <th>Action</th>
                                            <th>Details</th>
                                         </thead>
                                    <tbody>
                                        @forelse($recentActivity as $activity)
                                          <tr>
                                              <td>{{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}</td>
                                              <td>{{ $activity->user_name ?? 'System' }}</td>
                                              <td>{{ $activity->action }}</td>
                                              <td>{{ Str::limit($activity->description, 80) }}</td>
                                          </tr>
                                        @empty
                                          <tr>
                                              <td colspan="4" class="text-center text-muted">No activity recorded</td>
                                          </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
