<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PropertyController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/properties');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
    Route::get('/my-listings', [PropertyController::class, 'mine'])->name('properties.mine');
    Route::get('/properties/create', [PropertyController::class, 'create'])->name('properties.create');
    Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');
    Route::get('/properties/{property}/image', [PropertyController::class, 'image'])->name('properties.image');
    Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])->can('update', 'property')->name('properties.edit');
    Route::put('/properties/{property}', [PropertyController::class, 'update'])->can('update', 'property')->name('properties.update');
    Route::delete('/properties/{property}', [PropertyController::class, 'destroy'])->can('delete', 'property')->name('properties.destroy');
});
