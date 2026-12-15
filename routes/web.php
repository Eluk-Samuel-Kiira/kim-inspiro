<?php

use App\Http\Controllers\{ ProfileController,BookingController };
use App\Http\Controllers\Admin\{ DashboardController };
use Illuminate\Support\Facades\Route;


Route::get('/', [BookingController::class, 'index'])->name('home');


// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('dashboard/stats', [DashboardController::class, 'getStats'])->name('admin.dashboard.stats');
});

use App\Http\Controllers\Admin\LandingPageController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\{ TeamMemberController, TestimonialController };

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/landing-page', [LandingPageController::class, 'index'])->name('landing-page.index');
    Route::post('/landing-page', [LandingPageController::class, 'update'])->name('landing-page.update');

    Route::resource('services', ServiceController::class)->except(['create', 'show', 'edit']);
    Route::patch('services/{service}/toggle', [ServiceController::class, 'toggleStatus'])->name('services.toggle');

    Route::resource('team', TeamMemberController::class)->except(['create', 'show', 'edit']);
    Route::patch('team/{team}/toggle', [TeamMemberController::class, 'toggleStatus'])->name('team.toggle');

    Route::resource('testimonials', TestimonialController::class)->except(['create', 'show', 'edit']);
    Route::patch('testimonials/{testimonial}/toggle', [TestimonialController::class, 'toggleApproval'])->name('testimonials.toggle');
    
});

use App\Http\Controllers\Admin\BookingController as AdminBookingController;

// Public Route (For the website form)
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');

use App\Http\Controllers\Settings\{ArtisanCommandController };
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/artisan',       [ArtisanCommandController::class, 'index'])->name('artisan.index');
    Route::post('/artisan/run',  [ArtisanCommandController::class, 'run'])->name('artisan.run');
});

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // ... other routes
    Route::get('bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('bookings/data', [AdminBookingController::class, 'data'])->name('bookings.data');
    Route::patch('bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');
    Route::delete('bookings/{booking}', [AdminBookingController::class, 'destroy'])->name('bookings.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
});


use App\Http\Controllers\Admin\BlogPostController;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // ... other routes
    Route::resource('blog', BlogPostController::class)->except(['create', 'show', 'edit']);
    Route::patch('blog/{blog}/toggle', [BlogPostController::class, 'togglePublish'])->name('blog.toggle');
});

use App\Http\Controllers\BlogController;

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');


require __DIR__.'/auth.php';
require __DIR__.'/user.php';
