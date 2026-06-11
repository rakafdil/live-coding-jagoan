<?php

use App\Http\Controllers\Api\ExtensionController;
use Illuminate\Support\Facades\Route;


Route::prefix('v1')->group(function () {
    Route::get('/', function () {
        return response()->json(['message' => 'Welcome']);
    });
    Route::get('/domain/config', [ExtensionController::class, 'index']);
    Route::get('/domain/config/search', [ExtensionController::class, 'search']);

    Route::get('/domain/whois', [ExtensionController::class, 'whois']);
});