<?php

use Illuminate\Support\Facades\Route;

// Sanctum CSRF Cookie route (required for SPA authentication)
Route::get('/sanctum/csrf-cookie', function () {
    return response()->json(['message' => 'CSRF cookie set']);
});

// Include auth routes
require __DIR__.'/auth.php';

// SPA Routes - catch all routes and serve the Vue.js app
Route::get('/{any?}', function () {
    return view('app');
})->where('any', '.*');