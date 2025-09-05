<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\TasksController as Tasks;

Route::get('/tasks', [Tasks::class, 'getAll']);
Route::get('/tasks/{id}', [Tasks::class, 'getById']);
Route::delete('/tasks/{id}', [Tasks::class, 'deleteById']);
Route::post('/tasks', [Tasks::class, 'store']);
Route::put('/tasks/{id}', [Tasks::class, 'update']);
