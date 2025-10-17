<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class CaptchaService
{
    protected string $secretKey;
    protected string $siteKey;
    protected array $config;

    public function __construct()
    {
        $this->secretKey = config('captcha.secret') ?? '';
        $this->siteKey = config('captcha.sitekey') ?? '';
        $this->config = config('services.recaptcha', []);
    }

    /**
     * Verify reCAPTCHA response with Google API.
     */
    public function verify(string $response, ?string $clientIp = null): array
    {
        if (!$this->isConfigured()) {
            return [
                'success' => false,
                'error' => 'reCAPTCHA not configured properly',
            ];
        }

        // Check if response was already verified recently (prevent replay attacks)
        $cacheKey = "recaptcha_response:" . hash('sha256', $response);
        if (Cache::has($cacheKey)) {
            return [
                'success' => false,
                'error' => 'reCAPTCHA response already used',
            ];
        }

        try {
            $googleResponse = Http::timeout(10)->asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $this->secretKey,
                'response' => $response,
                'remoteip' => $clientIp,
            ]);

            if (!$googleResponse->successful()) {
                Log::error('reCAPTCHA API request failed', [
                    'status' => $googleResponse->status(),
                    'body' => $googleResponse->body(),
                ]);
                
                return [
                    'success' => false,
                    'error' => 'Failed to verify reCAPTCHA with Google API',
                ];
            }

            $result = $googleResponse->json();
            
            if (!$result) {
                Log::error('Invalid JSON response from reCAPTCHA API');
                return [
                    'success' => false,
                    'error' => 'Invalid response from reCAPTCHA API',
                ];
            }

            // Cache the response to prevent replay attacks
            if ($result['success'] ?? false) {
                Cache::put($cacheKey, true, 300); // Cache for 5 minutes
            }

            return $this->processVerificationResult($result);
            
        } catch (\Exception $e) {
            Log::error('reCAPTCHA verification exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return [
                'success' => false,
                'error' => 'reCAPTCHA verification failed due to system error',
            ];
        }
    }

    /**
     * Process the verification result from Google.
     */
    protected function processVerificationResult(array $result): array
    {
        $success = $result['success'] ?? false;
        $score = $result['score'] ?? null;
        $action = $result['action'] ?? null;
        $errorCodes = $result['error-codes'] ?? [];

        if (!$success) {
            Log::warning('reCAPTCHA verification failed', [
                'error_codes' => $errorCodes,
            ]);
            
            return [
                'success' => false,
                'error' => 'reCAPTCHA verification failed',
                'error_codes' => $errorCodes,
            ];
        }

        // For reCAPTCHA v3, check the score
        if ($score !== null) {
            $minimumScore = $this->config['minimum_score'] ?? 0.5;
            $scoreThreshold = $this->config['score_threshold'] ?? $minimumScore;
            
            if ($score < $scoreThreshold) {
                Log::warning('reCAPTCHA score too low', [
                    'score' => $score,
                    'minimum' => $scoreThreshold,
                    'action' => $action,
                ]);
                
                return [
                    'success' => false,
                    'error' => 'reCAPTCHA verification failed - suspicious activity detected',
                    'score' => $score,
                ];
            }
        }

        return [
            'success' => true,
            'score' => $score,
            'action' => $action,
        ];
    }

    /**
     * Check if reCAPTCHA is properly configured.
     */
    public function isConfigured(): bool
    {
        return !empty($this->secretKey) && !empty($this->siteKey);
    }

    /**
     * Get the site key for frontend use.
     */
    public function getSiteKey(): string
    {
        return $this->siteKey;
    }

    /**
     * Get reCAPTCHA configuration for frontend.
     */
    public function getFrontendConfig(): array
    {
        return [
            'site_key' => $this->getSiteKey(),
            'version' => $this->config['version'] ?? 'v2',
            'size' => $this->config['size'] ?? 'normal',
            'theme' => $this->config['theme'] ?? 'light',
            'badge' => $this->config['badge'] ?? 'bottomright', // For invisible reCAPTCHA
            'callback' => $this->config['callback'] ?? null,
            'expired_callback' => $this->config['expired_callback'] ?? null,
            'error_callback' => $this->config['error_callback'] ?? null,
        ];
    }

    /**
     * Generate reCAPTCHA HTML for forms.
     */
    public function renderHtml(array $options = []): string
    {
        if (!$this->isConfigured()) {
            return '<!-- reCAPTCHA not configured -->';
        }

        $config = array_merge($this->getFrontendConfig(), $options);
        $version = $config['version'];

        if ($version === 'v3') {
            return $this->renderV3Html($config);
        } elseif ($version === 'invisible') {
            return $this->renderInvisibleHtml($config);
        } else {
            return $this->renderV2Html($config);
        }
    }

    /**
     * Render reCAPTCHA v2 HTML.
     */
    protected function renderV2Html(array $config): string
    {
        $attributes = [
            'data-sitekey' => $config['site_key'],
            'data-theme' => $config['theme'],
            'data-size' => $config['size'],
        ];

        if (!empty($config['callback'])) {
            $attributes['data-callback'] = $config['callback'];
        }

        if (!empty($config['expired_callback'])) {
            $attributes['data-expired-callback'] = $config['expired_callback'];
        }

        if (!empty($config['error_callback'])) {
            $attributes['data-error-callback'] = $config['error_callback'];
        }

        $attributeString = implode(' ', array_map(
            fn($key, $value) => sprintf('%s="%s"', $key, htmlspecialchars($value)),
            array_keys($attributes),
            $attributes
        ));

        return sprintf('<div class="g-recaptcha" %s></div>', $attributeString);
    }

    /**
     * Render invisible reCAPTCHA HTML.
     */
    protected function renderInvisibleHtml(array $config): string
    {
        $attributes = [
            'data-sitekey' => $config['site_key'],
            'data-size' => 'invisible',
            'data-badge' => $config['badge'] ?? 'bottomright',
        ];

        if (!empty($config['callback'])) {
            $attributes['data-callback'] = $config['callback'];
        }

        $attributeString = implode(' ', array_map(
            fn($key, $value) => sprintf('%s="%s"', $key, htmlspecialchars($value)),
            array_keys($attributes),
            $attributes
        ));

        return sprintf('<div class="g-recaptcha" %s></div>', $attributeString);
    }

    /**
     * Render reCAPTCHA v3 HTML (script only).
     */
    protected function renderV3Html(array $config): string
    {
        return sprintf(
            '<input type="hidden" id="recaptcha-token" name="g-recaptcha-response" />
            <script>
                function loadRecaptchaV3() {
                    grecaptcha.ready(function() {
                        grecaptcha.execute("%s", {action: "%s"}).then(function(token) {
                            document.getElementById("recaptcha-token").value = token;
                        });
                    });
                }
                if (typeof grecaptcha !== "undefined") {
                    loadRecaptchaV3();
                }
            </script>',
            $config['site_key'],
            $config['action'] ?? 'submit'
        );
    }

    /**
     * Get the reCAPTCHA script URL.
     */
    public function getScriptUrl(): string
    {
        $version = $this->config['version'] ?? 'v2';
        $language = $this->config['language'] ?? 'en';
        
        if ($version === 'v3') {
            return sprintf(
                'https://www.google.com/recaptcha/api.js?render=%s&hl=%s',
                $this->siteKey,
                $language
            );
        }
        
        return sprintf(
            'https://www.google.com/recaptcha/api.js?hl=%s',
            $language
        );
    }
}