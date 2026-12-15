<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/pasakumi');

Route::middleware('guest:member,admin')->group(function () {
    Route::get('/ieiet', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/ieiet', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/registreties', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registreties', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

// Members and admins
Route::middleware('auth:member,admin')->group(function () {
    Route::get('/pasakumi', [EventController::class, 'index'])->name('events.index');
    Route::post('/iziet', [AuthController::class, 'logout'])->name('logout');
});

// Members only
Route::middleware('auth:member')->group(function () {
    Route::post('/pasakumi/{event}/registreties', [RegistrationController::class, 'store'])->name('events.register');
    Route::delete('/pasakumi/{event}/registreties', [RegistrationController::class, 'destroy'])->name('events.unregister');
});

// Admins only (editing is further limited by role inside the controller)
Route::middleware('auth:admin')->prefix('administrators')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.panel');
    Route::post('/pasakumi', [AdminController::class, 'storeEvent'])->name('admin.events.store');
    Route::delete('/registracijas/{registration}', [AdminController::class, 'destroyRegistration'])->name('admin.registrations.destroy');
});
