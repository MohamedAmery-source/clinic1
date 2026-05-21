<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AppointmentController;

// Routes العامة (بدون auth)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/specialties', [HomeController::class, 'specialties'])->name('specialties.index');
Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index'); // ⬅️ صححت إلى doctors.index
Route::get('/doctors/{doctor}', [DoctorController::class, 'show'])->name('doctors.show');

// Routes تتطلب تسجيل دخول (علقت middleware auth مؤقتاً)
// Route::middleware('auth')->group(function () {
    Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
    Route::post('/booking/confirm', [BookingController::class, 'confirm'])->name('booking.confirm');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');

    Route::post('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
// });

// Routes بديلة للتسجيل (مؤقتة حتى تنشئ نظام Authentication)
Route::get('/login', function () {
    return redirect('/');
})->name('login');

Route::get('/register', function () {
    return redirect('/');
})->name('register');

Route::get('/logout', function () {
    return redirect('/');
})->name('logout');
