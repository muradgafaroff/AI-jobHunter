<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobHunterController;

Route::get('/', [JobHunterController::class, 'index']);
Route::post('/generate', [JobHunterController::class, 'generate']);
Route::post('/generate-pdf', [JobHunterController::class, 'generatePDF']);
