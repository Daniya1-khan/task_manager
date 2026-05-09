<?php

use App\Http\Controllers\ApiController;
use Illuminate\Support\Facades\Route;

Route::get('/tasks', [ApiController::class, 'tasks']);
Route::get('/tasks/{task}', [ApiController::class, 'task']);
Route::get('/projects', [ApiController::class, 'projects']);
Route::get('/projects/{project}', [ApiController::class, 'project']);
