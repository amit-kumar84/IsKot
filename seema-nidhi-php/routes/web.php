<?php

use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\Auth\MpinController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboard;
use App\Http\Controllers\Customer\LoanController as CustomerLoanController;
use App\Http\Controllers\Customer\EmiController as CustomerEmiController;
use App\Http\Controllers\Customer\DepositController as CustomerDepositController;
use App\Http\Controllers\Customer\ProfileController as CustomerProfileController;
use App\Http\Controllers\Customer\NotificationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\LoanController as AdminLoanController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\StaffController as AdminStaffController;
use App\Http\Controllers\Admin\AccountingController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Seema Nidhi Limited
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

/* ---------- AUTH (Customer) ---------- */
Route::prefix('auth')->group(function () {
    Route::get('/login',           [OtpController::class, 'showLogin'])->name('login');
    Route::post('/send-otp',       [OtpController::class, 'sendOtp'])->name('auth.send-otp');
    Route::get('/verify-otp',      [OtpController::class, 'showVerify'])->name('auth.verify-form');
    Route::post('/verify-otp',     [OtpController::class, 'verifyOtp'])->name('auth.verify-otp');
    Route::get('/create-mpin',     [MpinController::class, 'showCreate'])->name('auth.create-mpin');
    Route::post('/create-mpin',    [MpinController::class, 'storeMpin'])->name('auth.store-mpin');
    Route::get('/mpin',            [MpinController::class, 'showLogin'])->name('auth.mpin');
    Route::post('/mpin',           [MpinController::class, 'verifyMpin'])->name('auth.verify-mpin');
    Route::get('/forgot-mpin',     [MpinController::class, 'showForgot'])->name('auth.forgot-mpin');
    Route::post('/logout',         [OtpController::class, 'logout'])->name('auth.logout');
});

/* ---------- ADMIN LOGIN ---------- */
Route::prefix('admin')->group(function () {
    Route::get('/login',  [\App\Http\Controllers\Auth\AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [\App\Http\Controllers\Auth\AdminAuthController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout',[\App\Http\Controllers\Auth\AdminAuthController::class, 'logout'])->name('admin.logout');
});

/* ---------- CUSTOMER (Authenticated) ---------- */
Route::middleware(['auth', 'role:customer'])->prefix('app')->name('customer.')->group(function () {
    Route::get('/dashboard',          [CustomerDashboard::class, 'index'])->name('dashboard');

    // Loans
    Route::get('/loans',              [CustomerLoanController::class, 'index'])->name('loans.index');
    Route::get('/loans/apply',        [CustomerLoanController::class, 'create'])->name('loans.create');
    Route::post('/loans/apply',       [CustomerLoanController::class, 'store'])->name('loans.store');
    Route::get('/loans/{loan}',       [CustomerLoanController::class, 'show'])->name('loans.show');
    Route::post('/loans/{loan}/accept',[CustomerLoanController::class, 'acceptOffer'])->name('loans.accept');
    Route::post('/loans/{loan}/reject',[CustomerLoanController::class, 'rejectOffer'])->name('loans.reject');
    Route::get('/loans/{loan}/agreement',[CustomerLoanController::class, 'agreementPdf'])->name('loans.agreement');
    Route::post('/loans/{loan}/sign', [CustomerLoanController::class, 'signAgreement'])->name('loans.sign');
    Route::get('/loans/{loan}/video-kyc', [CustomerLoanController::class, 'videoKyc'])->name('loans.video-kyc');
    Route::post('/loans/{loan}/video-kyc',[CustomerLoanController::class, 'storeVideoKyc'])->name('loans.video-kyc.store');

    // EMI
    Route::get('/emi',                [CustomerEmiController::class, 'index'])->name('emi.index');
    Route::post('/emi/{emi}/pay',     [CustomerEmiController::class, 'pay'])->name('emi.pay');

    // Deposits
    Route::get('/fd',                 [CustomerDepositController::class, 'fdIndex'])->name('fd.index');
    Route::get('/fd/create',          [CustomerDepositController::class, 'fdCreate'])->name('fd.create');
    Route::post('/fd',                [CustomerDepositController::class, 'fdStore'])->name('fd.store');
    Route::get('/fd/{fd}/certificate',[CustomerDepositController::class, 'fdCertificate'])->name('fd.certificate');

    Route::get('/rd',                 [CustomerDepositController::class, 'rdIndex'])->name('rd.index');
    Route::get('/rd/create',          [CustomerDepositController::class, 'rdCreate'])->name('rd.create');
    Route::post('/rd',                [CustomerDepositController::class, 'rdStore'])->name('rd.store');

    Route::get('/savings',            [CustomerDepositController::class, 'savingsIndex'])->name('savings.index');
    Route::post('/savings/open',      [CustomerDepositController::class, 'savingsOpen'])->name('savings.open');

    // Profile
    Route::get('/profile',            [CustomerProfileController::class, 'index'])->name('profile');
    Route::put('/profile',            [CustomerProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/upload',    [CustomerProfileController::class, 'uploadDoc'])->name('profile.upload');

    // Notifications
    Route::get('/notifications',      [NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
});

/* ---------- ADMIN PANEL ---------- */
Route::middleware(['auth', 'role:admin,manager,officer,auditor,recovery'])
    ->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard',                  [AdminDashboard::class, 'index'])->name('dashboard');

    // Loans
    Route::get('/loans',                      [AdminLoanController::class, 'index'])->name('loans.index');
    Route::get('/loans/{loan}',               [AdminLoanController::class, 'show'])->name('loans.show');
    Route::post('/loans/{loan}/kyc',          [AdminLoanController::class, 'verifyKyc'])->name('loans.kyc');
    Route::post('/loans/{loan}/credit',       [AdminLoanController::class, 'creditCheck'])->name('loans.credit');
    Route::post('/loans/{loan}/field',        [AdminLoanController::class, 'fieldVerify'])->name('loans.field');
    Route::post('/loans/{loan}/video-approve',[AdminLoanController::class, 'approveVideo'])->name('loans.video');
    Route::post('/loans/{loan}/offer',        [AdminLoanController::class, 'generateOffer'])->name('loans.offer');
    Route::post('/loans/{loan}/approve',      [AdminLoanController::class, 'approve'])->name('loans.approve');
    Route::post('/loans/{loan}/reject',       [AdminLoanController::class, 'reject'])->name('loans.reject');
    Route::post('/loans/{loan}/disburse',     [AdminLoanController::class, 'disburse'])->name('loans.disburse');

    // Customers
    Route::get('/customers',                  [AdminCustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{user}',           [AdminCustomerController::class, 'show'])->name('customers.show');
    Route::post('/customers/{user}/block',    [AdminCustomerController::class, 'block'])->name('customers.block');

    // Deposits admin
    Route::get('/fd',                         [AdminLoanController::class, 'fdIndex'])->name('fd.index');
    Route::get('/rd',                         [AdminLoanController::class, 'rdIndex'])->name('rd.index');
    Route::get('/savings',                    [AdminLoanController::class, 'savingsIndex'])->name('savings.index');

    // Reports
    Route::get('/reports',                    [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/collection',         [AdminReportController::class, 'collection'])->name('reports.collection');
    Route::get('/reports/defaulter',          [AdminReportController::class, 'defaulter'])->name('reports.defaulter');
    Route::get('/reports/loan',               [AdminReportController::class, 'loan'])->name('reports.loan');
    Route::get('/reports/export/{type}',      [AdminReportController::class, 'export'])->name('reports.export');

    // Staff (only admin)
    Route::middleware('role:admin')->group(function () {
        Route::get('/staff',           [AdminStaffController::class, 'index'])->name('staff.index');
        Route::get('/staff/create',    [AdminStaffController::class, 'create'])->name('staff.create');
        Route::post('/staff',          [AdminStaffController::class, 'store'])->name('staff.store');
        Route::delete('/staff/{user}', [AdminStaffController::class, 'destroy'])->name('staff.destroy');
    });

    // Accounting
    Route::get('/accounting/cashbook',[AccountingController::class, 'cashbook'])->name('accounting.cashbook');
    Route::get('/accounting/ledger',  [AccountingController::class, 'ledger'])->name('accounting.ledger');
    Route::get('/accounting/pnl',     [AccountingController::class, 'pnl'])->name('accounting.pnl');
});
