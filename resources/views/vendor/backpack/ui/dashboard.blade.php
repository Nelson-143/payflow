{{-- resources/views/vendor/backpack/ui/dashboard.blade.php --}}
@extends(backpack_view('blank'))

@section('content')
<div class="container-fluid">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm bg-gradient-primary text-white">
                <div class="card-body">
                    <h2 class="mb-2">Welcome back, {{ backpack_user()->name }}!</h2>
                    <p class="mb-0 opacity-75">Admin Dashboard - Manage all accounts and monitor system health.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Row -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-0 text-uppercase small">Total Accounts</p>
                            <h2 class="mb-0">{{ $accountStats['total'] }}</h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                            <i class="la la-building fa-2x text-primary"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ backpack_url('accounts') }}" class="small text-primary">View All →</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-0 text-uppercase small">Total Users</p>
                            <h2 class="mb-0">{{ $users['total'] }}</h2>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-circle p-3">
                            <i class="la la-users fa-2x text-success"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="small text-muted">+{{ $users['new_today'] }} today</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-0 text-uppercase small">Portal Enabled</p>
                            <h2 class="mb-0">{{ $accountStats['portal_enabled'] }}</h2>
                        </div>
                        <div class="bg-info bg-opacity-10 rounded-circle p-3">
                            <i class="la la-check-circle fa-2x text-info"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="small text-muted">{{ $accountStats['portal_disabled'] }} disabled</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-0 text-uppercase small">Failed Logins (24h)</p>
                            <h2 class="mb-0 {{ $security['failed_logins'] > 10 ? 'text-danger' : '' }}">{{ $security['failed_logins'] }}</h2>
                        </div>
                        <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                            <i class="la la-exclamation-triangle fa-2x text-danger"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="#" class="small text-danger">View Security →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Cards -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Quick Navigation</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="{{ backpack_url('accounts') }}" class="text-decoration-none">
                                <div class="card border-0 shadow-sm bg-light h-100">
                                    <div class="card-body text-center">
                                        <i class="la la-building la-2x text-primary mb-2"></i>
                                        <h6 class="mb-0">Account Management</h6>
                                        <small class="text-muted">Manage all accounts</small>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="#" class="text-decoration-none">
                                <div class="card border-0 shadow-sm bg-light h-100">
                                    <div class="card-body text-center">
                                        <i class="la la-shield-alt la-2x text-success mb-2"></i>
                                        <h6 class="mb-0">Security Center</h6>
                                        <small class="text-muted">Monitor security</small>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="#" class="text-decoration-none">
                                <div class="card border-0 shadow-sm bg-light h-100">
                                    <div class="card-body text-center">
                                        <i class="la la-history la-2x text-info mb-2"></i>
                                        <h6 class="mb-0">Activity Logs</h6>
                                        <small class="text-muted">View system logs</small>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="#" class="text-decoration-none">
                                <div class="card border-0 shadow-sm bg-light h-100">
                                    <div class="card-body text-center">
                                        <i class="la la-chart-line la-2x text-warning mb-2"></i>
                                        <h6 class="mb-0">Reports</h6>
                                        <small class="text-muted">Generate reports</small>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <i class="la la-chart-line"></i> Account Growth (Last 30 Days)
                </div>
                <div class="card-body">
                    <canvas id="accountGrowthChart" height="250"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-success text-white">
                    <i class="la la-chart-line"></i> User Growth (Last 30 Days)
                </div>
                <div class="card-body">
                    <canvas id="userGrowthChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- System Health & Security Row -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-info text-white">
                    <i class="la la-server"></i> System Health
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($systemHealth as $metric => $value)
                        <div class="col-md-6 mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">{{ ucfirst(str_replace('_', ' ', $metric)) }}</span>
                                <span class="fw-bold">{{ $value }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <a href="{{ route('admin.clear.cache') }}" class="btn btn-sm btn-outline-primary">
                            <i class="la la-broom"></i> Clear Cache
                        </a>
                        <span class="text-muted small">Last cron: {{ $systemHealth['last_cron'] }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-danger text-white">
                    <i class="la la-shield-alt"></i> Security Alerts
                </div>
                <div class="card-body">
                    @if(count($security['suspicious_ips']) > 0)
                        <div class="alert alert-danger">
                            <h6><i class="la la-exclamation-triangle"></i> Suspicious Activity Detected!</h6>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                         <tr class="table-light">
                                            <th>IP Address</th>
                                            <th>Attempts</th>
                                            <th>Action</th>
                                         </thead>
                                    <tbody>
                                        @foreach($security['suspicious_ips'] as $ip)
                                          <tr class="table-light">
                                             .<td><code>{{ $ip->ip_address }}</code></td>
                                             .<td><span class="badge bg-danger">{{ $ip->attempts }}</span></td>
                                             .<td>
                                                <a href="{{ route('admin.ban.ip', $ip->ip_address) }}" class="btn btn-xs btn-danger" onclick="return confirm('Ban this IP?')">
                                                    <i class="la la-ban"></i> Ban
                                                </a>
                                             </td>
                                          </tr>
                                        @endforeach
                                    </tbody>
                                 </table>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-success">
                            <i class="la la-check-circle"></i> No suspicious activity detected
                        </div>
                    @endif

                    <div class="row mt-3">
                        <div class="col-6">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h3 class="mb-0 {{ $security['failed_logins'] > 10 ? 'text-danger' : '' }}">
                                        {{ $security['failed_logins'] }}
                                    </h3>
                                    <small class="text-muted">Failed Logins (24h)</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h3 class="mb-0">{{ $security['banned_ips'] }}</h3>
                                    <small class="text-muted">Banned IPs</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Failed Login Chart -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-warning text-white">
                    <i class="la la-chart-bar"></i> Failed Login Attempts (Last 24 Hours)
                </div>
                <div class="card-body">
                    <canvas id="failedLoginChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity & Pending Actions -->
    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                    <div>
                        <i class="la la-history"></i> Recent Activity
                    </div>
                    <input type="text" id="activity-search" class="form-control form-control-sm w-25" placeholder="Search...">
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="activity-table">
                            <thead class="thead-light">
                                 <tr class="table-light">
                                    <th>Time</th>
                                    <th>User</th>
                                    <th>Action</th>
                                    <th>Details</th>
                                 </thead>
                            <tbody>
                                @forelse($activities as $activity)
                                  <tr class="table-light">
                                     .<td>{{ $activity['time'] }}</td>
                                     .<td>{{ $activity['causer'] }}</td>
                                     .<td>
                                        <span class="badge bg-{{ $activity['event'] == 'failed_login' ? 'danger' : ($activity['event'] == 'login' ? 'success' : 'primary') }}">
                                            {{ $activity['event'] ?? 'activity' }}
                                        </span>
                                     </td>
                                     .<td>{{ Str::limit($activity['description'], 80) }}</td>
                                  </tr>
                                @empty
                                  <tr class="table-light">
                                     .<td colspan="4" class="text-center text-muted">No recent activity</td>
                                  </tr>
                                @endforelse
                            </tbody>
                         </table>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="#" class="btn btn-sm btn-primary">View All Activity</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white">
                    <i class="la la-tasks"></i> Pending Actions
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <a href="{{ backpack_url('accounts') }}?status=trial" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            Trial Accounts
                            <span class="badge bg-warning rounded-pill">{{ $pendingActions['unverified_accounts'] }}</span>
                        </a>
                        <a href="{{ backpack_url('accounts') }}?status=suspended" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            Suspended Accounts
                            <span class="badge bg-danger rounded-pill">{{ $pendingActions['suspended_accounts'] }}</span>
                        </a>
                        <a href="{{ backpack_url('accounts') }}?employees=0" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            Accounts with No Employees
                            <span class="badge bg-secondary rounded-pill">{{ $pendingActions['accounts_no_employees'] }}</span>
                        </a>
                        <a href="{{ backpack_url('accounts') }}?created=7days" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            New Accounts (7 days)
                            <span class="badge bg-success rounded-pill">{{ $pendingActions['recent_signups'] }}</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-3">
                <div class="card-header bg-dark text-white">
                    <i class="la la-database"></i> Database Overview
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total Size</span>
                        <span class="fw-bold">{{ number_format($database['total_size'], 2) }} MB</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Tables Count</span>
                        <span class="fw-bold">{{ $database['tables_count'] }}</span>
                    </div>
                    <div class="progress mt-2" style="height: 8px;">
                        @php
                            $diskUsage = $systemHealth['disk_usage_percent'] ?? 0;
                        @endphp
                        <div class="progress-bar bg-{{ $diskUsage > 80 ? 'danger' : ($diskUsage > 60 ? 'warning' : 'success') }}"
                             style="width: {{ $diskUsage }}%"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <span class="text-muted small">Disk Usage</span>
                        <span class="small">{{ $diskUsage }}%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('after_styles')
<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .table-hover tbody tr:hover {
        background-color: rgba(0,0,0,0.03);
    }
    .list-group-item-action:hover {
        background-color: rgba(0,0,0,0.02);
    }
</style>
@endpush

@push('after_scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(document).ready(function() {
        // Activity table search
        $("#activity-search").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#activity-table tbody tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
    });

    // Account Growth Chart
    const accountGrowth = @json($chartData['account_growth']);
    new Chart(document.getElementById('accountGrowthChart'), {
        type: 'line',
        data: {
            labels: accountGrowth.map(item => item.date),
            datasets: [{
                label: 'New Accounts',
                data: accountGrowth.map(item => item.count),
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                borderWidth: 2,
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' }
            }
        }
    });

    // User Growth Chart
    const userGrowth = @json($chartData['user_growth']);
    new Chart(document.getElementById('userGrowthChart'), {
        type: 'line',
        data: {
            labels: userGrowth.map(item => item.date),
            datasets: [{
                label: 'New Users',
                data: userGrowth.map(item => item.count),
                borderColor: '#22c55e',
                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                borderWidth: 2,
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' }
            }
        }
    });

    // Failed Login Chart
    const failedLogins = @json($chartData['failed_logins']);
    new Chart(document.getElementById('failedLoginChart'), {
        type: 'bar',
        data: {
            labels: failedLogins.map(item => item.hour),
            datasets: [{
                label: 'Failed Login Attempts',
                data: failedLogins.map(item => item.count),
                backgroundColor: 'rgba(220, 38, 38, 0.5)',
                borderColor: '#dc2626',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endpush
