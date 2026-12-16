<?php

use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminEventController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AdminTicketController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CheckInController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ETicketController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentVerificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;

// ==========================================
// PUBLIC
// ==========================================

Route::get('/', [EventController::class, 'index'])
    ->name('home');

Route::get('/events', [EventController::class, 'index'])
    ->name('events.index');

Route::get('/events/{event}', [EventController::class, 'show'])
    ->name('events.show');

// ==========================================
// DASHBOARD PENGHUBUNG BREEZE
// ==========================================

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.dashboard');
})->middleware('auth')->name('dashboard');

// ==========================================
// ADMIN
// ==========================================

Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {

    // Dashboard Admin
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // CRUD EVENT
    Route::resource('admin/events', AdminEventController::class)
        ->except(['show'])
        ->names('admin.events');

    // CRUD KATEGORI
    Route::resource('admin/categories', AdminCategoryController::class)
        ->except(['show'])
        ->names('admin.categories');

    // CRUD TIKET
    Route::resource('admin/tickets', AdminTicketController::class)
        ->except(['show'])
        ->names('admin.tickets');

    // CRUD PESERTA
    Route::resource('admin/users', AdminUserController::class)
        ->except(['show'])
        ->names('admin.users');

    // LAPORAN PENJUALAN
    Route::get('/admin/reports', [AdminReportController::class, 'index'])
        ->name('admin.reports.index');

    // KONFIRMASI PEMBAYARAN
    Route::post('/admin/registrations/{registration}/confirm-payment', [PaymentVerificationController::class, 'confirm'])
        ->name('admin.payments.confirm');

    // TOLAK PENDAFTARAN
    Route::post('/admin/registrations/{registration}/reject', [PaymentVerificationController::class, 'reject'])
        ->name('admin.registrations.reject');

    // QR CHECK-IN
    Route::get('/admin/check-in', [CheckInController::class, 'index'])
        ->name('admin.checkin.index');

    Route::post('/admin/check-in/verify', [CheckInController::class, 'verify'])
        ->name('admin.checkin.verify');

    // SERTIFIKAT
    Route::post('/admin/registrations/{registration}/certificate', [CertificateController::class, 'issue'])
        ->name('admin.certificates.issue');
});

// ==========================================
// PESERTA
// ==========================================

Route::middleware(['auth', 'role:user'])->group(function () {

    // Dashboard Peserta
    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');

    // PENDAFTARAN EVENT
    Route::post('/registrations', [RegistrationController::class, 'store'])
        ->name('registrations.store');

    // PEMBAYARAN
    Route::get('/payments/{registration}', [PaymentController::class, 'show'])
        ->name('payments.show');

    Route::post('/payments/{registration}/qris', [PaymentController::class, 'selectQris'])
        ->name('payments.qris');

    Route::post('/payments/{registration}/cash', [PaymentController::class, 'selectCash'])
        ->name('payments.cash');

    // E-TICKET
    Route::get('/my-tickets/{registration}', [ETicketController::class, 'show'])
        ->name('tickets.show');

    // SERTIFIKAT PESERTA
    Route::get('/my-certificates/{certificate}', [CertificateController::class, 'show'])
        ->name('certificates.show');
});

// ==========================================
// PROFILE
// ==========================================

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// ==========================================
// AUTHENTICATION
// ==========================================

require __DIR__.'/auth.php';
