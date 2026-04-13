<?php

use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Guest: Login & Register
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'postLogin'])->name('login.post');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'postRegister'])->name('register.post');

// Auth: Hanya untuk yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    // User: Booking
    Route::get('/booking/{id}', [BookingController::class, 'show'])->name('booking.index'); 
    Route::post('/booking/{id}', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/history', [BookingController::class, 'history'])->name('booking.history');

    // User: Konfirmasi Pembayaran
    Route::get('/transaction/{bookingId}/confirm', [TransactionController::class, 'create'])->name('transaction.create');
    Route::post('/transaction/{bookingId}/confirm', [TransactionController::class, 'store'])->name('transaction.store');

    // Admin: Jadwal
    Route::get('/admin/schedules/create', [AdminScheduleController::class, 'create']);
    Route::post('/admin/schedules/store', [AdminScheduleController::class, 'store']);
    Route::get('/admin/schedules/edit/{id}', [AdminScheduleController::class, 'edit']);
    Route::post('/admin/schedules/update/{id}', [AdminScheduleController::class, 'update']);
    Route::get('/admin/schedules/delete/{id}', [AdminScheduleController::class, 'destroy']);
    
    // Admin: Booking
    Route::get('/admin/bookings', [AdminBookingController::class, 'index']);

    // Admin: Transaksi (Approve/Reject)
    Route::post('/admin/transactions/approve/{id}', [AdminTransactionController::class, 'approve'])->name('admin.transaction.approve');
    Route::post('/admin/transactions/reject/{id}', [AdminTransactionController::class, 'reject'])->name('admin.transaction.reject');

    
});