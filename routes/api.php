<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SiswaApiController;

Route::get('siswa/error-500', [SiswaApiController::class, 'simulateError']);
Route::apiResource('siswa', SiswaApiController::class);
