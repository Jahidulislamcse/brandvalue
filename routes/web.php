<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\PackageRequestController;
use App\Http\Controllers\Admin\PaymentOptionController;
use App\Http\Controllers\Admin\PayoutController;
use App\Http\Controllers\Admin\ProfitController;
use App\Http\Controllers\Admin\RankController;
use App\Http\Controllers\Admin\ReferralController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvestorAuthController;
use App\Http\Controllers\InvestorPortalController;
use App\Http\Controllers\TtsController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Serve uploaded public storage files reliably (works even if cPanel blocks symlinks)
Route::get('/media/{path}', function (string $path) {
    $cleanPath = ltrim(str_replace('..', '', $path), '/');
    abort_unless(Storage::disk('public')->exists($cleanPath), 404);
    return Storage::disk('public')->response($cleanPath);
})->where('path', '.*')->name('media.show');

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tts', [TtsController::class, 'speak'])->name('tts.speak');
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Investor Registration (NID + OTP), Login & Member Portal
Route::prefix('investor')->name('investor.')->group(function () {
    Route::get('/register', [InvestorAuthController::class, 'showRegister'])->name('register');
    Route::get('/check-referral', [InvestorAuthController::class, 'checkReferral'])->name('check-referral');
    Route::post('/send-otp', [InvestorAuthController::class, 'sendOtp'])->name('send-otp');
    Route::post('/register', [InvestorAuthController::class, 'register'])->name('register.submit');
    Route::get('/login', [InvestorAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [InvestorAuthController::class, 'login'])->name('login.submit');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [InvestorAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [InvestorPortalController::class, 'dashboard'])->name('dashboard');
        Route::post('/request-package', [InvestorPortalController::class, 'requestPackage'])->name('request-package');
        Route::post('/requests/{packageRequest}/confirm-payment', [InvestorPortalController::class, 'confirmPayment'])->name('confirm-payment');
        Route::post('/profile-photo', [InvestorPortalController::class, 'updateProfilePhoto'])->name('profile-photo');
    });
});

// Formal Printable Receipt (Owner Member or Admin)
Route::middleware('auth')->get('/receipt/{packageRequest}', [InvestorPortalController::class, 'showReceipt'])->name('receipt.show');

// Admin Authentication
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // Protected Admin Panel Routes
    Route::middleware('admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Hero Slider Banners
        Route::get('/slides', [HeroSlideController::class, 'index'])->name('slides.index');
        Route::post('/slides', [HeroSlideController::class, 'store'])->name('slides.store');
        Route::put('/slides/{slide}', [HeroSlideController::class, 'update'])->name('slides.update');
        Route::delete('/slides/{slide}', [HeroSlideController::class, 'destroy'])->name('slides.destroy');

        // Site Settings (WhatsApp, Hero, Brand, Section Titles, Contact Info)
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

        // Companies & Share Portfolio
        Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
        Route::post('/companies', [CompanyController::class, 'store'])->name('companies.store');
        Route::put('/companies/{company}', [CompanyController::class, 'update'])->name('companies.update');
        Route::delete('/companies/{company}', [CompanyController::class, 'destroy'])->name('companies.destroy');

        // Investment Packages
        Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
        Route::post('/packages', [PackageController::class, 'store'])->name('packages.store');
        Route::put('/packages/{package}', [PackageController::class, 'update'])->name('packages.update');
        Route::delete('/packages/{package}', [PackageController::class, 'destroy'])->name('packages.destroy');

        // Marketing Payouts (Team & Referral)
        Route::get('/payouts', [PayoutController::class, 'index'])->name('payouts.index');
        Route::post('/payouts', [PayoutController::class, 'store'])->name('payouts.store');
        Route::put('/payouts/{payout}', [PayoutController::class, 'update'])->name('payouts.update');
        Route::delete('/payouts/{payout}', [PayoutController::class, 'destroy'])->name('payouts.destroy');

        // Leadership Ranks
        Route::get('/ranks', [RankController::class, 'index'])->name('ranks.index');
        Route::post('/ranks', [RankController::class, 'store'])->name('ranks.store');
        Route::put('/ranks/{rank}', [RankController::class, 'update'])->name('ranks.update');
        Route::delete('/ranks/{rank}', [RankController::class, 'destroy'])->name('ranks.destroy');

        // Registered Members & Package Requests
        Route::get('/members', [MemberController::class, 'index'])->name('members.index');
        Route::patch('/members/{user}/toggle', [MemberController::class, 'toggleActive'])->name('members.toggle');

        Route::get('/requests', [PackageRequestController::class, 'index'])->name('requests.index');
        Route::patch('/requests/{packageRequest}/contacted', [PackageRequestController::class, 'markContacted'])->name('requests.contacted');
        Route::post('/requests/{packageRequest}/payment-info', [PackageRequestController::class, 'providePaymentInfo'])->name('requests.payment-info');
        Route::post('/requests/{packageRequest}/approve', [PackageRequestController::class, 'approve'])->name('requests.approve');
        Route::patch('/requests/{packageRequest}/reject', [PackageRequestController::class, 'reject'])->name('requests.reject');

        // Reusable Payment Options (1-Click Send)
        Route::get('/payment-options', [PaymentOptionController::class, 'index'])->name('payment-options.index');
        Route::post('/payment-options', [PaymentOptionController::class, 'store'])->name('payment-options.store');
        Route::put('/payment-options/{paymentOption}', [PaymentOptionController::class, 'update'])->name('payment-options.update');
        Route::delete('/payment-options/{paymentOption}', [PaymentOptionController::class, 'destroy'])->name('payment-options.destroy');

        // Daily Profits & Investor Balance Ledger
        Route::get('/profits', [ProfitController::class, 'index'])->name('profits.index');
        Route::post('/profits/run', [ProfitController::class, 'runDaily'])->name('profits.run');

        // Referral Network & Commission Ledger
        Route::get('/referrals', [ReferralController::class, 'index'])->name('referrals.index');

        // Visitor Contact Messages & Attachments
        Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
        Route::patch('/messages/{message}/toggle', [MessageController::class, 'toggleRead'])->name('messages.toggle');
        Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
    });
});
