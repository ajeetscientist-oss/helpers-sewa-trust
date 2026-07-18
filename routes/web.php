<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Public\BloodDonationController;
use App\Http\Controllers\Donor\DonorController;
use App\Http\Controllers\BloodRequest\BloodRequestController;
use App\Http\Controllers\Public\NewsController;
use App\Http\Controllers\Public\EventController;
use App\Http\Controllers\Public\GalleryController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\TreePlantationController;
use App\Http\Controllers\Public\GeocodingController;
use App\Http\Controllers\Public\LeaderboardController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// ──────────────────────────────────────────
// Public Routes
// ──────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('blood-donation')->name('blood-donation.')->group(function () {
    Route::get('/', [BloodDonationController::class, 'index'])->name('index');
    Route::get('/search', [BloodDonationController::class, 'search'])->name('search');
    Route::get('/camps', [BloodDonationController::class, 'camps'])->name('camps');
});

Route::get('/impact', [\App\Http\Controllers\Public\ImpactController::class, 'index'])->name('impact');

Route::get('/blood-requests', [BloodRequestController::class, 'index'])->name('blood-requests.index');

// ──────────────────────────────────────────
// Guest Routes (unauthenticated only)
// ──────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');
});

// ──────────────────────────────────────────
// Authenticated Routes
// ──────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // Profile Routes
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    // In-app notifications
    Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markRead'])->name('notifications.read');

    // Donor Routes
    Route::prefix('donor')->name('donor.')->group(function () {
        Route::get('/register', [DonorController::class, 'create'])->name('register');
        Route::post('/register', [DonorController::class, 'store'])->name('store');
        Route::get('/dashboard', [DonorController::class, 'dashboard'])->name('dashboard');
        Route::get('/donations', [\App\Http\Controllers\Donor\DonationHistoryController::class, 'index'])->name('donations');
        Route::post('/availability', [DonorController::class, 'toggleAvailability'])->name('availability');
    });

    // Blood Request Routes
    Route::prefix('blood-requests')->name('blood-requests.')->group(function () {
        Route::get('/create', [BloodRequestController::class, 'create'])->name('create');
        Route::post('/', [BloodRequestController::class, 'store'])->name('store')->middleware('throttle:blood-request');
        Route::get('/my-requests', [BloodRequestController::class, 'myRequests'])->name('my-requests');
        Route::get('/{bloodRequest}', [BloodRequestController::class, 'show'])->name('show');
    });

    // Blood Camps (Auth)
    Route::prefix('blood-camps')->name('blood-camps.')->group(function () {
        Route::get('/{camp}/scanner', [\App\Http\Controllers\Public\BloodCampController::class, 'scanner'])->name('scanner');
        Route::post('/{camp}/check-in', [\App\Http\Controllers\Public\BloodCampController::class, 'checkIn'])->name('check-in');
    });

    // Volunteer Routes (Auth)
    Route::prefix('volunteer')->name('volunteer.')->group(function () {
        Route::get('/apply', [\App\Http\Controllers\Public\VolunteerController::class, 'apply'])->name('apply');
        Route::post('/apply', [\App\Http\Controllers\Public\VolunteerController::class, 'store'])->name('store');
        Route::get('/dashboard', [\App\Http\Controllers\Volunteer\DashboardController::class, 'index'])->name('dashboard');
        
        Route::prefix('tasks')->name('tasks.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Volunteer\TaskController::class, 'index'])->name('index');
            Route::get('/{task}', [\App\Http\Controllers\Volunteer\TaskController::class, 'show'])->name('show');
            Route::post('/{task}/status', [\App\Http\Controllers\Volunteer\TaskController::class, 'updateStatus'])->name('update-status');
        });
    });
});

// Blood Camps Public Routes
Route::prefix('blood-camps')->name('blood-camps.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Public\BloodCampController::class, 'index'])->name('index');
    Route::get('/{camp}', [\App\Http\Controllers\Public\BloodCampController::class, 'show'])->name('show');
});

// Volunteer Public Route
Route::get('/volunteer', [\App\Http\Controllers\Public\VolunteerController::class, 'index'])->name('volunteer.index');

// Donation Public Routes
Route::prefix('donate')->name('donate.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Public\DonationController::class, 'index'])->name('index');
    Route::get('/checkout', [\App\Http\Controllers\Public\DonationController::class, 'checkout'])->name('checkout');
    Route::post('/process', [\App\Http\Controllers\Public\DonationController::class, 'process'])->name('process');
    
    // Simulated payment routes
    Route::get('/simulate-payment/{donation:uuid}', [\App\Http\Controllers\Public\DonationController::class, 'simulatePayment'])->name('simulate-payment');
    Route::post('/callback/{donation:uuid}', [\App\Http\Controllers\Public\DonationController::class, 'callback'])->name('callback');
    
    // Live payment and Webhook routes
    Route::get('/pay/{donation:uuid}', [\App\Http\Controllers\Public\DonationController::class, 'pay'])->name('pay');
    Route::post('/webhook/razorpay', [\App\Http\Controllers\Public\DonationController::class, 'webhook'])->name('webhook.razorpay');
    
    Route::get('/success/{donation:uuid}', [\App\Http\Controllers\Public\DonationController::class, 'success'])->name('success');
    Route::get('/receipt/{donation:uuid}', [\App\Http\Controllers\Public\DonationController::class, 'downloadReceipt'])->name('receipt');
    Route::get('/campaign/{campaign:slug}', [\App\Http\Controllers\Public\DonationController::class, 'show'])->name('campaign.show');
});

// Projects Public Routes
Route::prefix('projects')->name('projects.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Public\ProjectController::class, 'index'])->name('index');
    Route::get('/{project:slug}', [\App\Http\Controllers\Public\ProjectController::class, 'show'])->name('show');
});

// News Routes
Route::prefix('news')->name('news.')->group(function () {
    Route::get('/', [NewsController::class, 'index'])->name('index');
    Route::get('/{slug}', [NewsController::class, 'show'])->name('show');
});

// Events Routes
Route::prefix('events')->name('events.')->group(function () {
    Route::get('/', [EventController::class, 'index'])->name('index');
    Route::get('/{slug}', [EventController::class, 'show'])->name('show');
});

// Gallery Routes
Route::prefix('gallery')->name('gallery.')->group(function () {
    Route::get('/', [GalleryController::class, 'index'])->name('index');
    Route::get('/{slug}', [GalleryController::class, 'show'])->name('show');
});

// Contact Route
Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:contact');

// Tree Plantation Routes
Route::get('/tree-plantation', [TreePlantationController::class, 'index'])->name('tree-plantation.index');

// Geocoding API (Public)
Route::get('/api/geocode', [GeocodingController::class, 'geocode'])->name('api.geocode');

// Leaderboard Route (Public)
Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard.index');

// CMS Pages (Dynamic routing - MUST BE AT THE BOTTOM)
// Exclude 'admin' prefix to avoid conflicts with Filament panel routes
Route::get('/{slug}', [PageController::class, 'show'])
    ->name('page.show')
    ->where('slug', '^(?!admin|tree-plantation|api|leaderboard).*$');
