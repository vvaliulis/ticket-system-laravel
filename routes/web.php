<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

//Tai automatiškai sukuria visus CRUD maršrutus:
use App\Http\Controllers\TicketController;

Route::middleware(['auth'])->group(function () {
    Route::resource('tickets', TicketController::class);
});
use App\Http\Controllers\CommentController;

Route::post('/tickets/{ticket}/comments', [CommentController::class, 'store'])
    ->name('comments.store');

Route::patch('/tickets/{ticket}/status', [TicketController::class, 'updateStatus'])
    ->name('tickets.updateStatus');

Route::post('/tickets/{ticket}/reply', [CommentController::class, 'reply'])
    ->middleware('auth')
    ->name('comments.reply');

use App\Http\Controllers\CategoryController;

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
});


