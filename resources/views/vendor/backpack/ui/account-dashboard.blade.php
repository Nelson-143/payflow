{{-- resources/views/vendor/backpack/ui/account-dashboard.blade.php --}}
@extends(backpack_view('blank'))

@section('content')
<div class="container-fluid">
    <!-- Header Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="d-flex justify-content-center align-items-center mb-3">
                        <span class="bg-primary bg-opacity-10 rounded-circle p-3">
                            <i class="la la-building fa-2x text-primary"></i>
                        </span>
                    </div>
                    <h3 class="mb-0 font-weight-bold">{{ $accountStats['total'] }}</h3>
                    <p class="text-muted text-uppercase small">Total Accounts</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="d-flex justify-content-center align-items-center mb-3">
                        <span class="bg-success bg-opacity-10 rounded-circle p-3">
                            <i class="la la-check-circle fa-2x text-success"></i>
                        </span>
                    </div>
                    <h3 class="mb-0 font-weight-bold">{{ $accountStats['active'] }}</h3>
                    <p class="text-muted text-uppercase small">Active Accounts</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="d-flex justify-content-center align-items-center mb-3">
                        <span class="bg-warning bg-opacity-10 rounded-circle p-3">
                            <i class="la la-clock fa-2x text-warning"></i>
                        </span>
                    </div>
                    <h3 class="mb-0 font-weight-bold">{{ $accountStats['trial'] }}</h3>
                    <p class="text-muted text-uppercase small">Trial Accounts</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="d-flex justify-content-center align-items-center mb-3">
                        <span class="bg-danger bg-opacity-10 rounded-circle p-3">
                            <i class="la la-ban fa-2x text-danger"></i>
                        </span>
                    </div>
                    <h3 class="mb-0 font-weight-bold">{{ $accountStats['suspended'] }}</h3>
                    <p class="text-muted text-uppercase small">Suspended Accounts</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Account Statistics Row -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <i class="la la-chart-line"></i> Account Overview
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card bg-light border-0 mb-3">
                                <div class="card-body text-center">
                                    <h5 class="text-muted">Portal Access</h5>
                                    <div class="d-flex justify-content-around mt-3">
                                        <div>
                                            <h4 class="text-success">{{ $accountStats['portal_enabled'] }}</h4>
                                            <small>Enabled</small>
                                        </div>
                                        <div>
                                            <h4 class="text-secondary">{{ $accountStats['portal_disabled'] }}</h4>
                                            <small>Disabled</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light border-0 mb-3">
                                <div class="card-body text-center">
                                    <h5 class="text-muted">Region Distribution</h5>
                                    <div class="d-flex justify-content-around mt-3">
                                        <div>
                                            <h4 class="text-info">{{ $accountStats['mainland'] }}</h4>
                                            <small>Mainland</small>
                                        </div>
                                        <div>
                                            <h4 class="text-warning">{{ $accountStats['zanzibar'] }}</h4>
                                            <small>Zanzibar</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-12">
                            <div class="card bg-light border-0">
                                <div class="card-body text-center">
                                    <h5 class="text-muted">Subscription Plans</h5>
                                    <div class="d-flex justify-content-around mt-3">
                                        <div>
                                            <h4 class="text-primary">{{ $accountStats['premium'] }}</h4>
                                            <small>Premium</small>
                                        </div>
                                        <div>
                                            <h4 class="text-secondary">{{ $accountStats['basic'] }}</h4>
                                            <small>Basic</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-success text-white">
                    <i class="la la-users"></i> User Statistics
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card bg-light border-0">
                                <div class="card-body text-center">
                                    <h1 class="display-4 mb-0">{{ $userStats['total'] }}</h1>
                                    <p class="text-muted small">Total Users</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card bg-light border-0">
                                <div class="card-body text-center">
                                    <h1 class="display-4 mb-0">{{ $userStats['active_24h'] }}</h1>
                                    <p class="text-muted small">Active (24h)</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card bg-light border-0">
                                <div class="card-body text-center">
                                    <h1 class="display-4 mb-0">{{ $userStats['new_today'] }}</h1>
                                    <p class="text-muted small">New Today</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card bg-light border-0">
                                <div class="card-body text-center">
                                    <h1 class="display-4 mb-0 {{ $userStats['unverified'] > 0 ? 'text-warning' : '' }}">
                                        {{ $userStats['unverified'] }}
                                    </h1>
                                    <p class="text-muted small">Unverified</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Account Growth Chart -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-info text-white">
                    <i class="la la-chart-line"></i> Account Growth (Last 30 Days)
                </div>
                <div class="card-body">
                    <canvas id="accountGrowthChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Accounts Table -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                    <div>
                        <i class="la la-list"></i> Recent Accounts
                    </div>
                    <a href="{{ backpack_url('admin/accounts') }}" class="btn btn-sm btn-light">
                        <i class="la la-eye"></i> View All
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="thead-light">
                                 <tr class="table-light">
                                    <th>Account Name</th>
                                    <th>Region</th>
                                    <th>Status</th>
                                    <th>Portal Access</th>
                                    <th>Users</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                 </thead>
                            <tbody>
                                @foreach($recentAccounts as $account)
                                 <tr>
                                     <td>
                                        <div class="fw-bold">{{ $account->name }}</div>
                                        <div class="text-muted small">{{ $account->email ?? 'No email' }}</div>
                                     </td>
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
                                     <td>{{ $account->created_at->format('d/m/Y') }}</td>
                                     <td>
                                        <a href="{{ backpack_url('admin/accounts/'.$account->id) }}" class="btn btn-sm btn-info">
                                            <i class="la la-eye"></i>
                                        </a>
                                        @if($account->portal_enabled)
                                            <a href="{{ backpack_url('admin/accounts/'.$account->id.'/disable-portal') }}" class="btn btn-sm btn-warning" onclick="return confirm('Disable portal access for this account?')">
                                                <i class="la la-ban"></i>
                                            </a>
                                        @else
                                            <a href="{{ backpack_url('admin/accounts/'.$account->id.'/enable-portal') }}" class="btn btn-sm btn-success" onclick="return confirm('Enable portal access for this account?')">
                                                <i class="la la-check"></i>
                                            </a>
                                        @endif
                                     </td>
                                 </tr>
                                @endforeach
                            </tbody>
                         </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Health & Recent Activity -->
    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white">
                    <i class="la la-server"></i> System Health
                </div>
                <div class="card-body">
                    @foreach($systemHealth as $metric => $value)
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">{{ ucfirst(str_replace('_', ' ', $metric)) }}</span>
                        <span class="fw-bold">{{ $value }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white">
                    <i class="la la-history"></i> Recent Activity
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
                                     <td>{{ $activity->user_name }}</td>
                                     <td>{{ $activity->action }}</td>
                                     <td>{{ Str::limit($activity->description, 50) }}</td>
                                 </tr>
                                @empty
                                 <tr>
                                    <td colspan="4" class="text-center text-muted">No recent activity</td>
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
@endsection

@push('after_scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Account Growth Chart
    const growthData = @json($accountGrowth);

    new Chart(document.getElementById('accountGrowthChart'), {
        type: 'line',
        data: {
            labels: growthData.map(item => item.date),
            datasets: [{
                label: 'New Accounts',
                data: growthData.map(item => item.count),
                borderColor: '#17a2b8',
                backgroundColor: 'rgba(23, 162, 184, 0.1)',
                borderWidth: 2,
                pointRadius: 3,
                pointBackgroundColor: '#17a2b8',
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>
@endpush
