<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\LoanApiController;
use App\Http\Controllers\Api\EmiApiController;
use App\Http\Controllers\Api\DepositApiController;
use App\Http\Controllers\Api\AdminApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| REST API Routes  -  /api/v1/*
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    /* AUTH */
    Route::post('/auth/send-otp',    [AuthApiController::class, 'sendOtp']);
    Route::post('/auth/verify-otp',  [AuthApiController::class, 'verifyOtp']);
    Route::post('/auth/set-mpin',    [AuthApiController::class, 'setMpin']);
    Route::post('/auth/login-mpin',  [AuthApiController::class, 'loginMpin']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout',  [AuthApiController::class, 'logout']);
        Route::get ('/me',           [AuthApiController::class, 'me']);

        /* Loans */
        Route::get   ('/loans',                       [LoanApiController::class, 'index']);
        Route::post  ('/loans',                       [LoanApiController::class, 'store']);
        Route::get   ('/loans/{loan}',                [LoanApiController::class, 'show']);
        Route::post  ('/loans/{loan}/accept-offer',   [LoanApiController::class, 'acceptOffer']);

        /* EMI */
        Route::get ('/emi',         [EmiApiController::class, 'schedule']);
        Route::post('/emi/{id}/pay',[EmiApiController::class, 'pay']);

        /* Deposits */
        Route::post('/fd',          [DepositApiController::class, 'createFd']);
        Route::post('/rd',          [DepositApiController::class, 'createRd']);
        Route::get ('/transactions',[DepositApiController::class, 'transactions']);

        /* Admin */
        Route::middleware('role:admin,manager,officer')->prefix('admin')->group(function () {
            Route::get ('/dashboard',               [AdminApiController::class, 'dashboard']);
            Route::get ('/loans',                   [AdminApiController::class, 'loans']);
            Route::post('/loans/{loan}/approve',    [AdminApiController::class, 'approveLoan']);
            Route::post('/loans/{loan}/reject',     [AdminApiController::class, 'rejectLoan']);
            Route::post('/loans/{loan}/disburse',   [AdminApiController::class, 'disburse']);
        });
    });
});
