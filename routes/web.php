<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

Route::view('/', 'landingpage')->name('landing');
Route::view('/login', 'login')->name('login');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

/* ITEMS */
Route::get('/items', [ItemController::class, 'index'])->name('items.index');
Route::get('/items/archived', [ItemController::class, 'archived'])->name('items.archived');

Route::post('/items', [ItemController::class, 'store'])->name('items.store');
Route::put('/items/{id}', [ItemController::class, 'update'])->name('items.update');

Route::post('/items/{id}/archive', [ItemController::class, 'archive'])->name('items.archive');
Route::post('/items/{id}/restore', [ItemController::class, 'restore'])->name('items.restore');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

