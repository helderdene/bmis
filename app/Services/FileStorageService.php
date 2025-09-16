<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Exception;

class FileStorageService
{
    /**
     * Photo storage configuration
     */
    const PHOTO_DISK = 'photos';
    const PHOTO_MAX_SIZE = 5 * 1024 * 1024; // 5MB
    const PHOTO_ALLOWED_TYPES = ['jpeg', 'jpg', 'png', 'webp'];
    const PHOTO_SIZES = [
        'thumbnail' => [150, 150],
        'medium' => [400, 400],
        'large' => [800, 800],
    ];

    /**
     * Document storage configuration
     */
    const DOCUMENT_DISK = 'documents';
    const PRIVATE_DOCUMENT_DISK = 'private_documents';
    const DOCUMENT_MAX_SIZE = 10 * 1024 * 1024; // 10MB
    const DOCUMENT_ALLOWED_TYPES = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'csv'];

    /**
     * Export storage configuration
     */
    const EXPORT_DISK = 'exports';
    const EXPORT_TTL = 24 * 60 * 60; // 24 hours

    /**
     * Store a resident photo with automatic resizing and optimization.
     *
     * @param UploadedFile $file
     * @param string $residentId
     * @param string $type (profile, id_photo, etc.)
     * @return array
     * @throws Exception
     */
    public function storeResidentPhoto(UploadedFile $file, string $residentId, string $type = 'profile'): array
    {
        $this->validatePhoto($file);

        $filename = $this->generatePhotoFilename($residentId, $type, $file->getClientOriginalExtension());
        $directory = "residents/{$residentId}";

        // Store original and generate different sizes
        $storedFiles = [];

        try {
            // Load and optimize the image
            $manager = new ImageManager(new Driver());
            $image = $manager->read($file->getPathname());
            
            // Remove EXIF data for privacy and reduce file size
            $image = $image->removeProfile();

            // Store original (optimized)
            $originalPath = "{$directory}/{$filename}";
            $optimizedImage = $image->toJpeg(85); // 85% quality for good balance
            Storage::disk(self::PHOTO_DISK)->put($originalPath, $optimizedImage);
            $storedFiles['original'] = $originalPath;

            // Generate and store different sizes
            foreach (self::PHOTO_SIZES as $sizeName => [$width, $height]) {
                $resizedImage = $manager->read($file->getPathname())->cover($width, $height);
                $sizePath = "{$directory}/{$sizeName}_{$filename}";
                Storage::disk(self::PHOTO_DISK)->put($sizePath, $resizedImage->toJpeg(85));
                $storedFiles[$sizeName] = $sizePath;
            }

            return [
                'success' => true,
                'files' => $storedFiles,
                'url' => Storage::disk(self::PHOTO_DISK)->url($originalPath),
                'thumbnail_url' => Storage::disk(self::PHOTO_DISK)->url($storedFiles['thumbnail']),
                'filename' => $filename,
                'size' => $file->getSize(),
                'type' => $type,
            ];

        } catch (Exception $e) {
            // Clean up any files that were created
            foreach ($storedFiles as $path) {
                Storage::disk(self::PHOTO_DISK)->delete($path);
            }
            throw new Exception("Failed to process photo: " . $e->getMessage());
        }
    }

    /**
     * Store an official/signature photo.
     *
     * @param UploadedFile $file
     * @param string $officialId
     * @param string $type (profile, signature)
     * @return array
     * @throws Exception
     */
    public function storeOfficialPhoto(UploadedFile $file, string $officialId, string $type = 'profile'): array
    {
        $this->validatePhoto($file);

        $filename = $this->generatePhotoFilename($officialId, $type, $file->getClientOriginalExtension());
        $directory = $type === 'signature' ? "signatures/{$officialId}" : "officials/{$officialId}";

        return $this->storePhotoWithSizes($file, $directory, $filename);
    }

    /**
     * Store a public document (certificates, reports).
     *
     * @param UploadedFile $file
     * @param string $category
     * @param string|null $customName
     * @return array
     * @throws Exception
     */
    public function storePublicDocument(UploadedFile $file, string $category, ?string $customName = null): array
    {
        $this->validateDocument($file);

        $filename = $customName ?: $this->generateDocumentFilename($file->getClientOriginalExtension());
        $path = "{$category}/{$filename}";

        Storage::disk(self::DOCUMENT_DISK)->put($path, file_get_contents($file->getPathname()));

        return [
            'success' => true,
            'path' => $path,
            'url' => Storage::disk(self::DOCUMENT_DISK)->url($path),
            'filename' => $filename,
            'size' => $file->getSize(),
            'category' => $category,
        ];
    }

    /**
     * Store a private document (sensitive data).
     *
     * @param UploadedFile $file
     * @param string $category
     * @param string|null $customName
     * @return array
     * @throws Exception
     */
    public function storePrivateDocument(UploadedFile $file, string $category, ?string $customName = null): array
    {
        $this->validateDocument($file);

        $filename = $customName ?: $this->generateDocumentFilename($file->getClientOriginalExtension());
        $path = "{$category}/{$filename}";

        Storage::disk(self::PRIVATE_DOCUMENT_DISK)->put($path, file_get_contents($file->getPathname()));

        return [
            'success' => true,
            'path' => $path,
            'filename' => $filename,
            'size' => $file->getSize(),
            'category' => $category,
        ];
    }

    /**
     * Store an export file with automatic cleanup.
     *
     * @param string $content
     * @param string $filename
     * @param string $extension
     * @return array
     */
    public function storeExport(string $content, string $filename, string $extension = 'pdf'): array
    {
        $fullFilename = "{$filename}.{$extension}";
        $path = date('Y/m/d') . "/{$fullFilename}";

        Storage::disk(self::EXPORT_DISK)->put($path, $content);

        // Schedule cleanup after TTL
        $this->scheduleExportCleanup($path);

        return [
            'success' => true,
            'path' => $path,
            'filename' => $fullFilename,
            'expires_at' => now()->addSeconds(self::EXPORT_TTL),
            'download_url' => url("/exports/download/" . base64_encode($path)),
        ];
    }

    /**
     * Delete a resident's photos.
     *
     * @param string $residentId
     * @param string $type
     * @return bool
     */
    public function deleteResidentPhotos(string $residentId, string $type = 'profile'): bool
    {
        $directory = "residents/{$residentId}";
        $files = Storage::disk(self::PHOTO_DISK)->files($directory);
        
        $deleted = true;
        foreach ($files as $file) {
            if (str_contains($file, $type)) {
                if (!Storage::disk(self::PHOTO_DISK)->delete($file)) {
                    $deleted = false;
                }
            }
        }

        return $deleted;
    }

    /**
     * Get all photos for a resident.
     *
     * @param string $residentId
     * @param string $type
     * @return array
     */
    public function getResidentPhotos(string $residentId, string $type = 'profile'): array
    {
        $directory = "residents/{$residentId}";
        $files = Storage::disk(self::PHOTO_DISK)->files($directory);
        
        $photos = [];
        foreach ($files as $file) {
            if (str_contains($file, $type)) {
                $size = 'original';
                foreach (array_keys(self::PHOTO_SIZES) as $sizeName) {
                    if (str_starts_with(basename($file), $sizeName . '_')) {
                        $size = $sizeName;
                        break;
                    }
                }
                
                $photos[$size] = [
                    'path' => $file,
                    'url' => Storage::disk(self::PHOTO_DISK)->url($file),
                    'size' => Storage::disk(self::PHOTO_DISK)->size($file),
                ];
            }
        }

        return $photos;
    }

    /**
     * Clean up expired exports.
     *
     * @return int Number of files deleted
     */
    public function cleanupExpiredExports(): int
    {
        $disk = Storage::disk(self::EXPORT_DISK);
        $directories = $disk->directories();
        $deletedCount = 0;

        foreach ($directories as $directory) {
            $files = $disk->files($directory);
            foreach ($files as $file) {
                $lastModified = $disk->lastModified($file);
                if ($lastModified && (time() - $lastModified) > self::EXPORT_TTL) {
                    if ($disk->delete($file)) {
                        $deletedCount++;
                    }
                }
            }
        }

        return $deletedCount;
    }

    /**
     * Validate uploaded photo.
     *
     * @param UploadedFile $file
     * @throws Exception
     */
    private function validatePhoto(UploadedFile $file): void
    {
        if (!$file->isValid()) {
            throw new Exception('Invalid file upload');
        }

        if ($file->getSize() > self::PHOTO_MAX_SIZE) {
            throw new Exception('Photo file size exceeds maximum allowed size of ' . number_format(self::PHOTO_MAX_SIZE / 1024 / 1024, 1) . 'MB');
        }

        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, self::PHOTO_ALLOWED_TYPES)) {
            throw new Exception('Photo file type not allowed. Allowed types: ' . implode(', ', self::PHOTO_ALLOWED_TYPES));
        }
    }

    /**
     * Validate uploaded document.
     *
     * @param UploadedFile $file
     * @throws Exception
     */
    private function validateDocument(UploadedFile $file): void
    {
        if (!$file->isValid()) {
            throw new Exception('Invalid file upload');
        }

        if ($file->getSize() > self::DOCUMENT_MAX_SIZE) {
            throw new Exception('Document file size exceeds maximum allowed size of ' . number_format(self::DOCUMENT_MAX_SIZE / 1024 / 1024, 1) . 'MB');
        }

        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, self::DOCUMENT_ALLOWED_TYPES)) {
            throw new Exception('Document file type not allowed. Allowed types: ' . implode(', ', self::DOCUMENT_ALLOWED_TYPES));
        }
    }

    /**
     * Generate a unique filename for photos.
     *
     * @param string $id
     * @param string $type
     * @param string $extension
     * @return string
     */
    private function generatePhotoFilename(string $id, string $type, string $extension): string
    {
        $timestamp = now()->format('YmdHis');
        return "{$type}_{$id}_{$timestamp}.jpg"; // Always save as JPG for consistency
    }

    /**
     * Generate a unique filename for documents.
     *
     * @param string $extension
     * @return string
     */
    private function generateDocumentFilename(string $extension): string
    {
        $timestamp = now()->format('YmdHis');
        $random = Str::random(8);
        return "doc_{$timestamp}_{$random}.{$extension}";
    }

    /**
     * Store photo with automatic resizing.
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param string $filename
     * @return array
     * @throws Exception
     */
    private function storePhotoWithSizes(UploadedFile $file, string $directory, string $filename): array
    {
        $storedFiles = [];

        try {
            $manager = new ImageManager(new Driver());
            $image = $manager->read($file->getPathname());
            $image = $image->removeProfile();

            // Store original
            $originalPath = "{$directory}/{$filename}";
            $optimizedImage = $image->toJpeg(85);
            Storage::disk(self::PHOTO_DISK)->put($originalPath, $optimizedImage);
            $storedFiles['original'] = $originalPath;

            // Generate sizes
            foreach (self::PHOTO_SIZES as $sizeName => [$width, $height]) {
                $resizedImage = $manager->read($file->getPathname())->cover($width, $height);
                $sizePath = "{$directory}/{$sizeName}_{$filename}";
                Storage::disk(self::PHOTO_DISK)->put($sizePath, $resizedImage->toJpeg(85));
                $storedFiles[$sizeName] = $sizePath;
            }

            return [
                'success' => true,
                'files' => $storedFiles,
                'url' => Storage::disk(self::PHOTO_DISK)->url($originalPath),
                'thumbnail_url' => Storage::disk(self::PHOTO_DISK)->url($storedFiles['thumbnail']),
                'filename' => $filename,
                'size' => $file->getSize(),
            ];

        } catch (Exception $e) {
            foreach ($storedFiles as $path) {
                Storage::disk(self::PHOTO_DISK)->delete($path);
            }
            throw $e;
        }
    }

    /**
     * Schedule export cleanup (placeholder for queue implementation).
     *
     * @param string $path
     */
    private function scheduleExportCleanup(string $path): void
    {
        // This would typically dispatch a delayed job
        // For now, we'll rely on the cleanupExpiredExports method
        // being called periodically via a scheduled command
    }
}
