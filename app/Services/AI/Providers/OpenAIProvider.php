<?php

namespace App\Services\AI\Providers;

use App\Services\AI\AIProviderInterface;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;

class OpenAIProvider implements AIProviderInterface
{
    private Client $client;
    private string $apiKey;
    private array $config;

    public function __construct()
    {
        $this->apiKey = config('services.openai.api_key');
    $this->config = config('thumbnail_maker.ai_providers.openai', []);
        
        $this->client = new Client([
            'base_uri' => 'https://api.openai.com/v1/',
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ],
            'timeout' => 60,
        ]);
    }

    public function generateImages(string $prompt, array $options = []): array
    {
        try {
            $size = $options['size'] ?? '1024x1024';
            $quality = $options['quality'] ?? 'standard';
            $style = $options['style'] ?? 'natural';

            $response = $this->client->post('images/generations', [
                'json' => [
                    'model' => $this->config['model'] ?? 'dall-e-3',
                    'prompt' => $this->enhancePromptForThumbnail($prompt, $options),
                    'n' => 1, // DALL-E 3 only supports n=1
                    'size' => $size,
                    'quality' => $quality,
                    'style' => $style,
                ],
            ]);

            $data = json_decode($response->getBody(), true);
            
            return array_map(function ($image) use ($size) {
                return [
                    'url' => $image['url'],
                    'size' => $size,
                    'revised_prompt' => $image['revised_prompt'] ?? null,
                ];
            }, $data['data']);

        } catch (RequestException $e) {
            Log::error('OpenAI API Error', [
                'error' => $e->getMessage(),
                'prompt' => $prompt,
                'options' => $options,
            ]);
            
            throw new \Exception('Failed to generate image: ' . $e->getMessage());
        }
    }

    public function enhanceImage(string $imagePath, array $options = []): string
    {
        // OpenAI doesn't have direct image enhancement, but we can use variations
        try {
            $response = $this->client->post('images/variations', [
                'multipart' => [
                    [
                        'name' => 'image',
                        'contents' => fopen($imagePath, 'r'),
                    ],
                    [
                        'name' => 'n',
                        'contents' => '1',
                    ],
                    [
                        'name' => 'size',
                        'contents' => $options['size'] ?? '1024x1024',
                    ],
                ],
            ]);

            $data = json_decode($response->getBody(), true);
            return $data['data'][0]['url'];

        } catch (RequestException $e) {
            Log::error('OpenAI Image Enhancement Error', [
                'error' => $e->getMessage(),
                'image_path' => $imagePath,
            ]);
            
            throw new \Exception('Failed to enhance image: ' . $e->getMessage());
        }
    }

    public function expandPrompt(string $simplePrompt, string $platform = 'generic'): string
    {
        try {
            $systemPrompt = $this->getSystemPromptForPlatform($platform);
            
            $response = $this->client->post('chat/completions', [
                'json' => [
                    'model' => 'gpt-4',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => $systemPrompt
                        ],
                        [
                            'role' => 'user',
                            'content' => "Expand this into a detailed image generation prompt: {$simplePrompt}"
                        ]
                    ],
                    'max_tokens' => 200,
                    'temperature' => 0.7,
                ],
            ]);

            $data = json_decode($response->getBody(), true);
            return trim($data['choices'][0]['message']['content']);

        } catch (RequestException $e) {
            Log::warning('Prompt expansion failed, using original', [
                'error' => $e->getMessage(),
                'prompt' => $simplePrompt,
            ]);
            
            // Fallback to original prompt
            return $simplePrompt;
        }
    }

    public function checkContentSafety(string $prompt): array
    {
        // Basic keyword filtering
    $blockedKeywords = config('thumbnail_maker.content_safety.blocked_keywords', []);
        $lowerPrompt = strtolower($prompt);
        
        $violations = [];
        foreach ($blockedKeywords as $keyword) {
            if (strpos($lowerPrompt, strtolower($keyword)) !== false) {
                $violations[] = $keyword;
            }
        }

        return [
            'safe' => empty($violations),
            'violations' => $violations,
            'confidence' => empty($violations) ? 1.0 : 0.0,
        ];
    }

    public function getName(): string
    {
        return 'openai';
    }

    public function isAvailable(): bool
    {
        return !empty($this->apiKey) && ($this->config['enabled'] ?? true);
    }

    public function estimateCost(array $options): float
    {
        // DALL-E 3 pricing (approximate)
        $size = $options['size'] ?? '1024x1024';
        $quality = $options['quality'] ?? 'standard';
        
        $baseCost = match($size) {
            '1024x1024' => $quality === 'hd' ? 0.08 : 0.04,
            '1024x1792', '1792x1024' => $quality === 'hd' ? 0.12 : 0.08,
            default => 0.04,
        };
        
        return $baseCost;
    }

    public function getSupportedSizes(): array
    {
        return [
            '1024x1024',
            '1024x1792', // Portrait
            '1792x1024', // Landscape
        ];
    }

    /**
     * Enhance a short prompt into a richer prompt tuned for thumbnail maker.
     * This adds platform-specific instructions so the AI knows how to compose
     * images that work well as thumbnails.
     */
    private function enhancePromptForThumbnail(string $prompt, array $options): string
    {
        $platform = $options['platform'] ?? 'generic';
        
        $enhancements = [
            'youtube' => 'high contrast, bold text overlay, eye-catching colors, click-worthy thumbnail style',
            'instagram' => 'aesthetic, clean design, social media optimized, trendy colors',
            'fiverr' => 'professional service banner, clean typography, business-focused',
            'generic' => 'professional thumbnail design, high quality, attention-grabbing',
        ];
        
        $enhancement = $enhancements[$platform] ?? $enhancements['generic'];
        
        return $prompt . ', ' . $enhancement . ', high quality, sharp details, professional design';
    }

    /**
     * Get system prompt based on platform.
     */
    private function getSystemPromptForPlatform(string $platform): string
    {
        $prompts = [
            'youtube' => 'You are an expert at creating YouTube thumbnail prompts. Focus on high contrast, bold elements, and click-worthy designs that perform well on YouTube.',
            'instagram' => 'You are an expert at creating Instagram post prompts. Focus on aesthetic appeal, trendy designs, and social media optimization.',
            'fiverr' => 'You are an expert at creating professional service banner prompts. Focus on clean, business-oriented designs that convey professionalism.',
            'generic' => 'You are an expert at creating thumbnail and banner prompts. Focus on professional, attention-grabbing designs.',
        ];

        return $prompts[$platform] ?? $prompts['generic'];
    }
}