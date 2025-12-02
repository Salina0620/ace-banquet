<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\VenueStatController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/login', function() {
    return redirect()->route('admin.login');
})->name('login');


// Home page with dynamic events
Route::get('/', [EventController::class, 'showHomepage'])->name('home');

// Admin dashboard

// Route::get('/admin/dashboard', function () {
//     return view('admin.dashboard');
// })->name('admin.dashboard');

// Admin panel resources
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('galleries', GalleryController::class);
    Route::resource('rooms', RoomController::class);
    Route::resource('events', EventController::class);
    Route::resource('abouts', AboutUsController::class);
    Route::resource('contacts', ContactController::class);
    Route::resource('venue_stats', VenueStatController::class);


    Route::middleware('guest:admin')->group(function () {
        Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
        Route::post('login', [LoginController::class, 'login'])->name('login.post');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::post('logout', [LoginController::class, 'logout'])->name('logout');
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });
});


Route::get('/about-us', [AboutUsController::class, 'show'])->name('about');


Route::get('/gallery', [GalleryController::class, 'frontendGallery'])->name('gallery');

Route::post('/contact-us', [ContactController::class, 'store'])->name('contact.store');

Route::get('/contact-us', function () {
    return view('contactus');
})->name('contact');
