<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/students', [UserController::class, 'index']);
Route::get('/students/{id}', [UserController::class, 'show']);