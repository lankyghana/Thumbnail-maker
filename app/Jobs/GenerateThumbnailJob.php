<?php

namespace App\Jobs;

use App\Models\Generation;
use App\Models\User;
use App\Models\CreditsWallet;
use App\Services\AI\AIService;
use App\Services\ImageProcessor;
use App\Services\StorageService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Exception;

class GenerateThumbnailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 300; // 5 minutes
    public int $tries = 3;
    public int $backoff = 30; // 30 seconds between retries

    public function __construct(
        public int $generationId
    ) {
    // Put generation jobs on the configured generation queue
    $this->onQueue(config('thumbnail_maker.queue_settings.generation_queue', 'generations'));
    }

    /**
     * Execute the job.
     */
    public function handle(AIService $aiService, ImageProcessor $imageProcessor, StorageService $storageService): void
    {
        $generation = Generation::find($this->generationId);
        
        if (!$generation) {
            Log::error('Generation not found', ['generation_id' => $this->generationId]);
            return;
        }

        try {
            // Update status to processing
            $generation->update([
                'status' => 'processing',
                'started_at' => now(),
            ]);

            Log::info('Starting thumbnail generation', [
                'generation_id' => $generation->id,
                'user_id' => $generation->user_id,
                'prompt' => $generation->custom_prompt,
            ]);

            // Get the prompt to use
            $prompt = $this->getGenerationPrompt($generation);
            
            // Prepare generation options
            $options = array_merge([
                'platform' => $generation->platform,
                'expand_prompt' => true,
            ], $generation->generation_params ?? []);

            // Generate images using AI service
            $result = $aiService->generateThumbnail($prompt, $options);

            // Process and store images
            $processedImages = $this->processAndStoreImages(
                $result['images'], 
                $generation, 
                $imageProcessor, 
                $storageService
            );

            // Calculate actual cost in credits
            $creditsCost = $this->calculateCreditsCost($result, $generation);

            // Deduct credits from user's wallet
            $this->deductCredits($generation->user, $creditsCost);

            // Update generation record with results
            $generation->update([
                'status' => 'completed',
                'images' => $processedImages,
                'cost_credits' => $creditsCost,
                'completed_at' => now(),
                'generation_params' => array_merge($generation->generation_params ?? [], [
                    'ai_provider' => $result['provider'],
                    'prompt_used' => $result['prompt_used'],
                    'estimated_cost' => $result['estimated_cost'],
                ]),
            ]);

            // Send completion notification
            $this->sendCompletionNotification($generation);

            Log::info('Thumbnail generation completed successfully', [
                'generation_id' => $generation->id,
                'images_count' => count($processedImages),
                'credits_cost' => $creditsCost,
            ]);

        } catch (Exception $e) {
            $this->handleJobFailure($generation, $e);
        }
    }

    /**
     * Handle job failure.
     */
    public function failed(Exception $exception): void
    {
        $generation = Generation::find($this->generationId);
        
        if ($generation) {
            $this->handleJobFailure($generation, $exception);
        }
    }

    /**
     * Get the prompt to use for generation.
     */
    private function getGenerationPrompt(Generation $generation): string
    {
        if ($generation->custom_prompt) {
            return $generation->custom_prompt;
        }

        if ($generation->prompt) {
            return $generation->prompt->template_text;
        }

        throw new Exception('No prompt available for generation');
    }

    /**
     * Process and store generated images.
     */
    private function processAndStoreImages(
        array $rawImages, 
        Generation $generation, 
        ImageProcessor $imageProcessor, 
        StorageService $storageService
    ): array {
        $processedImages = [];

        foreach ($rawImages as $index => $rawImage) {
            // Download the image from AI provider
            $tempImagePath = $this->downloadImage($rawImage['url']);

            try {
                // Process the image (resize, optimize, add watermark if needed)
                $processedImagePath = $imageProcessor->processThumbnail($tempImagePath, [
                    'platform' => $generation->platform,
                    'user' => $generation->user,
                    'add_watermark' => $this->shouldAddWatermark($generation->user),
                ]);

                // Upload to storage
                $storagePath = "generations/{$generation->user_id}/{$generation->id}/image_{$index}.jpg";
                $imageUrl = $storageService->uploadFile($processedImagePath, $storagePath);

                // Generate thumbnail version
                $thumbnailPath = $imageProcessor->createThumbnail($processedImagePath, 400, 300);
                $thumbnailStoragePath = "generations/{$generation->user_id}/{$generation->id}/thumb_{$index}.jpg";
                $thumbnailUrl = $storageService->uploadFile($thumbnailPath, $thumbnailStoragePath);

                $processedImages[] = [
                    'size' => 'main',
                    'url' => $imageUrl,
                    'width' => $rawImage['size'] === '1792x1024' ? 1792 : 1024,
                    'height' => $rawImage['size'] === '1792x1024' ? 1024 : 1024,
                    'type' => 'jpg',
                    'thumbnail_url' => $thumbnailUrl,
                    'revised_prompt' => $rawImage['revised_prompt'] ?? null,
                ];

                // Clean up temporary files
                @unlink($tempImagePath);
                @unlink($processedImagePath);
                @unlink($thumbnailPath);

            } catch (Exception $e) {
                Log::error('Failed to process image', [
                    'generation_id' => $generation->id,
                    'image_index' => $index,
                    'error' => $e->getMessage(),
                ]);
                
                // Clean up temp file
                @unlink($tempImagePath);
                
                throw $e;
            }
        }

        return $processedImages;
    }

    /**
     * Download image from URL to temporary location.
     */
    private function downloadImage(string $url): string
    {
    // Temporary file for downloaded image - include project prefix
    $tempPath = tempnam(sys_get_temp_dir(), 'thumbnail_maker_');
        $content = file_get_contents($url);
        
        if ($content === false) {
            throw new Exception('Failed to download image from AI provider');
        }
        
        file_put_contents($tempPath, $content);
        return $tempPath;
    }

    /**
     * Calculate credits cost based on generation result.
     */
    private function calculateCreditsCost(array $result, Generation $generation): int
    {
    $baseCost = config('thumbnail_maker.credit_costs.basic_generation', 1);
        
        // Adjust cost based on platform and options
        $multiplier = match($generation->platform) {
            'youtube' => 2, // Higher cost for YouTube thumbnails
            'instagram' => 1,
            'fiverr' => 1.5,
            default => 1,
        };

        // Adjust for quality
        $qualityMultiplier = 1;
        if (isset($generation->generation_params['quality']) && $generation->generation_params['quality'] === 'hd') {
            $qualityMultiplier = 1.5;
        }

        return (int) ceil($baseCost * $multiplier * $qualityMultiplier);
    }

    /**
     * Deduct credits from user's wallet.
     */
    private function deductCredits(User $user, int $amount): void
    {
        DB::transaction(function () use ($user, $amount) {
            $wallet = $user->creditWallet;
            
            if (!$wallet || !$wallet->hasCredits($amount)) {
                throw new Exception('Insufficient credits');
            }
            
            $wallet->deductCredits($amount);
        });
    }

    /**
     * Check if watermark should be added based on user's subscription.
     */
    private function shouldAddWatermark(User $user): bool
    {
        $subscription = $user->activeSubscription;
        
        if (!$subscription) {
            return true; // Free users get watermark
        }
        
        return $subscription->plan->has_watermark ?? true;
    }

    /**
     * Send completion notification to user.
     */
    private function sendCompletionNotification(Generation $generation): void
    {
        // Dispatch notification job
        dispatch(new SendGenerationCompleteNotification($generation->id));
    }

    /**
     * Handle job failure and update generation status.
     */
    private function handleJobFailure(Generation $generation, Exception $exception): void
    {
        Log::error('Thumbnail generation failed', [
            'generation_id' => $generation->id,
            'user_id' => $generation->user_id,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);

        $generation->update([
            'status' => 'failed',
            'error_details' => [
                'message' => $exception->getMessage(),
                'code' => $exception->getCode(),
                'failed_at' => now()->toISOString(),
                'attempt' => $this->attempts(),
            ],
            'completed_at' => now(),
        ]);

        // If this was the final attempt, refund credits if they were deducted
        if ($this->attempts() >= $this->tries) {
            $this->refundCreditsOnFailure($generation);
        }

        // Send failure notification
        dispatch(new SendGenerationFailedNotification($generation->id));
    }

    /**
     * Refund credits if generation failed after all retries.
     */
    private function refundCreditsOnFailure(Generation $generation): void
    {
        if ($generation->cost_credits > 0) {
            $wallet = $generation->user->creditWallet;
            if ($wallet) {
                $wallet->addCredits($generation->cost_credits);
                
                Log::info('Refunded credits due to generation failure', [
                    'generation_id' => $generation->id,
                    'user_id' => $generation->user_id,
                    'refunded_credits' => $generation->cost_credits,
                ]);
            }
        }
    }
}