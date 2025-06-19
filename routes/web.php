<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SystemController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::middleware('guest')->group(function (){

    /***************************************************************
     * Auth
     */

    Route::get('/login' , [ AuthController::class , 'loginView' ])->name('login');
    Route::post('/login' , [ AuthController::class , 'login']);
    Route::post('/otp' , [ AuthController::class , 'otp']);

    /***************************************************************
     * Reset Password
     */


    Route::get('/password/reset' , [ AuthController::class , 'resetView' ]);
    Route::post('/password/reset' , [AuthController::class , 'reset']);
    Route::post('/reset' , [AuthController::class , 'resetPassword']);

});

/***************************************************************
 * Middle for authenticated users only
 */

Route::middleware('auth')->group(function (){

    Route::post('/logout' , [AuthController::class , 'logout'])->name('logout');

    /***************************************************************
     * Middleware for authenticated active users
     */

    Route::middleware('activated')->group(function (){

        /***************************************************************
         * Password Change
         */

        Route::get('/password/change', [HomeController::class , 'passwordView']);
        Route::post('/password/change', [HomeController::class , 'password']);

        /***************************************************************
         * Middleware for users with changed password after password reset
         */

        Route::middleware('reset')->group(function (){

            Route::get('/' , [ HomeController::class , 'index' ]);

            /***************************************************************
             * Users
             */


            Route::prefix('users')->group(function (){
                Route::get('/' ,  [UserController::class , 'index']);

                Route::post('/create' ,  [UserController::class , 'store']);
                Route::post('/{model}/update' ,  [UserController::class , 'update']);

                Route::get('/{model}/view' ,  [UserController::class , 'view']);
                Route::get('/{model}/activate' ,  [UserController::class , 'activate']);
                Route::get('/{model}/reset' ,  [UserController::class , 'reset']);
                Route::get('/{model}/deactivate' ,  [UserController::class , 'deactivate']);

                Route::get('/profile' ,  [UserController::class , 'profile']);
                Route::post('/profile' ,  [UserController::class , 'profileUpdate']);
                Route::post('/password' ,  [HomeController::class , 'password']);

            });

            /***************************************************************
             * Roles
             */

            Route::prefix('roles')->group(function (){
                Route::get('/' ,  [RoleController::class , 'index']);
            });

            /***************************************************************
             * Audit
             */

            Route::prefix('audits')->group(function (){
                Route::get('/' ,  [AuditController::class , 'index']);

            });

            /***************************************************************
             * Reports
             */

            Route::prefix('reports')->group(function (){
                Route::get('/' ,  [ReportController::class , 'index']);
                Route::get('/{model}/view' ,  [ReportController::class , 'view']);
                Route::get('/{model}/data' ,  [ReportController::class , 'data']);
                Route::get('/{model}/generate' ,  [ReportController::class , 'generate']);
                Route::get('/{model}/download' ,  [ReportController::class , 'download']);

                Route::get('/queue' , [ReportController::class , 'queue']);
            });

            /***************************************************************
             * System
             */

            Route::prefix('system')->group(function (){
                Route::get('/' ,  [SystemController::class , 'index']);
                Route::post('/create' ,  [SystemController::class , 'store']);
                Route::get('/{model}/view' ,  [SystemController::class , 'view']);
                Route::post('/{model}/update' ,  [SystemController::class , 'update']);
            });

            /***************************************************************
             * Documents
             */

            Route::prefix('documents')->group(function (){
                Route::get("/{id}/{type}/list" , [DocumentController::class , 'index']);
                Route::post("/{id}/{type}/upload" , [DocumentController::class , 'upload']);
                Route::get("/{document}/download" , [DocumentController::class , 'download']);
                Route::get("/{document}/delete" , [DocumentController::class , 'delete']);
            });

            /***************************************************************
             * Images
             */

            Route::prefix('guardian')->group(function () {
                Route::get('/' ,  [GuardianController::class , 'index']);
                Route::post('/create', [GuardianController::class, 'store']);
                Route::get('/{model}/view' ,  [GuardianController::class , 'view']);
                Route::post('/{model}/update' ,  [GuardianController::class , 'update']);
//                Route::post('/{guardian}/update', [GuardianController::class, 'update']);
//                Route::get('/{guardian}/view', [GuardianController::class, 'view']);
            });

            Route::prefix('images')->group(function (){
                Route::get("/{id}/{type}/list" , [ImageController::class , 'index']);
                Route::post("/{id}/{type}/upload" , [ImageController::class , 'upload']);
                Route::get("/{image}/download" , [ImageController::class , 'download']);
                Route::get("/{image}/optimize" , [ImageController::class , 'optimize']);
                Route::get("/{image}/delete" , [ImageController::class , 'delete']);
            });
        });
    });

    /***************************************************************
     * Attendance Management
     */
    Route::prefix('attendance')->group(function () {
        // Check-in/Check-out endpoints
        Route::post('/checkin', [AttendanceController::class, 'checkInByGuardian']);
        Route::post('/checkout', [AttendanceController::class, 'checkOutByGuardian']);

        // View endpoints
        Route::get('/', [AttendanceController::class, 'index']);
        Route::get('/today', [AttendanceController::class, 'today']);
        Route::get('/stats', [AttendanceController::class, 'stats']);

        // Individual record management
        Route::get('/{attendance}/view', [AttendanceController::class, 'view']);
        Route::post('/{attendance}/update', [AttendanceController::class, 'update']);
    });



    Route::get('/home' , function (){
        return view('home');
    });
});


