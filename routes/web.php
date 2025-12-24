<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketCategoryController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssignmentGroupController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('assignment-groups', AssignmentGroupController::class)
        ->except(['show']);

    Route::resource('users', UserController::class);

    Route::get('tickets-export-pdf', [TicketController::class, 'exportPdf'])
        ->name('tickets.export-pdf');


    // Master Ticket Category (CRUD) - hanya admin (dicek di controller)
    Route::resource('ticket-categories', TicketCategoryController::class)
        ->names([
            'index'  => 'ticket-categories.index',
            'create' => 'ticket-categories.create',
            'store'  => 'ticket-categories.store',
            'edit'   => 'ticket-categories.edit',
            'update' => 'ticket-categories.update',
            'destroy' => 'ticket-categories.destroy',
        ]);

    Route::resource('tickets', TicketController::class)
        ->names([
            'index'  => 'tickets.index',
            'create' => 'tickets.create',
            'store'  => 'tickets.store',
            'show'   => 'tickets.show',
        ])->only(['index', 'create', 'store', 'show']);

    // Custom routes untuk perubahan status
    Route::post('tickets/{ticket}/start-progress', [TicketController::class, 'startProgress'])
        ->name('tickets.start-progress');

    Route::post('tickets/{ticket}/set-pending', [TicketController::class, 'setPending'])
        ->name('tickets.set-pending');

    Route::post('tickets/{ticket}/resume', [TicketController::class, 'resumeFromPending'])
        ->name('tickets.resume');

    Route::post('tickets/{ticket}/mark-done', [TicketController::class, 'markDone'])
        ->name('tickets.mark-done');

    Route::post('tickets/{ticket}/close', [TicketController::class, 'closeTicket'])
        ->name('tickets.close');

    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });
});
require __DIR__ . '/auth.php';
