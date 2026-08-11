<?php

// routes/api.php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BiometricDeviceController; // ✅ Correct namespace - no "Api"

// ... other routes ...

//Route::get('products/', [ProductController::class, 'index'])->name('api.product.index');

// ✅ Clean biometric API routes - all under /api/biometric/*
Route::prefix('biometric')->middleware(['api'])->group(function () {

    // 🔐 Admin routes (require Sanctum auth)
    Route::middleware(['auth:sanctum'])->group(function () {
        Route::post('/devices', [BiometricDeviceController::class, 'store']);
        Route::get('/devices', [BiometricDeviceController::class, 'index']);
        Route::put('/devices/{uuid}', [BiometricDeviceController::class, 'update']);
        Route::delete('/devices/{uuid}', [BiometricDeviceController::class, 'destroy']);
        Route::post('/devices/{uuid}/regenerate-key', [BiometricDeviceController::class, 'regenerateApiKey']);
        Route::post('/devices/{uuid}/toggle-status', [BiometricDeviceController::class, 'toggleStatus']);
        Route::get('/devices/{uuid}/test-connection', [BiometricDeviceController::class, 'testConnection']);
        Route::get('/devices/{uuid}/download-config', [BiometricDeviceController::class, 'downloadAgentConfig']);
    });

    // 🔑 Agent endpoints (use X-API-Key header via custom middleware)
    Route::middleware(['biometric.auth', 'throttle:biometric'])->group(function () {
        Route::post('/sync', [BiometricDeviceController::class, 'syncAttendance'])->name('biometric.sync');
        Route::get('/employees', [BiometricDeviceController::class, 'getEmployees'])->name('biometric.employees');
        Route::post('/employees/map', [BiometricDeviceController::class, 'updateEmployeeMapping'])->name('biometric.employees.map');
        Route::get('/sync-logs/{uuid}', [BiometricDeviceController::class, 'getSyncLogsForAgent'])->name('biometric.sync-logs');
    });
});
