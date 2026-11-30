<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SocialAuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BankAccountController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\BeneficiaryController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\Agent\RegistrationController;
use App\Http\Controllers\Agent\DashboardController as AgentDashboardController;
use App\Http\Controllers\Agent\TransactionController;
use App\Http\Controllers\Agent\ProfileController;

// GUEST ROUTES
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
    Route::post('/register', [AuthController::class, 'register'])->name('register');

    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// SOCIAL LOGIN
Route::get('/auth/google', [SocialAuthController::class, 'redirectGoogle'])->name('google.login');
Route::get('/auth/google/callback', [SocialAuthController::class, 'callbackGoogle']);

Route::get('/auth/facebook', [SocialAuthController::class, 'redirectFacebook'])->name('facebook.login');
Route::get('/auth/facebook/callback', [SocialAuthController::class, 'callbackFacebook']);

// DASHBOARDS BY ROLE
Route::middleware(['auth', 'role:admin'])->get('/admin/dashboard', function () {
    return view('dashboards.admin');
});

// USER ROUTES
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');

    Route::post(
        '/agents/{id}/request-cash-out',
        [\App\Http\Controllers\User\TransactionController::class, 'requestCashOut']
    )->name('user.request.cash-out');
});

Route::middleware(['auth', 'role:user'])->post('/agents/{id}/request-cash-out', [\App\Http\Controllers\User\TransactionController::class, 'requestCashOut'])->name('user.request.cash-out');

// AGENT REGISTRATION
Route::middleware(['auth'])->group(function () {
    Route::get('/agent/register', [RegistrationController::class, 'create'])->name('agent.register');
    Route::post('/agent/register', [RegistrationController::class, 'store'])->name('agent.register.store');
});

// AGENT ROUTES
Route::middleware(['auth', 'role:agent'])->prefix('agent')->name('agent.')->group(function () {
    Route::get('/dashboard', [AgentDashboardController::class, 'index'])->name('dashboard');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Transactions
    Route::view('/cash-in', 'agent.transactions.create')->name('cash-in.form');
    Route::post('/cash-in', [TransactionController::class, 'cashIn'])->name('cash-in');
    Route::post('/cash-out', [TransactionController::class, 'cashOut'])->name('cash-out');
    
    // Payouts
    Route::view('/payout/verify', 'agent.payouts.verify')->name('payout.verify.form');
    Route::post('/payout/verify', [TransactionController::class, 'verifyPayout'])->name('payout.verify');

    // Requests
    Route::post('/request/{id}/accept', [TransactionController::class, 'acceptRequest'])->name('request.accept');
    Route::post('/request/{id}/reject', [TransactionController::class, 'rejectRequest'])->name('request.reject');

    // Transfers
    Route::get('/track-transfer', [TransferController::class, 'trackForm'])
        ->name('transfers.track.form');

    Route::get('/track-transfer/status', [TransferController::class, 'trackStatus'])
        ->name('transfers.track.status');
});

// REVIEWS
Route::middleware(['auth'])->post('/agent/{agentId}/review', [\App\Http\Controllers\Agent\ReviewController::class, 'store'])->name('agent.review.store');

// PUBLIC AGENT DIRECTORY
Route::get('/agents', [\App\Http\Controllers\PublicAgentController::class, 'index'])->name('agents.index');
Route::get('/agents/{id}', [\App\Http\Controllers\PublicAgentController::class, 'show'])->name('agents.show');

// Home redirect
Route::get('/', function () {
    return redirect('/login');
});

Route::resource('bank_accounts', BankAccountController::class);
Route::resource('payment_methods', PaymentMethodController::class);
Route::resource('transfers', TransferController::class);
Route::resource('beneficiaries', BeneficiaryController::class);

Route::post('/transfers/{transfer}/accept', [TransferController::class, 'accept'])->name('transfers.accept');
Route::post('/transfers/{transfer}/cancel', [TransferController::class, 'cancel'])->name('transfers.cancel');

Route::post('/transfers/online', [TransferController::class, 'apiStoreOnline']);
Route::get('/transfers/online/create', [TransferController::class, 'createOnline'])
    ->name('transfers.createOnline');
Route::post('/transfers/online/store', [TransferController::class, 'storeOnline'])
    ->name('transfers.storeOnline');