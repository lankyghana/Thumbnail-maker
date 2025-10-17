<?php

namespace App\Services\AI;

use App\Services\AI\AIProviderInterface;
use App\Services\AI\Providers\OpenAIProvider;
use Illuminate\Support\Facades\Log;

class AIService
{
    private array $providers = [];
    private string $defaultProvider;

    public function __construct()
    {
        $this->registerProviders();
        $this->defaultProvider = 'openai';
    }

    /**
     * Register available AI providers.
     */
    private function registerProviders(): void
    {
        $this->providers['openai'] = new OpenAIProvider();
        
        // Add other providers as needed
        // $this->providers['stability'] = new StabilityAIProvider();
        // $this->providers['midjourney'] = new MidjourneyProvider();
    }

    /**
     * Get a specific AI provider.
     */
    public function getProvider(string $name = null): AIProviderInterface
    {
        $providerName = $name ?: $this->defaultProvider;
        
        if (!isset($this->providers[$providerName])) {
            throw new \Exception("AI provider '{$providerName}' not found");
        }

        $provider = $this->providers[$providerName];
        
        if (!$provider->isAvailable()) {
            throw new \Exception("AI provider '{$providerName}' is not available or configured");
        }

        return $provider;
    }

    /**
     * Get all available providers.
     */
    public function getAvailableProviders(): array
    {
        return array_filter($this->providers, function ($provider) {
            return $provider->isAvailable();
        });
    }

    /**
     * Generate thumbnail images using the best available provider.
     */
    public function generateThumbnail(string $prompt, array $options = []): array
    {
        $provider = $this->getProvider($options['provider'] ?? null);
        
        // Expand prompt if requested
        if ($options['expand_prompt'] ?? true) {
            $expandedPrompt = $provider->expandPrompt($prompt, $options['platform'] ?? 'generic');
            Log::info('Prompt expanded', [
                'original' => $prompt,
                'expanded' => $expandedPrompt,
            ]);
            $prompt = $expandedPrompt;
        }

        // Check content safety
        $safetyCheck = $provider->checkContentSafety($prompt);
        if (!$safetyCheck['safe']) {
            throw new \Exception('Content safety check failed: ' . implode(', ', $safetyCheck['violations']));
        }

        // Set platform-specific options
        $generationOptions = $this->getPlatformOptions($options['platform'] ?? 'generic');
        $generationOptions = array_merge($generationOptions, $options);

        // Generate images
        $images = $provider->generateImages($prompt, $generationOptions);

        Log::info('Images generated successfully', [
            'provider' => $provider->getName(),
            'prompt' => $prompt,
            'count' => count($images),
            'cost' => $provider->estimateCost($generationOptions),
        ]);

        return [
            'images' => $images,
            'provider' => $provider->getName(),
            'prompt_used' => $prompt,
            'estimated_cost' => $provider->estimateCost($generationOptions),
            'generation_options' => $generationOptions,
        ];
    }

    /**
     * Get platform-specific generation options.
     */
    private function getPlatformOptions(string $platform): array
    {
        $platformOptions = [
            'youtube' => [
                'size' => '1792x1024', // 16:9 landscape
                'style' => 'vivid',
                'quality' => 'hd',
            ],
            'instagram' => [
                'size' => '1024x1024', // Square
                'style' => 'natural',
                'quality' => 'standard',
            ],
            'fiverr' => [
                'size' => '1792x1024', // Landscape banner
                'style' => 'natural',
                'quality' => 'standard',
            ],
            'facebook' => [
                'size' => '1792x1024', // Facebook cover size approximation
                'style' => 'natural',
                'quality' => 'standard',
            ],
            'twitter' => [
                'size' => '1792x1024', // Twitter header approximation
                'style' => 'natural',
                'quality' => 'standard',
            ],
            'generic' => [
                'size' => '1024x1024',
                'style' => 'natural',
                'quality' => 'standard',
            ],
        ];

        return $platformOptions[$platform] ?? $platformOptions['generic'];
    }

    /**
     * Enhance an existing image.
     */
    public function enhanceImage(string $imagePath, array $options = []): string
    {
        $provider = $this->getProvider($options['provider'] ?? null);
        return $provider->enhanceImage($imagePath, $options);
    }

    /**
     * Get cost estimate for generation.
     */
    public function estimateGenerationCost(array $options = []): array
    {
        $estimates = [];
        
        foreach ($this->getAvailableProviders() as $name => $provider) {
            $platformOptions = $this->getPlatformOptions($options['platform'] ?? 'generic');
            $finalOptions = array_merge($platformOptions, $options);
            
            $estimates[$name] = [
                'cost' => $provider->estimateCost($finalOptions),
                'credits' => $this->convertCostToCredits($provider->estimateCost($finalOptions)),
            ];
        }
        
        return $estimates;
    }

    /**
     * Convert USD cost to credits.
     */
    private function convertCostToCredits(float $cost): int
    {
        // Assuming 1 credit = $0.05 USD
        return max(1, (int) ceil($cost / 0.05));
    }

    /**
     * Process prompt through content filters and enhancements.
     */
    public function processPrompt(string $prompt, array $options = []): array
    {
        $provider = $this->getProvider($options['provider'] ?? null);
        
        // Check content safety first
        $safetyCheck = $provider->checkContentSafety($prompt);
        
        if (!$safetyCheck['safe']) {
            return [
                'safe' => false,
                'violations' => $safetyCheck['violations'],
                'processed_prompt' => null,
            ];
        }

        // Expand prompt if needed
        $processedPrompt = $prompt;
        if ($options['expand_prompt'] ?? true) {
            $processedPrompt = $provider->expandPrompt($prompt, $options['platform'] ?? 'generic');
        }

        return [
            'safe' => true,
            'violations' => [],
            'processed_prompt' => $processedPrompt,
            'original_prompt' => $prompt,
        ];
    }
}