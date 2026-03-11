<?php

use App\Http\Controllers\ApiController;
use Illuminate\Support\Facades\Route;



Route::get('/status', [ApiController::class, 'apiStatus']);
Route::post('/numbers', [ApiController::class, 'numbers']);
Route::post('/numbers/pop', [ApiController::class, 'pop']);