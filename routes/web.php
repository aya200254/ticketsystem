<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

// صفحة عرض كل التذاكر
Route::get('/tickets', [TicketController::class, 'index']);

// باقي الـ CRUD للتذاكر (create, store, show, edit, update, destroy)
Route::resource('tickets', TicketController::class);

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
