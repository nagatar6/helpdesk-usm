<?php

use App\Http\Controllers\{AuthController, TicketApiController, TicketController, TicketReplyController};
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('tickets.index'));

Route::get('/cek-instalasi', function () {
    return view('cek-instalasi', [
        'namaAplikasi' => 'Helpdesk TI Kampus',
        'versiPhp' => PHP_VERSION,
        'namaMahasiswa' => 'Alya Pratama',
        'kelas' => 'TI-4A',
        'alatTerpasang' => [
            'PHP & Laravel Herd',
            'Composer 2',
            'SQLite (PDO SQLite)',
        ],
    ]);
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/profil-pelapor', [TicketController::class, 'profil'])->name('tickets.profil');
    Route::resource('tickets', TicketController::class);
    Route::post('/tickets/{ticket}/replies', [TicketReplyController::class, 'store'])->name('tickets.replies.store');

    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/summary', [TicketApiController::class, 'summary'])->name('summary');
        Route::get('/tickets', [TicketApiController::class, 'index'])->name('tickets.index');
        Route::post('/tickets', [TicketApiController::class, 'store'])->name('tickets.store');
        Route::get('/tickets/{ticket}', [TicketApiController::class, 'show'])->name('tickets.show');
        Route::patch('/tickets/{ticket}/status', [TicketApiController::class, 'updateStatus'])->name('tickets.status');
        Route::delete('/tickets/{ticket}', [TicketApiController::class, 'destroy'])->name('tickets.destroy');
    });
});