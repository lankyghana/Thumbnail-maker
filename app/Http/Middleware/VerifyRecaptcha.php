<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class VerifyRecaptcha
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip CAPTCHA in testing environment
        if (app()->environment('testing')) {
            return $next($request);
        }

        // Skip if CAPTCHA is not configured
        if (!config('captcha.secret') || !config('captcha.sitekey')) {
            Log::warning('reCAPTCHA not configured properly');
            return $next($request);
        }

        $recaptchaResponse = $request->input('g-recaptcha-response');
        
        if (!$recaptchaResponse) {
            return response()->json([
                'success' => false,
                'message' => 'Please complete the CAPTCHA verification.',
                'errors' => ['captcha' => ['CAPTCHA verification is required.']]
            ], 422);
        }

        $isValid = $this->verifyRecaptcha($recaptchaResponse, $request->ip());
        
        if (!$isValid) {
            return response()->json([
                'success' => false,
                'message' => 'CAPTCHA verification failed.',
                'errors' => ['captcha' => ['CAPTCHA verification failed. Please try again.']]
            ], 422);
        }

        return $next($request);
    }

    /**
     * Verify the reCAPTCHA response with Google's API.
     */
    private function verifyRecaptcha(string $response, string $clientIp): bool
    {
        try {
            $googleResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('captcha.secret'),
                'response' => $response,
                'remoteip' => $clientIp,
            ]);

            $result = $googleResponse->json();
            
            if (!$result) {
                Log::error('Failed to get reCAPTCHA response from Google API');
                return false;
            }

            // Log any error codes for debugging
            if (isset($result['error-codes']) && !empty($result['error-codes'])) {
                Log::warning('reCAPTCHA error codes: ' . implode(', ', $result['error-codes']));
            }

            // Check if the verification was successful
            $success = $result['success'] ?? false;
            
            // For reCAPTCHA v3, also check the score if available
            if ($success && isset($result['score'])) {
                $minimumScore = config('services.recaptcha.minimum_score', 0.5);
                return $result['score'] >= $minimumScore;
            }
            
            return $success;
            
        } catch (\Exception $e) {
            Log::error('reCAPTCHA verification exception: ' . $e->getMessage());
            return false;
        }
    }
}
