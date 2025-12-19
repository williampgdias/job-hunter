<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobApplicationController;

Route::get('/', [JobApplicationController::class, 'index']);
Route::post('/applications', [JobApplicationController::class, 'store']);
Route::post('/applications/{id}/generate', [JobApplicationController::class, 'generate']);