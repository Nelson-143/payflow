<?php
// app/Http/Controllers/Admin/AccountManagementController.php

namespace App\Http\Controllers\Admin;

use Backpack\CRUD\app\Http\Controllers\AdminController;
use App\Models\Account;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AccountManagementController extends AdminController
{
   /**
     * Account Management Dashboard.
     */
    public function dashboard()
    {
        $this->data['title'] = 'Account Management Dashboard';
        $this->data['breadcrumbs'] = [
            trans('backpack::crud.admin') => backpack_url('dashboard'),
            'Account Management' => false,
        ];

        // Account Statistics
        $this->data['accountStats'] = [
            'total' => Account::count(),
            'active' => Account::where('status', 'active')->count(),
            'suspended' => Account::where('status', 'suspended')->count(),
            'trial' => Account::where('status', 'trial')->count(),
            'portal_enabled' => Account::where('portal_enabled', true)->count(),
            'portal_disabled' => Account::where('portal_enabled', false)->count(),
            'mainland' => Account::where('region', 'mainland')->count(),
            'zanzibar' => Account::where('region', 'zanzibar')->count(),
            'premium' => Account::where('subscription_plan', 'premium')->count(),
            'basic' => Account::where('subscription_plan', 'basic')->count(),
        ];

        // Recent Accounts
        $this->data['recentAccounts'] = Account::withCount('users')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Account Growth (Last 30 days)
        $this->data['accountGrowth'] = $this->getAccountGrowth();

        // User Statistics across all accounts
        $this->data['userStats'] = [
            'total' => User::count(),
            'active_24h' => User::where('last_login', '>=', Carbon::now()->subDay())->count(),
            'new_today' => User::whereDate('created_at', Carbon::today())->count(),
            'banned' => User::where('is_banned', true)->count(),
            'unverified' => User::whereNull('email_verified_at')->count(),
        ];

        // System Health
        $this->data['systemHealth'] = $this->getSystemHealth();

        // Recent Activity
        $this->data['recentActivity'] = $this->getRecentActivity();

        return view('vendor.backpack.ui.account-dashboard', $this->data);
    }

    /**
     * Display all accounts with filters.
     */
    public function accounts(Request $request)
    {
        $this->data['title'] = 'All Accounts';
        $this->data['breadcrumbs'] = [
            trans('backpack::crud.admin') => backpack_url('dashboard'),
            'Account Management' => backpack_url('accounts'),
            'All Accounts' => false,
        ];

        $query = Account::withCount(['users', 'employees']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('registration_number', 'like', "%{$search}%")
                  ->orWhere('tax_id', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('region')) {
            $query->where('region', $request->region);
        }

        if ($request->filled('portal')) {
            $query->where('portal_enabled', $request->portal == 'enabled');
        }

        $this->data['accounts'] = $query->orderBy('created_at', 'desc')
            ->paginate(min(max((int) $request->get('perPage', 15), 10), 100));

        return view('vendor.backpack.ui.accounts', $this->data);
    }

    /**
     * Show single account details.
     */
    public function showAccount($id)
    {
        $this->data['account'] = Account::withCount([
                'users', 'branches', 'employees',
                'employees as active_employees_count' => fn ($query) => $query->where('employment_status', 'active'),
                'employees as on_leave_employees_count' => fn ($query) => $query->where('employment_status', 'on_leave'),
                'employees as terminated_employees_count' => fn ($query) => $query->where('employment_status', 'terminated'),
                'users as active_users_count' => fn ($query) => $query->where('last_login', '>=', Carbon::now()->subDay()),
                'users as banned_users_count' => fn ($query) => $query->where('is_banned', true),
            ])
            ->findOrFail($id);

        $this->data['title'] = 'Account Details: ' . $this->data['account']->name;
        $this->data['breadcrumbs'] = [
            trans('backpack::crud.admin') => backpack_url('dashboard'),
            'Account Management' => backpack_url('accounts'),
            $this->data['account']->name => false,
        ];

        // Get recent activity for this account
        $this->data['recentActivity'] = DB::table('audit_logs')
            ->leftJoin('users', function ($join) use ($id) {
                $join->on('users.id', '=', 'audit_logs.user_id')->where('users.account_id', '=', $id);
            })
            ->where('audit_logs.account_id', $id)
            ->select('audit_logs.*', 'users.name as user_name')
            ->orderBy('audit_logs.created_at', 'desc')
            ->limit(20)
            ->get();

        // Get employee statistics
        $this->data['employeeStats'] = [
            'total' => $this->data['account']->employees_count,
            'active' => $this->data['account']->active_employees_count,
            'on_leave' => $this->data['account']->on_leave_employees_count,
            'terminated' => $this->data['account']->terminated_employees_count,
        ];

        // Get user statistics
        $this->data['userStats'] = [
            'total' => $this->data['account']->users_count,
            'active_24h' => $this->data['account']->active_users_count,
            'banned' => $this->data['account']->banned_users_count,
        ];

        return view('vendor.backpack.ui.account-show', $this->data);
    }

    /**
     * Enable portal access for account.
     */
    public function enablePortal($id)
    {
        $account = Account::findOrFail($id);

        $account->portal_enabled = true;
        $account->portal_enabled_at = now();
        $account->portal_enabled_by = backpack_user()->id;
        $account->save();

        DB::table('audit_logs')->insert([
            'account_id' => $account->id,
            'user_id' => backpack_user()->id,
            'action' => 'portal_enabled',
            'model_type' => 'Account',
            'model_id' => $account->id,
            'description' => "Enabled portal access for account: {$account->name}",
            'ip_address' => request()->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        \Alert::success("Portal access enabled for {$account->name}. They can now create employee user accounts.")->flash();
        return redirect()->back();
    }

    /**
     * Disable portal access for account.
     */
    public function disablePortal($id)
    {
        $account = Account::findOrFail($id);

        // Check if there are active portal users
        if ($account->users()->whereNotNull('employee_id')->count() > 0) {
            \Alert::warning("Cannot disable portal access. Account has active portal users. Please revoke their access first.")->flash();
            return redirect()->back();
        }

        $account->portal_enabled = false;
        $account->portal_enabled_at = null;
        $account->portal_enabled_by = null;
        $account->save();

        DB::table('audit_logs')->insert([
            'account_id' => $account->id,
            'user_id' => backpack_user()->id,
            'action' => 'portal_disabled',
            'model_type' => 'Account',
            'model_id' => $account->id,
            'description' => "Disabled portal access for account: {$account->name}",
            'ip_address' => request()->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        \Alert::warning("Portal access disabled for {$account->name}. Employees cannot log in.")->flash();
        return redirect()->back();
    }

    /**
     * Suspend account.
     */
    public function suspendAccount($id)
    {
        $account = Account::findOrFail($id);

        $account->status = 'suspended';
        $account->save();

        DB::table('audit_logs')->insert([
            'account_id' => $account->id,
            'user_id' => backpack_user()->id,
            'action' => 'account_suspended',
            'model_type' => 'Account',
            'model_id' => $account->id,
            'description' => "Suspended account: {$account->name}",
            'ip_address' => request()->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        \Alert::warning("Account {$account->name} has been suspended")->flash();
        return redirect()->back();
    }

    /**
     * Activate account.
     */
    public function activateAccount($id)
    {
        $account = Account::findOrFail($id);

        $account->status = 'active';
        $account->save();

        DB::table('audit_logs')->insert([
            'account_id' => $account->id,
            'user_id' => backpack_user()->id,
            'action' => 'account_activated',
            'model_type' => 'Account',
            'model_id' => $account->id,
            'description' => "Activated account: {$account->name}",
            'ip_address' => request()->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        \Alert::success("Account {$account->name} has been activated")->flash();
        return redirect()->back();
    }

    /**
     * Get account growth data for chart.
     */
    private function getAccountGrowth()
    {
        $growth = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $growth[] = [
                'date' => $date->format('M d'),
                'count' => Account::whereDate('created_at', $date)->count(),
            ];
        }
        return $growth;
    }

    /**
     * Get system health metrics.
     */
    private function getSystemHealth()
    {
        return [
            'cpu_load' => function_exists('sys_getloadavg') ? round(sys_getloadavg()[0], 2) : 'N/A',
            'memory_usage' => round(memory_get_usage(true) / 1048576, 2) . ' MB',
            'disk_space' => round(disk_free_space('/') / 1073741824, 2) . ' GB free',
            'php_version' => phpversion(),
            'laravel_version' => app()->version(),
        ];
    }

    /**
     * Get recent activity across all accounts.
     */
    private function getRecentActivity()
    {
        return DB::table('audit_logs')
            ->leftJoin('users', 'users.id', '=', 'audit_logs.user_id')
            ->select('audit_logs.*', 'users.name as user_name')
            ->orderBy('audit_logs.created_at', 'desc')
            ->limit(15)
            ->get();
    }
}
