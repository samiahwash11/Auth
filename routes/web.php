<?php

use Illuminate\Support\Facades\Route;


Route::get('/dashboard', function () {
    return 'Welcome ' . auth()->user()->name;
})->middleware('auth');

// routes/web.php

use App\Http\Controllers\AuthController;

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

