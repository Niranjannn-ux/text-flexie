<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;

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

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service:slug}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/providers', [ProviderController::class, 'index'])->name('providers.index');
Route::get('/providers/{provider}', [ProviderController::class, 'show'])->name('providers.show');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Authentication Routes (Laravel Breeze)
require __DIR__.'/auth.php';

// Protected Routes
Route::middleware('auth')->group(function () {
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Client Routes
    Route::prefix('client')->name('client.')->middleware('role:client')->group(function () {
        Route::get('/dashboard', [ClientDashboardController::class, 'index'])->name('dashboard');
        Route::get('/bookings', [ClientBookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [ClientBookingController::class, 'show'])->name('bookings.show');
        Route::post('/bookings', [ClientBookingController::class, 'store'])->name('bookings.store');
        Route::patch('/bookings/{booking}/cancel', [ClientBookingController::class, 'cancel'])->name('bookings.cancel');
        Route::post('/bookings/{booking}/review', [ClientReviewController::class, 'store'])->name('reviews.store');
    });
    
    // Provider Routes
    Route::prefix('provider')->name('provider.')->middleware('role:provider')->group(function () {
        Route::get('/dashboard', [ProviderDashboardController::class, 'index'])->name('dashboard');
        Route::resource('services', ProviderServiceController::class);
        Route::get('/bookings', [ProviderBookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [ProviderBookingController::class, 'show'])->name('bookings.show');
        Route::patch('/bookings/{booking}/accept', [ProviderBookingController::class, 'accept'])->name('bookings.accept');
        Route::patch('/bookings/{booking}/reject', [ProviderBookingController::class, 'reject'])->name('bookings.reject');
        Route::patch('/bookings/{booking}/complete', [ProviderBookingController::class, 'complete'])->name('bookings.complete');
        Route::get('/analytics', [ProviderAnalyticsController::class, 'index'])->name('analytics');
        Route::get('/earnings', [ProviderEarningsController::class, 'index'])->name('earnings');
    });
    
    // Serviceman Routes
    Route::prefix('serviceman')->name('serviceman.')->middleware('role:serviceman')->group(function () {
        Route::get('/dashboard', [ServicemanDashboardController::class, 'index'])->name('dashboard');
        Route::get('/assignments', [ServicemanAssignmentController::class, 'index'])->name('assignments.index');
        Route::get('/assignments/{booking}', [ServicemanAssignmentController::class, 'show'])->name('assignments.show');
        Route::patch('/assignments/{booking}/start', [ServicemanAssignmentController::class, 'start'])->name('assignments.start');
        Route::patch('/assignments/{booking}/complete', [ServicemanAssignmentController::class, 'complete'])->name('assignments.complete');
        Route::get('/earnings', [ServicemanEarningsController::class, 'index'])->name('earnings');
    });
    
    // Admin Routes
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', AdminUserController::class);
        Route::resource('categories', AdminCategoryController::class);
        Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
        Route::get('/analytics', [AdminAnalyticsController::class, 'index'])->name('analytics');
        Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::patch('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
    });
});

// API Routes for AJAX requests
Route::prefix('api')->name('api.')->group(function () {
    Route::get('/services/search', [ServiceController::class, 'search'])->name('services.search');
    Route::get('/providers/search', [ProviderController::class, 'search'])->name('providers.search');
    Route::get('/categories', [ServiceController::class, 'categories'])->name('categories');
    Route::post('/bookings/quote', [BookingController::class, 'requestQuote'])->name('bookings.quote');
    Route::post('/notifications/mark-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
});

// Webhook Routes
Route::prefix('webhooks')->name('webhooks.')->group(function () {
    Route::post('/stripe', [StripeWebhookController::class, 'handle'])->name('stripe');
    Route::post('/razorpay', [RazorpayWebhookController::class, 'handle'])->name('razorpay');
    Route::post('/whatsapp', [WhatsAppWebhookController::class, 'handle'])->name('whatsapp');
});
