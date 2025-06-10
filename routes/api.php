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
    });

    // Guardian Routes
    Route::get('/guardians/{nationalId}/children', [GuardianController::class, 'getChildrenByNationalId'])
//        ->where('nationalId', '[0-9A-Za-z\-]+')
        ->name('guardians.children');

    Route::post('/attendance/checkin-qr', [AttendanceController::class, 'checkInByQrCode']);


});
