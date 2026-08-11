<?Php
namespace app\Http\Controllers\Admin;

use Backpack\CRUD\app\Http\Controllers\AdminController;

use App\Models\Account;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends AdminController
{
    public function index()
    {
        $this->data['title'] = 'PayFlow Admin Dashboard';
        $this->data['breadcrumbs'] = [
            trans('backpack::crud.admin') => backpack_url('dashboard'),
            trans('backpack::base.dashboard') => false,
        ];

        // System Metrics
        $this->data['system'] = $this->getSystemMetrics();

        // User Metrics
        $this->data['users'] = $this->getUserMetrics();

        // Security Metrics
        $this->data['security'] = $this->getSecurityMetrics();

        // Database Metrics
        $this->data['database'] = $this->getDatabaseMetrics();

        // Account Metrics
        $this->data['accountStats'] = $this->getAccountStats();

        // Recent Activities
        $this->data['activities'] = $this->getRecentActivities();

        // System Health
        $this->data['systemHealth'] = $this->getSystemHealth();

        // Chart Data
        $this->data['chartData'] = $this->getChartData();

        // Pending Actions
        $this->data['pendingActions'] = $this->getPendingActions();

        return view('vendor.backpack.ui.dashboard', $this->data);
    }

    private function getSystemMetrics()
    {
        return [
            'cache_size' => $this->getCacheSize(),
            'php_version' => phpversion(),
            'laravel_version' => app()->version(),
            'load_avg' => function_exists('sys_getloadavg') ? round(sys_getloadavg()[0], 2) : 'N/A',
            'uptime' => @exec('uptime -p') ?: 'N/A',
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'N/A',
        ];
    }

    private function getUserMetrics()
    {
        return [
            'total' => User::count(),
            'active' => User::where('last_login', '>=', Carbon::now()->subDay())->count(),
            'new_today' => User::whereDate('created_at', Carbon::today())->count(),
            'banned' => User::where('is_banned', true)->count(),
            'admins' => User::whereHas('roles', function($q) {
                $q->where('name', 'Super Admin');
            })->count(),
            'unverified' => User::whereNull('email_verified_at')
                ->where('created_at', '<', Carbon::now()->subDay())
                ->count(),
        ];
    }

    private function getSecurityMetrics()
    {
        return [
            'failed_logins' => DB::table('failed_login_attempts')
                ->where('created_at', '>=', Carbon::now()->subDay())
                ->count(),
            'suspicious_ips' => DB::table('failed_login_attempts')
                ->select('ip_address', DB::raw('count(*) as attempts'))
                ->where('created_at', '>=', Carbon::now()->subHour())
                ->groupBy('ip_address')
                ->having('attempts', '>', 5)
                ->get(),
            'banned_ips' => DB::table('banned_ips')->count(),
        ];
    }

    private function getDatabaseMetrics()
    {
        try {
            $tables = DB::select("
                SELECT table_name AS `table`,
                round(((data_length + index_length) / 1024 / 1024), 2) `size_mb`
                FROM information_schema.TABLES
                WHERE table_schema = ?
                ORDER BY (data_length + index_length) DESC
            ", [config('database.connections.mysql.database')]);

            return [
                'size' => $tables,
                'total_size' => collect($tables)->sum('size_mb'),
                'tables_count' => count($tables),
            ];
        } catch (\Exception $e) {
            return [
                'size' => [],
                'total_size' => 0,
                'tables_count' => 0,
            ];
        }
    }

    private function getAccountStats()
    {
        return [
            'total' => Account::count(),
            'active' => Account::where('status', 'active')->count(),
            'suspended' => Account::where('status', 'suspended')->count(),
            'trial' => Account::where('status', 'trial')->count(),
            'portal_enabled' => Account::where('portal_enabled', true)->count(),
            'portal_disabled' => Account::where('portal_enabled', false)->count(),
            'premium' => Account::where('subscription_plan', 'premium')->count(),
            'basic' => Account::where('subscription_plan', 'basic')->count(),
            'mainland' => Account::where('region', 'mainland')->count(),
            'zanzibar' => Account::where('region', 'zanzibar')->count(),
        ];
    }

    private function getRecentActivities()
    {
        return Activity::with(['causer', 'subject'])
            ->latest()
            ->limit(20)
            ->get()
            ->map(function ($activity) {
                return [
                    'description' => $activity->description,
                    'causer' => $activity->causer?->name ?? 'System',
                    'subject_type' => class_basename($activity->subject_type ?? 'N/A'),
                    'time' => $activity->created_at->diffForHumans(),
                    'properties' => $activity->properties,
                    'event' => $activity->event ?? 'activity',
                ];
            });
    }

    private function getSystemHealth()
    {
        return [
            'cpu_load' => function_exists('sys_getloadavg') ? round(sys_getloadavg()[0], 2) : 'N/A',
            'memory_usage' => round(memory_get_usage(true) / 1048576, 2) . ' MB',
            'peak_memory' => round(memory_get_peak_usage(true) / 1048576, 2) . ' MB',
            'disk_free' => round(disk_free_space('/') / 1073741824, 2) . ' GB',
            'disk_total' => round(disk_total_space('/') / 1073741824, 2) . ' GB',
            'disk_usage_percent' => round((disk_total_space('/') - disk_free_space('/')) / disk_total_space('/') * 100, 1),
            'active_connections' => DB::select("SHOW STATUS WHERE `variable_name` = 'Threads_connected'")[0]->Value ?? 'N/A',
            'last_cron' => Cache::get('last_cron_run', 'Never'),
        ];
    }

    private function getChartData()
    {
        // User growth - last 30 days
        $userGrowth = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $userGrowth[] = [
                'date' => $date->format('M d'),
                'count' => User::whereDate('created_at', $date)->count(),
            ];
        }

        // Failed login attempts - last 24 hours
        $failedLogins = [];
        for ($i = 23; $i >= 0; $i--) {
            $hour = $i == 0 ? 'Now' : $i . 'h ago';
            $count = DB::table('failed_login_attempts')
                ->where('created_at', '>=', Carbon::now()->subHours($i + 1))
                ->where('created_at', '<', Carbon::now()->subHours($i))
                ->count();
            $failedLogins[] = [
                'hour' => $hour,
                'count' => $count,
            ];
        }

        // Account growth - last 30 days
        $accountGrowth = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $accountGrowth[] = [
                'date' => $date->format('M d'),
                'count' => Account::whereDate('created_at', $date)->count(),
            ];
        }

        return [
            'user_growth' => $userGrowth,
            'failed_logins' => $failedLogins,
            'account_growth' => $accountGrowth,
        ];
    }

    private function getPendingActions()
    {
        return [
            'unverified_accounts' => Account::whereDoesntHave('users', function($q) {
                $q->whereNotNull('email_verified_at');
            })->count(),
            'suspended_accounts' => Account::where('status', 'suspended')->count(),
            'accounts_no_employees' => Account::doesntHave('employees')->count(),
            'recent_signups' => Account::where('created_at', '>=', Carbon::now()->subDays(7))->count(),
        ];
    }

    private function getCacheSize()
    {
        $size = 0;
        $cachePath = storage_path('framework/cache');
        if (is_dir($cachePath)) {
            $files = glob($cachePath . '/*');
            foreach ($files as $file) {
                if (is_file($file)) {
                    $size += filesize($file);
                }
            }
        }
        return round($size / 1024, 2) . ' KB';
    }

    // Action Methods
    public function clearCache()
    {
        \Artisan::call('optimize:clear');
        activity()->log('Cache cleared manually by admin');
        \Alert::success('Cache cleared successfully')->flash();
        return redirect()->back();
    }

    public function blockUser($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_banned' => true]);

        DB::table('sessions')->where('user_id', $id)->delete();

        activity()
            ->causedBy(backpack_user())
            ->performedOn($user)
            ->log("User {$user->name} account banned");

        \Alert::success('User blocked successfully')->flash();
        return redirect()->back();
    }

    public function banIp($ip)
    {
        DB::table('banned_ips')->insert([
            'ip' => $ip,
            'banned_by' => backpack_user()->id,
            'reason' => 'Manual ban from dashboard',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        activity()
            ->causedBy(backpack_user())
            ->withProperties(['ip' => $ip])
            ->log("IP address {$ip} banned");

        \Alert::success('IP banned successfully')->flash();
        return redirect()->back();
    }
}
