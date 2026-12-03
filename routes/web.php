<?php

declare(strict_types=1);

use App\Http\Controllers\DocsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'name' => 'Products API (Laravel)',
        'docs' => url('/swagger/'),
        'openapi' => url('/openapi.json'),
    ]);
});

Route::get('/openapi.json', [DocsController::class, 'openapiJson']);
Route::get('/swagger', [DocsController::class, 'swaggerUi']);
Route::get('/swagger/', [DocsController::class, 'swaggerUi']);
