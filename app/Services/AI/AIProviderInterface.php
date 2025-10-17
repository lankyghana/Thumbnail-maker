<?php

namespace App\Services\AI;

interface AIProviderInterface
{
    /**
     * Generate images from text prompt.
     */
    public function generateImages(string $prompt, array $options = []): array;
    
    /**
     * Enhance/upscale an existing image.
     */
    public function enhanceImage(string $imagePath, array $options = []): string;
    
    /**
     * Expand a simple prompt into a detailed, AI-ready prompt.
     */
    public function expandPrompt(string $simplePrompt, string $platform = 'generic'): string;
    
    /**
     * Check if content is safe/appropriate.
     */
    public function checkContentSafety(string $prompt): array;
    
    /**
     * Get provider name.
     */
    public function getName(): string;
    
    /**
     * Check if provider is available/configured.
     */
    public function isAvailable(): bool;
    
    /**
     * Get estimated cost for generation.
     */
    public function estimateCost(array $options): float;
    
    /**
     * Get supported image sizes.
     */
    public function getSupportedSizes(): array;
}