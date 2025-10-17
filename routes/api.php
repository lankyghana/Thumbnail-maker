
<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
// use App\Http\Controllers\Api\GenerationController;
// use App\Http\Controllers\Api\PromptController;
// use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PaystackController;
use App\Http\Controllers\Api\CaptchaController;
use App\Http\Controllers\Api\ImageGenerationController;
// use App\Http\Controllers\Api\UserController;
// use App\Http\Controllers\Api\FavoriteController;
// use App\Http\Controllers\Api\SupportTicketController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Authentication routes
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthenticatedSessionController::class, 'login']); // ->middleware('recaptcha') - temporarily removed
    Route::post('/register', [RegisteredUserController::class, 'store']); // ->middleware('recaptcha') - temporarily removed
    
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthenticatedSessionController::class, 'logout']);
        Route::get('/user', [AuthenticatedSessionController::class, 'user']);
    });
});

// CAPTCHA routes (public)
Route::prefix('captcha')->group(function () {
    Route::get('/config', [CaptchaController::class, 'getConfig']);
    Route::get('/script-url', [CaptchaController::class, 'getScriptUrl']);
    Route::post('/verify', [CaptchaController::class, 'verify']);
});

// Public routes
// Route::get('/prompts', [PromptController::class, 'index']);
// Route::get('/prompts/{prompt}', [PromptController::class, 'show']);

// Protected routes
Route::middleware(['auth:sanctum'])->group(function () {
    // Image generation (Hugging Face) - simple endpoint to call the service
    Route::post('/generate-image', [ImageGenerationController::class, 'generate']);

    // User routes
    // Route::get('/user/profile', [UserController::class, 'profile']);
    // Route::put('/user/profile', [UserController::class, 'updateProfile']);
    // Route::get('/user/credits', [UserController::class, 'credits']);
    
    // Generation routes
    // Route::post('/generate', [GenerationController::class, 'store']);
    // Route::get('/generations', [GenerationController::class, 'index']);
    // Route::get('/generations/{generation}', [GenerationController::class, 'show']);
    // Route::post('/generations/{generation}/regenerate', [GenerationController::class, 'regenerate']);
    // Route::delete('/generations/{generation}', [GenerationController::class, 'destroy']);
    
    // Favorites routes
    // Route::post('/favorites', [FavoriteController::class, 'store']);
    // Route::get('/favorites', [FavoriteController::class, 'index']);
    // Route::delete('/favorites/{favorite}', [FavoriteController::class, 'destroy']);
    
    // Payment routes
    // Route::get('/payments', [PaymentController::class, 'index']);
    // Route::post('/subscription/checkout', [PaymentController::class, 'createSubscription']);
    // Route::post('/credits/purchase', [PaymentController::class, 'purchaseCredits']);
    // Route::post('/subscription/cancel', [PaymentController::class, 'cancelSubscription']);
    
    // Paystack payment routes
    Route::prefix('paystack')->group(function () {
        Route::post('/initialize', [PaystackController::class, 'initializePayment']);
        Route::get('/callback', [PaystackController::class, 'handleCallback']);
        Route::get('/status/{reference}', [PaystackController::class, 'getPaymentStatus']);
    });
    
    // Support routes
    // Route::post('/support/tickets', [SupportTicketController::class, 'store'])->middleware('recaptcha');
    // Route::get('/support/tickets', [SupportTicketController::class, 'index']);
    // Route::get('/support/tickets/{ticket}', [SupportTicketController::class, 'show']);
    // Route::post('/support/tickets/{ticket}/messages', [SupportTicketController::class, 'addMessage']);
});

// Admin routes (commented out until controllers are created)
// Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
//     // User management
//     Route::get('/users', [Admin\UserController::class, 'index']);
//     Route::get('/users/{user}', [Admin\UserController::class, 'show']);
//     Route::put('/users/{user}', [Admin\UserController::class, 'update']);
//     Route::post('/users/{user}/credits', [Admin\UserController::class, 'adjustCredits']);
    
//     // Prompt management
//     Route::apiResource('prompts', Admin\PromptController::class);
    
//     // Payment management
//     Route::get('/payments', [Admin\PaymentController::class, 'index']);
//     Route::post('/payments/{payment}/refund', [Admin\PaymentController::class, 'refund']);
    
//     // Support ticket management
//     Route::get('/tickets', [Admin\SupportTicketController::class, 'index']);
//     Route::put('/tickets/{ticket}/assign', [Admin\SupportTicketController::class, 'assign']);
//     Route::put('/tickets/{ticket}/status', [Admin\SupportTicketController::class, 'updateStatus']);
    
//     // Analytics
//     Route::get('/analytics/dashboard', [Admin\AnalyticsController::class, 'dashboard']);
//     Route::get('/analytics/usage', [Admin\AnalyticsController::class, 'usage']);
//     Route::get('/analytics/revenue', [Admin\AnalyticsController::class, 'revenue']);
// });

// Webhooks (no authentication required)
Route::prefix('webhooks')->group(function () {
    // Route::post('/stripe', [PaymentController::class, 'stripeWebhook']);
    // Route::post('/paypal', [PaymentController::class, 'paypalWebhook']);
    Route::post('/paystack', [PaystackController::class, 'handleWebhook']);
});