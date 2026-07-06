<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SparepartController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\NotificationController;

Route::get('/', function () {
    Auth::logout();
    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('pelanggan.notifications.markAllRead');
    
    // Generic Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Generic Document Download
    Route::get('/tickets/{ticket}/pdf', [TicketController::class, 'pdf'])->name('tickets.pdf');
    Route::get('/tickets/{ticket}/warranty', [TicketController::class, 'warranty'])->name('tickets.warranty');

    // Admin Routes
    Route::middleware('role:admin')->group(function () {
        Route::resource('admin/spareparts', SparepartController::class);
        Route::resource('admin/customers', CustomerController::class);
        Route::get('admin/profile', [ProfileController::class, 'editAdmin'])->name('admin.profile.edit');
        Route::put('admin/profile', [ProfileController::class, 'updateAdmin'])->name('admin.profile.update');
        Route::get('admin/tickets', [TicketController::class, 'indexAdmin'])->name('admin.tickets.index');
        Route::put('admin/tickets/{ticket}', [TicketController::class, 'update'])->name('admin.tickets.update');
    });

    // Pelanggan Routes
    Route::middleware('role:pelanggan')->group(function () {
        Route::resource('tickets', TicketController::class)->only(['index', 'create', 'store']);
    });
});
