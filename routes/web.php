<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContactController;

use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| All web (HTML) routes are handled by dedicated controller methods,
| following proper Laravel MVC convention.
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', fn() => redirect()->route('home'))->name('dashboard');
Route::get('/admin', fn() => redirect()->route('home'))->name('admin');

Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
