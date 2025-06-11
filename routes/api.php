<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\GuardianController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('v1')->group(function () {
    // Attendance Routes
    Route::prefix('attendance')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('/checkin', [AttendanceController::class, 'checkIn'])->name('attendance.checkin');
        Route::post('/checkout', [AttendanceController::class, 'checkOut'])->name('attendance.checkout');
        Route::get('/today', [AttendanceController::class, 'getTodayRecords'])->name('attendance.today');
        Route::get('/statistics/today', [AttendanceController::class, 'getTodayStatistics'])->name('attendance.stats.today');

        // New: Comprehensive QR code check-in/check-out endpoint
        // This endpoint will take QR data, identify the guardian, and suggest an action.
        Route::post('/check_qr', [AttendanceController::class, 'checkByQrCode'])->name('attendance.check_qr');

        // Removed: The old checkInByQrCode route is no longer needed as check_qr is more versatile.
        // If you had a separate QR generation endpoint, you might place it here too:
        // Route::get('/guardians/{id}/generate-qr', [GuardianController::class, 'generateQrCodeForGuardian']);
    });

    // Guardian Routes
    Route::get('/guardians/{nationalId}/children', [GuardianController::class, 'getChildrenByNationalId'])
        ->name('guardians.children');

    // You can add other guardian routes here if needed, e.g., for guardian creation or management.


    // <--- ADD THIS NEW ROUTE FOR QR CODE GENERATION ---
//    Route::get('/guardians/{guardian}/generate-qr', [GuardianController::class, 'generateQrCode'])
//        ->name('guardians.generate_qr');
    Route::get('/guardians/{guardian}/generate-qr', [GuardianController::class, 'generateQrCode']);

    Route::get('/guardians/generate-all-qr-codes', [GuardianController::class, 'generateAllQrCodes']);


});
