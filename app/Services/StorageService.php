<?php

namespace App\Services;

use Aws\S3\S3Client;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\UploadedFile;

class StorageService
{
    private S3Client $s3Client;
    private string $bucket;
    private string $region;

    public function __construct()
    {
        $this->bucket = config('services.aws.bucket');
        $this->region = config('services.aws.region');
        
        $this->s3Client = new S3Client([
            'version' => 'latest',
            'region' => $this->region,
            'credentials' => [
                'key' => config('services.aws.key'),
                'secret' => config('services.aws.secret'),
            ],
        ]);
    }

    /**
     * Upload a file to S3 storage.
     */
    public function uploadFile(string $localPath, string $storagePath, array $options = []): string
    {
        try {
            $contentType = $this->getContentType($localPath);
            $visibility = $options['visibility'] ?? 'public';
            
            $result = $this->s3Client->putObject([
                'Bucket' => $this->bucket,
                'Key' => $storagePath,
                'SourceFile' => $localPath,
                'ContentType' => $contentType,
                'ACL' => $visibility === 'public' ? 'public-read' : 'private',
                'Metadata' => $options['metadata'] ?? [],
            ]);

            $url = $this->s3Client->getObjectUrl($this->bucket, $storagePath);
            
            Log::info('File uploaded to S3', [
                'local_path' => $localPath,
                'storage_path' => $storagePath,
                'url' => $url,
            ]);

            return $url;

        } catch (\Exception $e) {
            Log::error('S3 upload failed', [
                'local_path' => $localPath,
                'storage_path' => $storagePath,
                'error' => $e->getMessage(),
            ]);
            
            throw new \Exception('Failed to upload file to storage: ' . $e->getMessage());
        }
    }

    /**
     * Upload an uploaded file (from form).
     */
    public function uploadUploadedFile(UploadedFile $file, string $storagePath, array $options = []): string
    {
        return $this->uploadFile($file->getPathname(), $storagePath, array_merge($options, [
            'metadata' => [
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
            ],
        ]));
    }

    /**
     * Delete a file from S3 storage.
     */
    public function deleteFile(string $storagePath): bool
    {
        try {
            $this->s3Client->deleteObject([
                'Bucket' => $this->bucket,
                'Key' => $storagePath,
            ]);

            Log::info('File deleted from S3', ['storage_path' => $storagePath]);
            return true;

        } catch (\Exception $e) {
            Log::error('S3 delete failed', [
                'storage_path' => $storagePath,
                'error' => $e->getMessage(),
            ]);
            
            return false;
        }
    }

    /**
     * Get a pre-signed URL for private files.
     */
    public function getPresignedUrl(string $storagePath, int $expirationMinutes = 60): string
    {
        $cmd = $this->s3Client->getCommand('GetObject', [
            'Bucket' => $this->bucket,
            'Key' => $storagePath,
        ]);

        $request = $this->s3Client->createPresignedRequest(
            $cmd, 
            '+' . $expirationMinutes . ' minutes'
        );

        return (string) $request->getUri();
    }

    /**
     * Check if file exists in storage.
     */
    public function fileExists(string $storagePath): bool
    {
        try {
            $this->s3Client->headObject([
                'Bucket' => $this->bucket,
                'Key' => $storagePath,
            ]);
            
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get file info from storage.
     */
    public function getFileInfo(string $storagePath): array
    {
        try {
            $result = $this->s3Client->headObject([
                'Bucket' => $this->bucket,
                'Key' => $storagePath,
            ]);

            return [
                'size' => $result['ContentLength'],
                'last_modified' => $result['LastModified'],
                'content_type' => $result['ContentType'],
                'metadata' => $result['Metadata'] ?? [],
            ];

        } catch (\Exception $e) {
            throw new \Exception('Failed to get file info: ' . $e->getMessage());
        }
    }

    /**
     * Generate a unique storage path for user files.
     */
    public function generateUserFilePath(int $userId, string $type, string $filename = null): string
    {
        $filename = $filename ?: uniqid() . '.jpg';
        $datePath = date('Y/m/d');
        
        return "users/{$userId}/{$type}/{$datePath}/{$filename}";
    }

    /**
     * Generate a storage path for generation files.
     */
    public function generateGenerationPath(int $userId, int $generationId, string $filename): string
    {
        return "generations/{$userId}/{$generationId}/{$filename}";
    }

    /**
     * Copy file from one location to another in S3.
     */
    public function copyFile(string $sourcePath, string $destinationPath): string
    {
        try {
            $this->s3Client->copyObject([
                'Bucket' => $this->bucket,
                'CopySource' => $this->bucket . '/' . $sourcePath,
                'Key' => $destinationPath,
            ]);

            return $this->s3Client->getObjectUrl($this->bucket, $destinationPath);

        } catch (\Exception $e) {
            throw new \Exception('Failed to copy file: ' . $e->getMessage());
        }
    }

    /**
     * Get content type based on file extension.
     */
    private function getContentType(string $filePath): string
    {
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        
        return match($extension) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'pdf' => 'application/pdf',
            'txt' => 'text/plain',
            'json' => 'application/json',
            default => 'application/octet-stream',
        };
    }

    /**
     * Batch delete multiple files.
     */
    public function deleteMultipleFiles(array $storagePaths): array
    {
        $deleted = [];
        $failed = [];

        foreach ($storagePaths as $path) {
            if ($this->deleteFile($path)) {
                $deleted[] = $path;
            } else {
                $failed[] = $path;
            }
        }

        return [
            'deleted' => $deleted,
            'failed' => $failed,
        ];
    }

    /**
     * Clean up old generation files (for scheduled cleanup job).
     */
    public function cleanupOldGenerations(int $daysOld = 30): int
    {
        $cleaned = 0;
        
        try {
            $objects = $this->s3Client->listObjects([
                'Bucket' => $this->bucket,
                'Prefix' => 'generations/',
            ]);

            $cutoffDate = now()->subDays($daysOld);

            foreach ($objects['Contents'] ?? [] as $object) {
                $lastModified = \Carbon\Carbon::parse($object['LastModified']);
                
                if ($lastModified->lt($cutoffDate)) {
                    if ($this->deleteFile($object['Key'])) {
                        $cleaned++;
                    }
                }
            }

        } catch (\Exception $e) {
            Log::error('Failed to cleanup old generations', [
                'error' => $e->getMessage(),
            ]);
        }

        return $cleaned;
    }

    /**
     * Get storage usage statistics for a user.
     */
    public function getUserStorageUsage(int $userId): array
    {
        try {
            $objects = $this->s3Client->listObjects([
                'Bucket' => $this->bucket,
                'Prefix' => "users/{$userId}/",
            ]);

            $totalSize = 0;
            $fileCount = 0;

            foreach ($objects['Contents'] ?? [] as $object) {
                $totalSize += $object['Size'];
                $fileCount++;
            }

            return [
                'total_size_bytes' => $totalSize,
                'total_size_mb' => round($totalSize / 1024 / 1024, 2),
                'file_count' => $fileCount,
            ];

        } catch (\Exception $e) {
            Log::error('Failed to get user storage usage', [
                'user_id' => $userId,
                'error' => $e->getMessage(),
            ]);
            
            return [
                'total_size_bytes' => 0,
                'total_size_mb' => 0,
                'file_count' => 0,
            ];
        }
    }
}