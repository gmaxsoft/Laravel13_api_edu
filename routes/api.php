<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\ProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
    Route::post('/products', [ProductController::class, 'store'])->middleware('api.key');
    Route::put('/products/{product}', [ProductController::class, 'update'])->middleware('api.key');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->middleware('api.key');
});
