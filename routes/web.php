<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/taches', [TaskController::class, 'index'])->name('tasks.index');
Route::post('/taches', [TaskController::class, 'store'])->name('tasks.store');
