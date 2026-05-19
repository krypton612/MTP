<?php

use App\Http\Controllers\AiGenerateController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->post('/ai/generate', [AiGenerateController::class, 'generate'])->name('ai.generate');
