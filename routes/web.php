<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BossController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'welcome';
});

Route::get('/bosses', [BossController::class, 'index']);
Route::get('/bosses/create', [BossController::class, 'create'])->middleware(['auth', 'can:edit']);

Route::post('/bosses', [BossController::class, 'store'])->middleware(['auth', 'can:edit']);
Route::get('/bosses/{id}', [BossController::class, 'show'])->middleware(['auth', 'can:edit']);

Route::get('/bosses/{id}/edit', [BossController::class, 'edit'])->middleware(['auth', 'can:edit']);
Route::patch('/bosses/{id}', [BossController::class, 'update'])->middleware(['auth', 'can:edit']);

Route::delete('/bosses/{id}', [BossController::class, 'destroy'])->middleware(['auth', 'can:edit']);

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/about', function () {
    return 'About the amazing film app';

});
