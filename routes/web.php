<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketApiController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/tickets'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
Route::get('/tickets/export', [TicketController::class, 'export'])->name('tickets.export');

Route::middleware('auth')->group(function () {
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}/edit', [TicketController::class, 'edit'])->whereNumber('ticket')->name('tickets.edit');
    Route::post('/tickets/{ticket}/comments', [TicketController::class, 'storeComment'])->whereNumber('ticket')->name('tickets.comments.store');
    Route::put('/tickets/{ticket}', [TicketController::class, 'update'])->whereNumber('ticket')->name('tickets.update');
    Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])->whereNumber('ticket')->name('tickets.destroy');
    // API Endpoint untuk Tiket
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/tickets', [TicketApiController::class, 'index'])
            ->name('tickets.index');

        Route::post('/tickets', [TicketApiController::class, 'store'])
            ->name('tickets.store');

        Route::get('/tickets/{ticket}', [TicketApiController::class, 'show'])
            ->name('tickets.show');
    });
});

Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->whereNumber('ticket')->name('tickets.show');
Route::get('/profil-pelapor', [TicketController::class, 'profil'])->name('tickets.profil');

Route::get('/cek-instalasi', function () {
    return view('cek-instalasi', [
        'namaAplikasi' => 'Helpdesk TI Kampus',
        'versiPhp' => PHP_VERSION,
    ]);
});
