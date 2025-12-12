<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortalController;

Route::get('/', [PortalController::class, 'showLogin'])->name('login');
Route::post('/login', [PortalController::class, 'login'])->name('login.post');
Route::get('/register', [PortalController::class, 'showRegister'])->name('register');
Route::post('/register', [PortalController::class, 'register'])->name('register.post');
Route::post('/logout', [PortalController::class, 'logout'])->name('logout');

Route::middleware(['protected'])->group(function () {
    
    Route::get('/dashboard', [PortalController::class, 'dashboard'])->name('dashboard');
    Route::post('/ticket', [PortalController::class, 'storeTicket'])->name('ticket.store');
    Route::delete('/ticket/{id}', [PortalController::class, 'deleteTicket'])->name('ticket.delete');

    Route::get('/ticket/{id}/edit', [PortalController::class, 'editTicket'])->name('ticket.edit');
    Route::put('/ticket/{id}', [PortalController::class, 'updateTicket'])->name('ticket.update');

});