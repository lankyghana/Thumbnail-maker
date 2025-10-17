<?php

namespace App\Services;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class ImageProcessor
{
    private ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    /**
     * Process a thumbnail image with platform-specific optimizations.
     */
    public function processThumbnail(string $imagePath, array $options = []): string
    {
        $platform = $options['platform'] ?? 'generic';
        $user = $options['user'] ?? null;
        $addWatermark = $options['add_watermark'] ?? false;

        // Load the image
        $image = $this->manager->read($imagePath);

        // Apply platform-specific processing
        $image = $this->applyPlatformOptimizations($image, $platform);

        // Add watermark if needed
        if ($addWatermark) {
            $image = $this->addWatermark($image, $user);
        }

        // Optimize for web
        $image = $this->optimizeForWeb($image);

        // Save processed image
        $processedPath = tempnam(sys_get_temp_dir(), 'processed_') . '.jpg';
        $image->toJpeg(85)->save($processedPath);

        return $processedPath;
    }

    /**
     * Create a thumbnail version of an image.
     */
    public function createThumbnail(string $imagePath, int $width = 400, int $height = 300): string
    {
        $image = $this->manager->read($imagePath);
        
        // Resize to thumbnail size while maintaining aspect ratio
        $image->resize($width, $height, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });

        // If image is smaller than target size, pad it
        if ($image->width() < $width || $image->height() < $height) {
            $image->resizeCanvas($width, $height, 'center', false, 'ffffff');
        }

        $thumbnailPath = tempnam(sys_get_temp_dir(), 'thumbnail_') . '.jpg';
        $image->toJpeg(80)->save($thumbnailPath);

        return $thumbnailPath;
    }

    /**
     * Apply platform-specific optimizations.
     */
    private function applyPlatformOptimizations($image, string $platform)
    {
    $targetSizes = config('thumbnail_maker.image_settings.thumbnail_sizes', []);
        
        if (isset($targetSizes[$platform])) {
            [$targetWidth, $targetHeight] = $targetSizes[$platform];
            
            // Resize to exact platform dimensions
            $image->resize($targetWidth, $targetHeight, function ($constraint) {
                $constraint->aspectRatio();
            });
            
            // If needed, crop to exact dimensions
            if ($image->width() !== $targetWidth || $image->height() !== $targetHeight) {
                $image->resizeCanvas($targetWidth, $targetHeight, 'center', false);
            }
        }

        // Apply platform-specific filters
        switch ($platform) {
            case 'youtube':
                // Enhance contrast and saturation for YouTube
                $image->contrast(10);
                $image->colorize(0, 0, 0); // Slight adjustments
                break;
                
            case 'instagram':
                // Softer look for Instagram
                $image->brightness(5);
                break;
                
            case 'fiverr':
                // Professional, clean look
                $image->sharpen(5);
                break;
        }

        return $image;
    }

    /**
     * Add a gentle watermark for free users to protect sample images.
     * We keep this subtle so it doesn't distract from the final design.
     */
    private function addWatermark($image, ?User $user)
    {
        try {
            // Create watermark text (friendly product name)
            $watermarkText = 'thumbnail maker';
            $fontSize = min($image->width(), $image->height()) * 0.03; // 3% of smallest dimension
            
            // Position watermark in bottom right
            $x = $image->width() - 150;
            $y = $image->height() - 30;
            
            // Add semi-transparent background for watermark
            $image->drawRectangle($x - 10, $y - 20, function ($draw) {
                $draw->size(140, 25);
                $draw->background('rgba(0, 0, 0, 0.5)');
            });
            
            // Add watermark text
            $image->text($watermarkText, $x, $y, function ($font) use ($fontSize) {
                $font->size($fontSize);
                $font->color('rgba(255, 255, 255, 0.8)');
                $font->align('left');
                $font->valign('bottom');
            });
            
        } catch (\Exception $e) {
            Log::warning('Failed to add watermark', [
                'error' => $e->getMessage(),
                'user_id' => $user?->id,
            ]);
        }

        return $image;
    }

    /**
     * Optimize image for web delivery.
     */
    private function optimizeForWeb($image)
    {
        // Ensure maximum dimension doesn't exceed 2048px
        $maxDimension = 2048;
        
        if ($image->width() > $maxDimension || $image->height() > $maxDimension) {
            $image->resize($maxDimension, $maxDimension, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });
        }

        // Apply slight sharpening
        $image->sharpen(2);

        return $image;
    }

    /**
     * Crop image to specific aspect ratio.
     */
    public function cropToAspectRatio(string $imagePath, float $ratio, int $maxWidth = null): string
    {
        $image = $this->manager->read($imagePath);
        
        $currentRatio = $image->width() / $image->height();
        
        if (abs($currentRatio - $ratio) > 0.01) { // If ratios are different
            if ($currentRatio > $ratio) {
                // Image is too wide, crop width
                $newWidth = (int) ($image->height() * $ratio);
                $image->crop($newWidth, $image->height(), ($image->width() - $newWidth) / 2, 0);
            } else {
                // Image is too tall, crop height
                $newHeight = (int) ($image->width() / $ratio);
                $image->crop($image->width(), $newHeight, 0, ($image->height() - $newHeight) / 2);
            }
        }
        
        // Resize if max width specified
        if ($maxWidth && $image->width() > $maxWidth) {
            $image->resize($maxWidth, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });
        }
        
        $croppedPath = tempnam(sys_get_temp_dir(), 'cropped_') . '.jpg';
        $image->toJpeg(85)->save($croppedPath);
        
        return $croppedPath;
    }

    /**
     * Add text overlay to image.
     */
    public function addTextOverlay(string $imagePath, string $text, array $options = []): string
    {
        $image = $this->manager->read($imagePath);
        
        $fontSize = $options['font_size'] ?? 48;
        $color = $options['color'] ?? 'white';
        $position = $options['position'] ?? 'center';
        $strokeColor = $options['stroke_color'] ?? 'black';
        $strokeWidth = $options['stroke_width'] ?? 2;
        
        // Calculate position
        [$x, $y] = $this->calculateTextPosition($image, $position);
        
        // Add stroke/outline for better readability
        if ($strokeWidth > 0) {
            for ($sx = -$strokeWidth; $sx <= $strokeWidth; $sx++) {
                for ($sy = -$strokeWidth; $sy <= $strokeWidth; $sy++) {
                    if ($sx !== 0 || $sy !== 0) {
                        $image->text($text, $x + $sx, $y + $sy, function ($font) use ($fontSize, $strokeColor) {
                            $font->size($fontSize);
                            $font->color($strokeColor);
                            $font->align('center');
                            $font->valign('middle');
                        });
                    }
                }
            }
        }
        
        // Add main text
        $image->text($text, $x, $y, function ($font) use ($fontSize, $color) {
            $font->size($fontSize);
            $font->color($color);
            $font->align('center');
            $font->valign('middle');
        });
        
        $overlayPath = tempnam(sys_get_temp_dir(), 'overlay_') . '.jpg';
        $image->toJpeg(85)->save($overlayPath);
        
        return $overlayPath;
    }

    /**
     * Calculate text position based on position string.
     */
    private function calculateTextPosition($image, string $position): array
    {
        $width = $image->width();
        $height = $image->height();
        
        return match($position) {
            'top-left' => [$width * 0.1, $height * 0.1],
            'top-center' => [$width * 0.5, $height * 0.1],
            'top-right' => [$width * 0.9, $height * 0.1],
            'middle-left' => [$width * 0.1, $height * 0.5],
            'center' => [$width * 0.5, $height * 0.5],
            'middle-right' => [$width * 0.9, $height * 0.5],
            'bottom-left' => [$width * 0.1, $height * 0.9],
            'bottom-center' => [$width * 0.5, $height * 0.9],
            'bottom-right' => [$width * 0.9, $height * 0.9],
            default => [$width * 0.5, $height * 0.5], // center
        };
    }
}