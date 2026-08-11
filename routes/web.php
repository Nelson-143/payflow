<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\Dashboards\CategoryController;
use App\Http\Controllers\Dashboards\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\Order\DueOrderController;
use App\Http\Controllers\Order\OrderCompleteController;
use App\Http\Controllers\Order\OrderPendingController;
use App\Http\Controllers\Order\OrderController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\Product\ProductController;
use App\Http\Controllers\Product\ProductExportController;
use App\Http\Controllers\Product\ProductImportController;
use App\Http\Controllers\Profile\ProfileController;
use App\Http\Controllers\Purchase\PurchaseController;
use App\Http\Controllers\Quotation\QuotationController;
use App\Http\Controllers\Supplier\SupplierController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FinAssistController;
use App\Http\Controllers\DebtsController;
use App\Http\Controllers\GamificationController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\BudgetCategoryController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TranslationController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\AdsGeneratorController;
use App\Http\Controllers\ProfileCurrencyController;
use App\Http\Controllers\LiabilityController;
use App\Livewire\CreateOrder;
use App\Livewire\ShelfProducts;
use App\Livewire\LocationSetup;
use App\Livewire\Locations;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\EmployeeImportController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\LeaveApplicationController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LeaveEncashmentController;
use App\Http\Controllers\LoanTypeController;
use App\Http\Controllers\SalaryComponentController;
use App\Http\Controllers\EmployeeSalaryManagementController;
use App\Http\Controllers\DeductionController;
use App\Http\Controllers\ContributionController;
use App\Http\Controllers\SalaryAdvanceController;
use App\Http\Controllers\SalaryBreakdownController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AttendanceModeController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\AttendanceDeviceController;
use App\Http\Controllers\BiometricDeviceController;
use App\Http\Controllers\OvertimeController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\EmployeeShiftController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PayslipTemplateController;
use App\Http\Controllers\PayslipManagerController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AnnouncementController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==================== PUBLIC ROUTES ====================
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('role.redirect');
    }
    return view('front.about_master');
})->name('home');

Route::get('/about-us', fn() => view('front.habout'))->name('habout.route');
Route::get('/contact', fn() => view('front.contact'))->name('contact.route');
Route::get('/our-pricing', fn() => view('front.price'))->name('price.route');
Route::get('/our-services', fn() => view('front.service'))->name('service.route');
Route::get('/our-team', fn() => view('front.team'))->name('team.route');
Route::get('/terms-policy', fn() => view('terms&policy.index'))->name('index.route');

Route::get('/change-locale/{locale}', [LocaleController::class, 'change'])->name('change-locale');
Route::post('/translate', [TranslationController::class, 'translate'])->name('translate');

require __DIR__.'/auth.php';

// ==================== AUTHENTICATED ROUTES ====================
Route::middleware(['auth', 'verified', 'throttle:web'])->group(function () {

    Route::post('/announcements/{announcementUuid}/dismiss', [AnnouncementController::class, 'dismiss'])
        ->name('announcements.dismiss');

    // ==================== ROLE-BASED REDIRECT (Spatie hasRole - Accurate) ====================

// In routes/web.php
Route::get('/role-redirect', function () {
    $user = Auth::user();
    if (!$user) {
        return redirect('/login');
    }
    $user->loadMissing(['roles', 'account']);

    try {
        // 1. Super Admin - Highest Priority
        if ($user->hasAnyRole(['Super Admin', 'Account Owner', 'Admin'])) {
            return redirect()->route('dashboard');
        }

        // 2. Employee Portal (Most important for your case)
        if ($user->employee()->exists()) {
            return redirect()->route('portal.dashboard');
        }

        // 3. Legacy Role Check
        $legacyRole = strtolower(trim($user->role ?? ''));
        // Legacy role strings never grant privileges automatically.

        // 4. Any other user with Spatie role (like "User")
        if ($user->hasRole('User') || $user->roles()->count() > 0) {
            return redirect()->route('portal.dashboard');
        }

        // Final Safe Fallback
        return redirect()->route('portal.dashboard');

    } catch (\Throwable $e) {
        Log::error('Role redirect failed', [
            'user_id' => $user->id,
            'email'   => $user->email ?? 'N/A',
            'error'   => $e->getMessage(),
        ]);

        return redirect()->route('portal.dashboard');
    }
})->name('role.redirect');

    // ==================== EMPLOYEE PORTAL (No role middleware - prevents redirect loop) ====================
    // 🔐 Security: Redirect sends users here. Admin routes below are protected.
    Route::prefix('portal')->name('portal.')->group(function () {

        Route::get('/', [App\Http\Controllers\Portal\EmployeeDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [App\Http\Controllers\Portal\EmployeeDashboardController::class, 'profile'])->name('profile');
        Route::post('/profile', [App\Http\Controllers\Portal\EmployeeDashboardController::class, 'updateProfile'])->name('profile.update');
        Route::post('/profile/password', [App\Http\Controllers\Portal\EmployeeDashboardController::class, 'changePassword'])->name('profile.password');

        Route::get('/salary-breakdown', [App\Http\Controllers\Portal\EmployeeDashboardController::class, 'salaryBreakdown'])->name('salary-breakdown');
        Route::get('/payslips', [App\Http\Controllers\Portal\EmployeeDashboardController::class, 'payslips'])->name('payslips');
        Route::get('/payslip/{uuid}', [App\Http\Controllers\Portal\EmployeeDashboardController::class, 'viewPayslip'])->name('payslip.view');
        Route::get('/loans', [App\Http\Controllers\Portal\EmployeeDashboardController::class, 'loans'])->name('loans');

        Route::get('/attendance', [App\Http\Controllers\Portal\EmployeeDashboardController::class, 'attendance'])->name('attendance');
        Route::get('/leave-requests', [App\Http\Controllers\Portal\EmployeeDashboardController::class, 'leaveRequests'])->name('leave-requests');
        Route::post('/leave-request', [App\Http\Controllers\Portal\EmployeeDashboardController::class, 'createLeaveRequest'])->name('leave-request.store');
        Route::post('/leave-request/{uuid}/cancel', [App\Http\Controllers\Portal\EmployeeDashboardController::class, 'cancelLeaveRequest'])->name('leave-request.cancel');

    }); // End Portal


    // ==================== ADMIN DASHBOARD 🔐 (Protected by Spatie: Super Admin) ====================
    Route::middleware(['role:Super Admin|Account Owner|Admin'])->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/sales-data', [DashboardController::class, 'getSalesData']);

        // Employee Import/Export
        Route::prefix('employees')->name('employees.')->group(function () {
            Route::get('/import', [EmployeeImportController::class, 'showImportForm'])->name('import');
            Route::post('/import/preview', [EmployeeImportController::class, 'previewImport'])->name('import.preview');
            Route::post('/import/process', [EmployeeImportController::class, 'processImport'])->name('import.process');
            Route::get('/import/sample', [EmployeeImportController::class, 'downloadSample'])->name('import.sample');
            Route::get('/export', [EmployeeImportController::class, 'export'])->name('export');
        });

        // AJAX Modal Routes
        Route::post('/positions/store-ajax', [PositionController::class, 'storeAjax'])->name('positions.store');
        Route::post('/departments/store-ajax', [DepartmentController::class, 'storeAjax'])->name('departments.store');

        // Departments
        Route::resource('departments', DepartmentController::class)->parameters(['departments' => 'uuid']);
        Route::get('departments/list', [DepartmentController::class, 'getList'])->name('departments.list');

        // Positions
        Route::resource('positions', PositionController::class)->parameters(['positions' => 'uuid']);
        Route::get('positions/list', [PositionController::class, 'getList'])->name('positions.list');

        // Leave Types
        Route::resource('leave-types', LeaveTypeController::class)->parameters(['leave-types' => 'uuid']);
        Route::get('leave-types/list', [LeaveTypeController::class, 'getList'])->name('leave-types.list');

        // Leave Applications
        Route::resource('leave-applications', LeaveApplicationController::class)->parameters(['leave-applications' => 'uuid']);
        Route::post('/leave-applications/{uuid}/approve', [LeaveApplicationController::class, 'approve'])->name('leave-applications.approve');
        Route::post('/leave-applications/{uuid}/reject', [LeaveApplicationController::class, 'reject'])->name('leave-applications.reject');
        Route::post('/leave-applications/{uuid}/cancel', [LeaveApplicationController::class, 'cancel'])->name('leave-applications.cancel');
        Route::get('/leave-applications/balance', [LeaveApplicationController::class, 'getBalance'])->name('leave-applications.balance');

        // Loans
        Route::resource('loans', LoanController::class)->parameters(['loans' => 'uuid']);
        Route::post('/loans/{uuid}/approve', [LoanController::class, 'approve'])->name('loans.approve');
        Route::post('/loans/{uuid}/disburse', [LoanController::class, 'disburse'])->name('loans.disburse');
        Route::get('/loans/employee/{employeeUuid}/loans', [LoanController::class, 'getEmployeeLoans'])->name('loans.employee-loans');

        // Loan Types
        Route::resource('loan-types', LoanTypeController::class)->parameters(['loan-types' => 'uuid']);
        Route::get('/loan-types/list', [LoanTypeController::class, 'getList'])->name('loan-types.list');

        // Leave Encashments
        Route::resource('leave-encashments', LeaveEncashmentController::class)->parameters(['leave-encashments' => 'uuid']);
        Route::post('/leave-encashments/{uuid}/approve', [LeaveEncashmentController::class, 'approve'])->name('leave-encashments.approve');
        Route::post('/leave-encashments/{uuid}/reject', [LeaveEncashmentController::class, 'reject'])->name('leave-encashments.reject');
        Route::post('/leave-encashments/{uuid}/mark-paid', [LeaveEncashmentController::class, 'markAsPaid'])->name('leave-encashments.mark-paid');
        Route::get('/leave-encashments/available-types', [LeaveEncashmentController::class, 'getAvailableLeaveTypes'])->name('leave-encashments.available-types');

        // Salary Advances
        Route::resource('salary-advances', SalaryAdvanceController::class)->parameters(['salary-advances' => 'uuid']);
        Route::post('/salary-advances/{uuid}/approve', [SalaryAdvanceController::class, 'approve'])->name('salary-advances.approve');
        Route::post('/salary-advances/{uuid}/disburse', [SalaryAdvanceController::class, 'disburse'])->name('salary-advances.disburse');
        Route::post('/salary-advances/{uuid}/reject', [SalaryAdvanceController::class, 'reject'])->name('salary-advances.reject');
        Route::post('/salary-advances/{uuid}/cancel', [SalaryAdvanceController::class, 'cancel'])->name('salary-advances.cancel');
        Route::get('/salary-advances/max-amount/{employeeUuid}', [SalaryAdvanceController::class, 'getMaxAmount'])->name('salary-advances.max-amount');

        // Employee Salary Management
        Route::prefix('employee-salary')->name('employee-salary.')->group(function () {
            Route::get('/', [EmployeeSalaryManagementController::class, 'index'])->name('index');
            Route::post('/bulk-update', [EmployeeSalaryManagementController::class, 'bulkUpdate'])->name('bulk-update');
            Route::get('/export', [EmployeeSalaryManagementController::class, 'export'])->name('export');
            Route::get('/bulk-upload', [EmployeeSalaryManagementController::class, 'bulkUploadForm'])->name('bulk-upload');
            Route::post('/process-bulk', [EmployeeSalaryManagementController::class, 'processBulkUpload'])->name('process-bulk');
            Route::get('/download-sample', [EmployeeSalaryManagementController::class, 'downloadSample'])->name('download-sample');
            Route::get('/{employeeUuid}', [EmployeeSalaryManagementController::class, 'show'])->name('show');
            Route::post('/{employeeUuid}', [EmployeeSalaryManagementController::class, 'updateIndividual'])->name('update-individual');
        });

        // Deductions
        Route::resource('deductions', DeductionController::class)->parameters(['deductions' => 'uuid']);
        Route::post('/deductions/{uuid}/toggle-status', [DeductionController::class, 'toggleStatus'])->name('deductions.toggle-status');
        Route::get('/deductions/list', [DeductionController::class, 'getList'])->name('deductions.list');

        // Contributions
        Route::resource('contributions', ContributionController::class)->parameters(['contributions' => 'uuid']);
        Route::post('/contributions/{uuid}/toggle-status', [ContributionController::class, 'toggleStatus'])->name('contributions.toggle-status');
        Route::get('/contributions/list', [ContributionController::class, 'getList'])->name('contributions.list');

        // Salary Components
        Route::resource('salary-components', SalaryComponentController::class)->parameters(['salary-components' => 'uuid']);
        Route::post('/salary-components/{uuid}/toggle-status', [SalaryComponentController::class, 'toggleStatus'])->name('salary-components.toggle-status');

        // User Management
        Route::put('/user/change-password/{username}', [UserController::class, 'updatePassword'])->name('users.updatePassword');

        // Salary Breakdown
        Route::get('/salary-breakdown', [SalaryBreakdownController::class, 'index'])->name('salary-breakdown.index');

        // Attendance Management
        Route::prefix('attendance')->name('attendance.')->group(function () {
            Route::get('/', [AttendanceController::class, 'index'])->name('index');
            Route::get('/create', [AttendanceController::class, 'create'])->name('create');
            Route::post('/store', [AttendanceController::class, 'store'])->name('store');
            Route::get('/upload', [AttendanceController::class, 'uploadForm'])->name('upload');
            Route::post('/process-upload', [AttendanceController::class, 'processUpload'])->middleware('throttle:upload')->name('process-upload');
            Route::get('/download-sample', [AttendanceController::class, 'downloadSample'])->name('download-sample');
            Route::get('/{uuid}/edit', [AttendanceController::class, 'edit'])->name('edit');
            Route::put('/{uuid}', [AttendanceController::class, 'update'])->name('update');
            Route::post('/bulk-update', [AttendanceController::class, 'bulkUpdate'])->name('bulk-update');
            Route::get('/summary', [AttendanceController::class, 'summary'])->name('summary');
            Route::delete('/{uuid}', [AttendanceController::class, 'destroy'])->name('destroy');
        });

        // Settings - Attendance
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/attendance', [SettingsController::class, 'attendance'])->name('attendance');
            Route::put('/attendance', [SettingsController::class, 'updateAttendance'])->name('attendance.update');
        });

        // Biometric Device Routes
        Route::prefix('biometric-devices')->name('biometric-devices.')->group(function () {
            Route::get('/', [BiometricDeviceController::class, 'index'])->name('index');
            Route::get('/create', [BiometricDeviceController::class, 'create'])->name('create');
            Route::post('/', [BiometricDeviceController::class, 'store'])->name('store');
            Route::get('/{uuid}', [BiometricDeviceController::class, 'show'])->name('show');
            Route::get('/{uuid}/edit', [BiometricDeviceController::class, 'edit'])->name('edit');
            Route::put('/{uuid}', [BiometricDeviceController::class, 'update'])->name('update');
            Route::delete('/{uuid}', [BiometricDeviceController::class, 'destroy'])->name('destroy');
            Route::post('/{uuid}/toggle-status', [BiometricDeviceController::class, 'toggleStatus'])->name('toggle-status');
            Route::post('/{uuid}/regenerate-api-key', [BiometricDeviceController::class, 'regenerateApiKey'])->name('regenerate-api-key');
            Route::post('/{uuid}/test-connection', [BiometricDeviceController::class, 'testConnection'])->name('test-connection');
            Route::get('/{uuid}/download-config', [BiometricDeviceController::class, 'downloadAgentConfig'])->name('download-config');
            Route::get('/{uuid}/sync-logs', [BiometricDeviceController::class, 'getSyncLogs'])->name('sync-logs');
            Route::post('/{uuid}/employee-map', [BiometricDeviceController::class, 'updateEmployeeMappingForAdmin'])->name('employee-map');
        });

        Route::get('/biometric/agent/download', [BiometricDeviceController::class, 'downloadAgent'])->name('biometric.agent.download');
        Route::get('/biometric/agent/docker', [BiometricDeviceController::class, 'dockerInstructions'])->name('biometric.agent.docker');

        // Overtime Management
        Route::prefix('overtime')->name('overtime.')->group(function () {
            Route::get('/', [OvertimeController::class, 'index'])->name('index');
            Route::get('/create', [OvertimeController::class, 'create'])->name('create');
            Route::post('/', [OvertimeController::class, 'store'])->name('store');
            Route::get('/{uuid}', [OvertimeController::class, 'show'])->name('show');
            Route::post('/{uuid}/approve', [OvertimeController::class, 'approve'])->name('approve');
            Route::post('/{uuid}/reject', [OvertimeController::class, 'reject'])->name('reject');
            Route::delete('/{uuid}', [OvertimeController::class, 'destroy'])->name('destroy');
            Route::post('/auto-calculate', [OvertimeController::class, 'autoCalculate'])->name('auto-calculate');
        });

        // Shift Management
        Route::resource('shifts', ShiftController::class)->parameters(['shifts' => 'uuid']);
        Route::post('/shifts/{uuid}/assign', [ShiftController::class, 'assignEmployee'])->name('shifts.assign');
        Route::get('/shifts/list', [ShiftController::class, 'getList'])->name('shifts.list');

        // Payroll Settings
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/payroll', [SettingsController::class, 'payrollSettings'])->name('payroll');
            Route::put('/payroll', [SettingsController::class, 'updatePayrollSettings'])->name('payroll.update');
        });

        // Employee Shifts
        Route::prefix('employee-shifts')->name('employee-shifts.')->group(function () {
            Route::get('/all', [EmployeeShiftController::class, 'allShifts'])->name('all');
            Route::get('/{employeeUuid}', [EmployeeShiftController::class, 'index'])->name('index');
            Route::post('/{employeeUuid}/assign', [EmployeeShiftController::class, 'assign'])->name('assign');
            Route::put('/{assignmentUuid}', [EmployeeShiftController::class, 'update'])->name('update');
            Route::delete('/{assignmentUuid}', [EmployeeShiftController::class, 'destroy'])->name('destroy');
        });

        // API routes for shift data
        Route::prefix('api/shifts')->name('api.shifts.')->group(function () {
            Route::get('/employee/{employeeUuid}/current', [EmployeeShiftController::class, 'getCurrentShift'])->name('current');
            Route::get('/employee/{employeeUuid}/schedule', [EmployeeShiftController::class, 'getSchedule'])->name('schedule');
        });

        // Payroll Management
        Route::prefix('payroll')->name('payroll.')->group(function () {
            Route::get('/', [PayrollController::class, 'index'])->name('index');
            Route::get('/create', [PayrollController::class, 'create'])->name('create');
            Route::post('/', [PayrollController::class, 'store'])->middleware('throttle:sensitive-action')->name('store');
            Route::get('/{uuid}', [PayrollController::class, 'show'])->name('show');
            Route::post('/{uuid}/process-individual', [PayrollController::class, 'processIndividual'])->name('process-individual');
            Route::post('/{uuid}/employee-payroll/{employeePayroll}/adjust', [PayrollController::class, 'adjustEmployee'])->name('adjust-employee');
            Route::post('/{uuid}/approve', [PayrollController::class, 'approve'])->name('approve');
            Route::post('/{uuid}/mark-as-paid', [PayrollController::class, 'markAsPaid'])->name('mark-as-paid');
            Route::delete('/{uuid}', [PayrollController::class, 'destroy'])->name('destroy');
            Route::get('/{payrollUuid}/payslip/{employeeUuid}', [PayrollController::class, 'generatePayslip'])->name('payslip');
        });
        Route::get('/payroll/breakdown/{employeePayroll}', [PayrollController::class, 'breakdown'])->name('payroll.breakdown');
        Route::get('/payroll/{uuid}/payslips/bulk', [PayrollController::class, 'bulkPayslips'])->name('payroll.payslips.bulk');

        // Payslip Templates
        Route::resource('payslip-templates', PayslipTemplateController::class)->parameters(['payslip-templates' => 'uuid']);
        Route::post('/payslip-templates/{uuid}/set-default', [PayslipTemplateController::class, 'setDefault'])->name('payslip-templates.set-default');
        Route::get('/payslip-templates/{uuid}/preview', [PayslipTemplateController::class, 'preview'])->name('payslip-templates.preview');

        // Payslip Manager
        Route::prefix('payslip-manager')->name('payslip-manager.')->group(function () {
            Route::get('/', [PayslipManagerController::class, 'index'])->name('index');
            Route::get('/generate/{payrollRunUuid}', [PayslipManagerController::class, 'generateForPayroll'])->name('generate');
            Route::get('/view/{uuid}', [PayslipManagerController::class, 'view'])->name('view');
            Route::get('/download/{uuid}', [PayslipManagerController::class, 'download'])->name('download');
            Route::post('/bulk-download', [PayslipManagerController::class, 'bulkDownload'])->name('bulk-download');
            Route::post('/bulk-send', [PayslipManagerController::class, 'bulkSend'])->name('bulk-send');
            Route::post('/{uuid}/send', [PayslipManagerController::class, 'sendEmail'])->name('send');
            Route::post('/{uuid}/change-template', [PayslipManagerController::class, 'changeTemplate'])->name('change-template');
            Route::get('/{uuid}/preview-html', [PayslipManagerController::class, 'previewHtml'])->name('payslip-manager.preview-html');
        });

        // ==================== INVENTORY & SALES ====================
        Route::resource('quotations', QuotationController::class);
        Route::resource('suppliers', SupplierController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('units', UnitController::class);

        Route::middleware(['auth', 'account.access'])->group(function () {
            Route::get('products/import/', [ProductImportController::class, 'create'])->name('products.import.view');
            Route::post('products/import/', [ProductImportController::class, 'store'])->name('products.import.store');
            Route::get('products/export/', [ProductExportController::class, 'create'])->name('products.export.store');
            Route::resource('products', ProductController::class);
        });

        Route::get('shelf-products', ShelfProducts::class)->name('shelf-products.index');
        Route::get('/pos', CreateOrder::class)->middleware('auth')->name('pos.index');
        Route::get('/invoices/create', [InvoiceController::class, 'create'])->middleware('auth')->name('invoices.create');
        Route::post('/orders', [OrderController::class, 'store'])->middleware('auth')->name('orders.store');
        Route::post('/pos/store-debt', [OrderController::class, 'storeDebt'])->middleware('auth')->name('pos.storeDebt');
        Route::get('/orders', [OrderController::class, 'index'])->middleware('auth')->name('orders.index');

        Route::get('/location-setup', LocationSetup::class)->name('location-setup');
        Route::get('/locations', Locations::class)->name('locations.index');

        Route::resource('orders', OrderController::class)->only(['index', 'store']);
        Route::resource('debts', DebtsController::class);
        Route::get('/orders/pending', OrderPendingController::class)->name('orders.pending');
        Route::get('/orders/complete', [OrderCompleteController::class, 'update'])->name('orders.complete');
        Route::post('/orders/{uuid}/approve', [OrderController::class, 'approve'])->name('orders.approve');
        Route::post('/set-active-customer', [OrderController::class, 'setActiveCustomer'])->name('setActiveCustomer');
        Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
        Route::get('/orders/{orderUuid}', [OrderController::class, 'show'])->name('orders.show');
        Route::put('/orders/update/{orderUuid}', [OrderController::class, 'update'])->name('orders.update');
        Route::delete('/orders/cancel/{orderUuid}', [OrderController::class, 'cancel'])->name('orders.cancel');
        Route::get('/orders/details/{orderUuid}/download', [OrderController::class, 'downloadInvoice'])->name('order.downloadInvoice');
        Route::get('/pos/get-cart-content', [OrderController::class, 'getCartContent'])->name('pos.getCartContent');
        Route::post('update-cart-item/{rowId}', [OrderController::class, 'updateCartItem'])->name('updateCartItem');
        Route::delete('delete-cart-item/{rowId}', [OrderController::class, 'deleteCartItem'])->name('deleteCartItem');

        Route::get('due/orders/', [DueOrderController::class, 'index'])->name('due.index');
        Route::get('due/order/view/{orderUuid}', [DueOrderController::class, 'show'])->name('due.show');
        Route::get('due/order/edit/{orderUuid}', [DueOrderController::class, 'edit'])->name('due.edit');
        Route::put('due/order/update/{orderUuid}', [DueOrderController::class, 'update'])->name('due.update');

        Route::get('/purchases/approved', [PurchaseController::class, 'approvedPurchases'])->name('purchases.approvedPurchases');
        Route::get('/purchases/report', [PurchaseController::class, 'purchaseReport'])->name('purchases.purchaseReport');
        Route::get('/purchases/report/export', [PurchaseController::class, 'getPurchaseReport'])->name('purchases.getPurchaseReport');
        Route::post('/purchases/report/export', [PurchaseController::class, 'exportPurchaseReport'])->name('purchases.exportPurchaseReport');
        Route::get('/purchases', [PurchaseController::class, 'index'])->name('purchases.index');
        Route::get('/purchases/create', [PurchaseController::class, 'create'])->name('purchases.create');
        Route::post('/purchases', [PurchaseController::class, 'store'])->name('purchases.store');
        Route::get('/purchases/show/{purchase}', [PurchaseController::class, 'show'])->name('purchases.show');
        Route::get('/purchases/{purchase}/edit', [PurchaseController::class, 'edit'])->name('purchases.edit');
        Route::put('/purchases/{purchase}/update', [PurchaseController::class, 'update'])->name('purchases.update');
        Route::get('/suppliers/info/{uuid}', [SupplierController::class, 'getSupplierDetails'])->name('suppliers.details');
        Route::post('/purchases/{uuid}/approve', [PurchaseController::class, 'approve'])->name('purchases.approve');
        Route::delete('/purchases/delete/{purchase}', [PurchaseController::class, 'destroy'])->name('purchases.delete');

        Route::post('/quotations/complete/{quotation}', [QuotationController::class, 'update'])->name('quotations.update');
        Route::delete('/quotations/delete/{quotation}', [QuotationController::class, 'destroy'])->name('quotations.delete');

        // ==================== HRM - EMPLOYEES ====================
        Route::resource('employees', EmployeeController::class)->parameters(['employees' => 'uuid']);
        Route::prefix('employees')->name('employees.')->group(function () {
            Route::post('/{uuid}/grant-access', [EmployeeController::class, 'grantAccess'])->name('grant-access');
            Route::post('/{uuid}/revoke-access', [EmployeeController::class, 'revokeAccess'])->name('revoke-access');
            Route::post('/{uuid}/resend-welcome', [EmployeeController::class, 'resendWelcomeEmail'])->name('resend-welcome');
            Route::post('/bulk-grant', [EmployeeController::class, 'bulkGrant'])->name('bulk-grant');
            Route::post('/{uuid}/terminate', [EmployeeController::class, 'terminate'])->name('terminate');
            Route::get('/list', [EmployeeController::class, 'getList'])->name('list');
        });

        // Banks
        Route::prefix('banks')->name('banks.')->group(function () {
            Route::post('/', [BankController::class, 'store'])->name('store');
            Route::get('/list', [BankController::class, 'getList'])->name('list');
            Route::get('/', [BankController::class, 'index'])->name('index');
            Route::get('/{bank}/edit', [BankController::class, 'edit'])->name('edit');
            Route::put('/{bank}', [BankController::class, 'update'])->name('update');
            Route::delete('/{bank}', [BankController::class, 'destroy'])->name('destroy');
        });

        // ==================== PROFILE & SETTINGS ====================
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::patch('/profile/account', [ProfileController::class, 'updateAccount'])->name('profile.account.update');
        Route::get('/profile/company-settings', [ProfileController::class, 'companySettings'])->name('profile.company-settings');
        Route::patch('/profile/company-settings', [ProfileController::class, 'updateCompanySettings'])->name('profile.company-settings.update');
        Route::get('/profile/store-settings', [ProfileController::class, 'storeSettings'])->name('profile.store-settings');
        Route::patch('/profile/store-settings', [ProfileController::class, 'updateStoreSettings'])->name('profile.store-settings.update');
        Route::get('/profile/billing-settings', [ProfileController::class, 'billingSettings'])->name('profile.billing-settings');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
        Route::post('/profile/currency/update', [ProfileCurrencyController::class, 'currencyUpdate'])->name('profile.currency.update');

        // ==================== FINANCIAL MODULES ====================
        Route::get('/finassist', [FinAssistController::class, 'index'])->name('finassist');
        Route::post('/finassist/query', [FinAssistController::class, 'handleQuery'])->name('finassist.query');

        Route::get('/debts', [DebtsController::class, 'index'])->name('debts.index');
        Route::post('/debts', [DebtsController::class, 'store'])->name('debts.store');
        Route::get('/debts/{uuid}/edit', [DebtsController::class, 'edit'])->name('debts.edit');
        Route::put('/debts/{uuid}', [DebtsController::class, 'update'])->name('debts.update');
        Route::delete('/debts/{uuid}', [DebtsController::class, 'destroy'])->name('debts.destroy');
        Route::post('/debts/pay', [DebtsController::class, 'pay'])->name('debts.pay');
        Route::get('/debts/{uuid}/payments', [DebtsController::class, 'showPaymentHistory'])->name('debts.history');

        Route::prefix('gamification')->middleware(['auth'])->group(function () {
            Route::get('/RsmPlay', [GamificationController::class, 'index'])->name('gamification.board');
            Route::post('/missions/{id}/complete', [GamificationController::class, 'completeMission'])->name('gamification.mission.complete');
            Route::post('/rewards/{id}/redeem', [GamificationController::class, 'redeemReward'])->name('gamification.reward.redeem');
        });

        Route::get('/stock/transfer', [StockController::class, 'transfer'])->name('stock.transfer');
        Route::post('/stock/transfer', [StockController::class, 'transferStock'])->name('stock.transfer.post');
        Route::get('/stock/damaged', [StockController::class, 'showDamagedForm'])->name('stock.damaged');
        Route::post('/stock/damaged', [StockController::class, 'recordDamaged'])->name('stock.damaged.post');

        Route::resource('expenses', ExpenseController::class);
        Route::resource('budgets', BudgetController::class);

        Route::resource('branches', BranchController::class);
        Route::get('/onboarding', [OnboardingController::class, 'showOnboarding'])->name('auth.onboarding');

        Route::get('/purchases-by-supplier', [PurchaseController::class, 'getPurchasesBySupplier'])->name('purchases.bySupplier');
        Route::get('/purchases-by-category', [PurchaseController::class, 'getPurchasesByCategory'])->name('purchases.byCategory');

        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/{notificationUuid}/read', [NotificationController::class, 'markAsRead'])->name('notifications.markRead');
        Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');

        Route::post('/expense-categories', [ExpenseCategoryController::class, 'store'])->name('expense-categories.store');
        Route::post('/budget-categories', [BudgetCategoryController::class, 'store'])->name('budget-categories.store');

        Route::get('/subscriptions', [SubscriptionController::class, 'index'])->name('subscriptions.index');
        Route::get('/subscriptions/{plan}/pay', [SubscriptionController::class, 'pay'])->name('subscriptions.pay');
        Route::post('/subscriptions/{plan}/payment-proof', [SubscriptionController::class, 'processPayment'])->name('subscriptions.process-payment');

        Route::get('/ads-generator', [AdsGeneratorController::class, 'index'])->name('ads.generator');
        Route::post('/ads-generator/upload', [AdsGeneratorController::class, 'generateAd'])->name('ads.generator.upload');

        Route::get('/liabilities', [LiabilityController::class, 'index'])->name('liabilities.index');
        Route::post('/liabilities', [LiabilityController::class, 'store'])->name('liabilities.store');
        Route::delete('/liabilities/{liability}', [LiabilityController::class, 'destroy'])->name('liabilities.destroy');
        Route::post('/liabilities/{liability}/pay', [LiabilityController::class, 'makePayment'])->name('liabilities.pay');
        Route::get('/liabilities/{liability}/history', [LiabilityController::class, 'paymentHistory'])->name('liabilities.history');
        Route::post('/liabilities/consolidate', [LiabilityController::class, 'consolidateDebts'])->name('liabilities.consolidate');
        Route::get('/loan-calculator', [LiabilityController::class, 'loanCalculator'])->name('loan.calculator');
        Route::post('/calculate-loan', [LiabilityController::class, 'calculateLoan'])->name('calculate.loan');


        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'dashboard'])->name('dashboard');
            Route::get('/employee', [ReportController::class, 'employeeReport'])->name('employee');
            Route::get('/attendance', [ReportController::class, 'attendanceReport'])->name('attendance');
            Route::get('/payroll', [ReportController::class, 'payrollReport'])->name('payroll');
            Route::get('/leave', [ReportController::class, 'leaveReport'])->name('leave');
            Route::get('/loan', [ReportController::class, 'loanReport'])->name('loan');
            Route::get('/deduction', [ReportController::class, 'deductionReport'])->name('deduction');
            Route::get('/contribution', [ReportController::class, 'contributionReport'])->name('contribution');
            Route::get('/employer-cost', [ReportController::class, 'employerCostReport'])->name('employer-cost');
            Route::get('/executive-dashboard', [ReportController::class, 'executiveDashboard'])->name('executive-dashboard');

            Route::post('/template', [ReportController::class, 'saveTemplate'])->name('template.save');
            Route::get('/template/{uuid}', [ReportController::class, 'loadTemplate'])->name('template.load');
            Route::delete('/template/{uuid}', [ReportController::class, 'deleteTemplate'])->name('template.delete');
            Route::get('/download/{uuid}', [ReportController::class, 'downloadReport'])->name('download');
        });


    }); // 🔐 End Super Admin Group

}); // 🔐 End Auth+Verified Group
