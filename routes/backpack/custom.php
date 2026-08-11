<?php
// routes/backpack/custom.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AccountManagementController;
use App\Http\Controllers\Admin\UserCrudController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\Admin\SubscriptionManagementController;
use App\Http\Controllers\Admin\SystemOperationsController;
use App\Http\Controllers\Admin\AnnouncementManagementController;

// --------------------------
// Custom Backpack Routes
// --------------------------

Route::group([
    'prefix' => config('backpack.base.route_prefix'), // This will be 'chiefs/onebyone' in your case
    'middleware' => array_merge(
        (array) config('backpack.base.web_middleware', 'web'),
        (array) config('backpack.base.middleware_key', 'admin')
    ),
    'namespace' => 'App\Http\Controllers\Admin',
], function () {

    // ==========================================
    // MAIN DASHBOARD
    // ==========================================
    Route::get('dashboard', [DashboardController::class, 'index'])->name('backpack.dashboard');

    // Clear Cache Route
    Route::get('clear-cache', [DashboardController::class, 'clearCache'])->name('admin.clear.cache');

    // Block User Route
    Route::get('block-user/{id}', [DashboardController::class, 'blockUser'])->name('admin.block.user');

    // Ban IP Route
    Route::get('ban-ip/{ip}', [DashboardController::class, 'banIp'])->name('admin.ban.ip');

    // ==========================================
    // ACCOUNT MANAGEMENT DASHBOARD
    // ==========================================
    Route::get('account-dashboard', [AccountManagementController::class, 'dashboard'])->name('backpack.account-dashboard');
    Route::get('subscriptions', [SubscriptionManagementController::class, 'index'])->name('backpack.subscriptions');
    Route::put('subscriptions/plans/{plan}', [SubscriptionManagementController::class, 'updatePlan'])->name('backpack.subscriptions.plan.update');
    Route::post('subscriptions/payments/{payment}/review', [SubscriptionManagementController::class, 'review'])->name('backpack.subscriptions.review');
    Route::get('system-operations', [SystemOperationsController::class, 'index'])->name('backpack.system-operations');
    Route::get('system-operations/assets/export', [SystemOperationsController::class, 'exportAssets'])->name('backpack.assets.export');
    Route::post('system-operations/assets/import', [SystemOperationsController::class, 'importAssets'])->name('backpack.assets.import');
    Route::get('announcements', [AnnouncementManagementController::class, 'index'])->name('backpack.announcements');
    Route::post('announcements', [AnnouncementManagementController::class, 'publish'])->name('backpack.announcements.publish');

    // ==========================================
    // ACCOUNT MANAGEMENT CRUD
    // ==========================================
    Route::get('accounts', [AccountManagementController::class, 'accounts'])->name('backpack.accounts.index');
    Route::get('accounts/{id}', [AccountManagementController::class, 'showAccount'])->name('backpack.accounts.show');
    Route::get('accounts/{id}/enable-portal', [AccountManagementController::class, 'enablePortal'])->name('backpack.accounts.enable-portal');
    Route::get('accounts/{id}/disable-portal', [AccountManagementController::class, 'disablePortal'])->name('backpack.accounts.disable-portal');
    Route::get('accounts/{id}/suspend', [AccountManagementController::class, 'suspendAccount'])->name('backpack.accounts.suspend');
    Route::get('accounts/{id}/activate', [AccountManagementController::class, 'activateAccount'])->name('backpack.accounts.activate');

    // ==========================================
    // USER MANAGEMENT (Existing)
    // ==========================================
    Route::crud('user-crud-controller', 'UserCrudControllerCrudController');
    Route::crud('admin', 'AdminCrudController');
    Route::crud('user', 'UserCrudController');
    Route::get('user/locations', [UserCrudController::class, 'showLocations'])->name('user.locations');

    // ==========================================
    // FINANCIAL DASHBOARD
    // ==========================================
    Route::crud('financial-dashboard', 'FinancialDashboardCrudController');

    // ==========================================
    // CUSTOM USER ROUTES
    // ==========================================
    Route::get('custom-users', 'CustomUserController@index');
    Route::get('custom-users/{uuid}', 'CustomUserController@show');

    // ==========================================
    // MAINTENANCE MODE
    // ==========================================
    Route::post('toggle-maintenance', [MaintenanceController::class, 'toggle'])->name('backpack.toggle-maintenance');
});

/**
 * DO NOT ADD ANYTHING HERE.
 */
