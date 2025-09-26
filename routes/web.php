<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\LoginController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

use Illuminate\Support\Facades\Auth;

// Route::get('/', [BeritaController::class, 'home'])->name('homepage');

// ## BACKEND ## //
Route::middleware(['auth'])->group(function () {
Route::get('/dashboard',[BeritaController::class, 'dasboard'])->name('dashboard');

});


// ## LOGIN REGISTER LOGOUT ## //
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'login')->name('login');
    Route::post('/loginproses', 'loginproses')->name('login.proses');
    // Registration routes disabled
    // Route::get('/register', 'register')->name('register');
    // Route::post('/registeruser', 'registerUser')->name('register.user');
    Route::get('/logout', 'logout')->name('logout');
});

// ## ACCOUNTS CRUD ## //
use App\Http\Controllers\AccountsController;

Route::middleware(['auth', 'checkrole:super admin,admin'])->group(function () {
    Route::get('/accounts', [AccountsController::class, 'index'])->name('accounts.index');
    Route::get('/accounts/create', [AccountsController::class, 'create'])->name('accounts.create');
    Route::post('/accounts', [AccountsController::class, 'store'])->name('accounts.store');
    Route::get('/accounts/{id}/edit', [AccountsController::class, 'edit'])->name('accounts.edit');
    Route::put('/accounts/{id}', [AccountsController::class, 'update'])->name('accounts.update');
    Route::delete('/accounts/{id}', [AccountsController::class, 'destroy'])->name('accounts.destroy');
});
