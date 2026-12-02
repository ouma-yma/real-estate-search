<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EstimationController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ListingController as AdminListingController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\EstimationAdminController;
use App\Http\Controllers\Admin\ProfileController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
Route::get('/properties/{listing}', [PropertyController::class, 'show'])->name('properties.show');

Route::view('/sell', 'sell')->name('sell');
Route::view('/portal', 'portal')->name('portal');
Route::view('/about', 'about')->name('about');

Route::get('/contact',  [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Public estimation form (the "Estimation gratuite" CTA on /sell)
Route::post('/estimation', [EstimationController::class, 'store'])->name('estimation.store');

/*
|--------------------------------------------------------------------------
| Authentication & 2FA Routes
|--------------------------------------------------------------------------
*/

Route::get('/login',  [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::get('/login/verify',  [AuthController::class, 'showVerifyForm'])->name('2fa.verify');
Route::post('/login/verify', [AuthController::class, 'verifyCode'])->name('2fa.verify.post')->middleware('throttle:10,1');
Route::post('/login/resend', [AuthController::class, 'resendCode'])->name('2fa.resend')->middleware('throttle:3,1');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Routes (PROTECTED — requires auth)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Profile (Password & 2FA)
    Route::get('profile',          [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('profile/2fa',     [ProfileController::class, 'toggleTwoFactor'])->name('profile.2fa');

    // Listings CRUD
    Route::resource('listings', AdminListingController::class)
        ->except(['show'])
        ->parameters(['listings' => 'listing:id']);

    // Listing Images
    Route::delete('listings/{listing}/images/{image}', [AdminListingController::class, 'destroyImage'])
        ->name('listings.images.destroy');

    // Reservations / Contact Messages
    Route::get('reservations',                  [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('reservations/{message}',        [ReservationController::class, 'show'])->name('reservations.show');
    Route::patch('reservations/{message}/read', [ReservationController::class, 'markRead'])->name('reservations.read');
    Route::delete('reservations/{message}',     [ReservationController::class, 'destroy'])->name('reservations.destroy');

    // Estimation Requests (admin only)
    Route::get('estimations',                       [EstimationAdminController::class, 'index'])->name('estimations.index');
    Route::patch('estimations/{estimation}/status', [EstimationAdminController::class, 'updateStatus'])->name('estimations.updateStatus');
});