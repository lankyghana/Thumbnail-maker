<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CaptchaService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CaptchaController extends Controller
{
    protected CaptchaService $captchaService;

    public function __construct(CaptchaService $captchaService)
    {
        $this->captchaService = $captchaService;
    }

    /**
     * Get reCAPTCHA configuration for frontend.
     */
    public function getConfig(): JsonResponse
    {
        if (!$this->captchaService->isConfigured()) {
            return response()->json([
                'success' => false,
                'message' => 'reCAPTCHA not configured',
            ], 503);
        }

        return response()->json([
            'success' => true,
            'data' => $this->captchaService->getFrontendConfig(),
        ]);
    }

    /**
     * Verify reCAPTCHA response.
     */
    public function verify(Request $request): JsonResponse
    {
        $request->validate([
            'g-recaptcha-response' => 'required|string',
        ]);

        $response = $request->input('g-recaptcha-response');
        $clientIp = $request->ip();
        
        $result = $this->captchaService->verify($response, $clientIp);

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['error'] ?? 'CAPTCHA verification failed',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'CAPTCHA verified successfully',
            'data' => [
                'score' => $result['score'] ?? null,
                'action' => $result['action'] ?? null,
            ],
        ]);
    }

    /**
     * Get reCAPTCHA script URL.
     */
    public function getScriptUrl(): JsonResponse
    {
        if (!$this->captchaService->isConfigured()) {
            return response()->json([
                'success' => false,
                'message' => 'reCAPTCHA not configured',
            ], 503);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'script_url' => $this->captchaService->getScriptUrl(),
                'site_key' => $this->captchaService->getSiteKey(),
            ],
        ]);
    }
}