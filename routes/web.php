<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;

// Página inicial pública
Route::get('/', fn() => view('index'))->name('index');

// Páginas públicas
Route::get('/sobre', fn() => view('sobre'))->name('sobre');
Route::get('/aulas', fn() => view('aulas'))->name('aulas');
Route::get('/contato', fn() => view('contato'))->name('contato');

// Autenticação (login, register, logout etc.)
Auth::routes();

// Dashboard / área logada
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
});



Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/admin', [AdminController::class, 'index']) -> name('admin');


Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
