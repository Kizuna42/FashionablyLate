<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ContactController::class, 'index'])->name('contact.index');
Route::get('/fix', [ContactController::class, 'edit'])->name('contact.fix');
Route::post('/confirm', [ContactController::class, 'confirm'])->middleware('throttle:30,1,confirm')->block()->name('contact.confirm');
Route::post('/store', [ContactController::class, 'store'])->middleware('throttle:30,1,submit')->block()->name('contact.store');
Route::get('/thanks', [ContactController::class, 'thanks'])->name('contact.thanks');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1,login');
});
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'can:manage-contacts'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->block()->name('index');
    Route::get('/search', [AdminController::class, 'index'])->block()->name('search');
    Route::post('/search', [AdminController::class, 'search'])->block()->name('filter');
    Route::get('/contacts/{contact}', [AdminController::class, 'show'])->block()->name('show');
    Route::get('/export', [AdminController::class, 'export'])->block()->name('export');
});

Route::middleware(['auth', 'can:manage-contacts'])->group(function () {
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [RegisterController::class, 'register'])
        ->middleware('throttle:5,1,register');
});
