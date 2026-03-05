<?php

use App\Http\Controllers\Artisan\DashboardController as ArtisanDashboardController;
use App\Http\Controllers\Artisan\ProfileController;
use App\Http\Controllers\ArtisanBrowseController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Client\DashboardController as ClientDashboardController;
use App\Http\Controllers\Client\JobController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - With Email Verification Code
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/browse-artisans', [ArtisanBrowseController::class, 'index'])->name('artisan');
Route::get('/artisans/{artisan}', [ArtisanBrowseController::class, 'show'])->name('artisans.show');

// Authentication Routes - Client
Route::middleware('guest')->prefix('client')->name('client.')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'showClientLogin'])->name('login');
    Route::post('/login/send-code', [AuthController::class, 'sendClientLoginCode'])->name('login.send-code');
    
    // Register
    Route::get('/register', [AuthController::class, 'showClientRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'clientRegister']);
    Route::post('/register/complete', [AuthController::class, 'completeClientRegistration'])->name('register.complete');
    
    // Verification
    Route::get('/verify', [AuthController::class, 'showClientVerify'])->name('verify.show');
    Route::post('/verify', [AuthController::class, 'verifyClientLogin'])->name('verify');
});

// Authentication Routes - Artisan
Route::middleware('guest')->prefix('artisan')->name('artisan.')->group(function () {

    // Register
    Route::get('/register', [AuthController::class, 'showArtisanRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'artisanRegister']);
    Route::post('/register/complete', [AuthController::class, 'completeArtisanRegistration'])->name('register.complete');
    

});

// Resend Code (both client and artisan)
Route::post('/resend-code', [AuthController::class, 'resendCode'])->name('resend.code');

// Logout (for both)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Client Routes (Protected by auth middleware)
Route::middleware(['auth'])->prefix('client')->name('client.')->group(function () {
    Route::get('/dashboard', [ClientDashboardController::class, 'index'])->name('dashboard');
    
    // Jobs
    Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
    Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
    Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');
    Route::put('/jobs/{job}', [JobController::class, 'update'])->name('jobs.update');
    Route::delete('/jobs/{job}', [JobController::class, 'destroy'])->name('jobs.destroy');
    
    // Favorites
    Route::post('/favorites/{artisan}', [ClientDashboardController::class, 'addFavorite'])->name('favorites.add');
    Route::delete('/favorites/{artisan}', [ClientDashboardController::class, 'removeFavorite'])->name('favorites.remove');
    Route::get('/favorites', [ClientDashboardController::class, 'favorites'])->name('favorites');
});

// Artisan Routes (Protected by auth middleware)
Route::middleware(['auth'])->prefix('artisan')->name('artisan.')->group(function () {
    Route::get('/dashboard', [ArtisanDashboardController::class, 'index'])->name('dashboard');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/portfolio', [ProfileController::class, 'uploadPortfolio'])->name('profile.portfolio');
    Route::delete('/profile/portfolio/{id}', [ProfileController::class, 'deletePortfolio'])->name('profile.portfolio.delete');
    
    // Jobs
    Route::get('/jobs', [ArtisanDashboardController::class, 'availableJobs'])->name('jobs.available');
    Route::get('/jobs/{job}', [ArtisanDashboardController::class, 'showJob'])->name('jobs.show');
    Route::post('/jobs/{job}/bid', [ArtisanDashboardController::class, 'submitBid'])->name('jobs.bid');
    Route::get('/my-jobs', [ArtisanDashboardController::class, 'myJobs'])->name('jobs.mine');
    
    // Bids
    Route::get('/bids', [ArtisanDashboardController::class, 'myBids'])->name('bids');
    
    // Earnings
    Route::get('/earnings', [ArtisanDashboardController::class, 'earnings'])->name('earnings');
    
    // Reviews
    Route::get('/reviews', [ArtisanDashboardController::class, 'reviews'])->name('reviews');
});

// Messages (Both client and artisan)
Route::middleware('auth')->group(function () {
    Route::get('/messages', [MessageController::class, 'index'])->name('messages');
    Route::get('/messages/{user}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
    Route::post('/messages/{message}/read', [MessageController::class, 'markAsRead'])->name('messages.read');
});

// Shorthand routes for your current setup (redirects)
Route::get('/client', function() {
    if (Auth::check()) {
        return redirect()->route('client.dashboard');
    }
    return redirect()->route('client.login');
})->name('client');

Route::get('/job', function() {
    if (Auth::check()) {
        return redirect()->route('client.jobs.create');
    }
    return redirect()->route('client.login');
})->name('job');

Route::get('/profile', function() {
    if (Auth::check() && Auth::user()->user_type === 'artisan') {
        return redirect()->route('artisan.profile.edit');
    }
    return redirect()->route('artisan.login');
})->name('profile');