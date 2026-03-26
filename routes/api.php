<?php

use App\Http\Controllers\Api\DealerApiController;
use Illuminate\Support\Facades\Route;

// Public API Routes
Route::get('/dealers', [DealerApiController::class, 'index']);
Route::get('/dealers/nearby', [DealerApiController::class, 'nearby']);
Route::get('/dealers/{dealer}', [DealerApiController::class, 'show']);
