<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\OwnerDashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Public Routes - Accessible to Everyone
|--------------------------------------------------------------------------
*/

// Public dashboard (homepage)
Route::get('/', function () {
    return view('dashboard');
})->name('home');

// Public pages - accessible without login
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// Public feedback routes (accessible to all)
Route::get('/feedback', [FeedbackController::class, 'create'])->name('feedback.create');
Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');

// Custom login routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// Authentication routes (excluding login as we have custom one above)
Auth::routes(['login' => false]);

/*
|--------------------------------------------------------------------------
| Protected Routes - Require Authentication
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    // Redirect authenticated users to the home page
    Route::get('/home', [HomeController::class, 'index'])->name('home');

// Admin Dashboard - All routes grouped with admin middleware and prefix
    Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/view-vehicles', [AdminDashboardController::class, 'viewVehicles'])->name('viewVehicles'); // ✅ add this line
        Route::delete('/user/{id}', [AdminDashboardController::class, 'deleteUser'])->name('deleteUser');
        Route::delete('/vehicle/{id}', [AdminDashboardController::class, 'deleteVehicle'])->name('deleteVehicle');
    });

    // Owner Dashboard and Car Management
    Route::prefix('owner')->name('owner.')->middleware(['auth', 'owner'])->group(function () {
        Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/add-car', [OwnerDashboardController::class, 'create'])->name('addCar');
        Route::post('/store-car', [OwnerDashboardController::class, 'storeCar'])->name('storeCar');
        Route::get('/edit-car/{id}', [OwnerDashboardController::class, 'edit'])->name('editCar');
        Route::put('/update-car/{id}', [OwnerDashboardController::class, 'updateCar'])->name('updateCar');
        Route::delete('/delete-car/{id}', [OwnerDashboardController::class, 'deleteCar'])->name('deleteCar');
        Route::get('/bookings', [OwnerDashboardController::class, 'viewBookings'])
            ->name('bookings');
    });

    Route::prefix('customer')->name('customer.')->middleware(['auth', 'customer'])->group(function () {
        Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('dashboard');
        Route::post('/book-vehicle/{id}', [CustomerController::class, 'bookVehicle'])->name('bookVehicle');
        Route::get('/profile', [CustomerController::class, 'profile'])->name('profile');
        Route::post('/profile/update', [CustomerController::class, 'updateProfile'])->name('updateProfile');


        Route::get('/booking-history', [CustomerController::class, 'bookingHistory'])->name('bookingHistory');
    });

});
