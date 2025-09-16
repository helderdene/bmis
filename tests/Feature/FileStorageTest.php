<?php

use App\Services\FileStorageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->fileStorageService = new FileStorageService();
    
    // Fake the storage disks for testing
    Storage::fake('photos');
    Storage::fake('documents');
    Storage::fake('private_documents');
    Storage::fake('exports');
});

test('it can store resident photo with multiple sizes', function () {
    // Create a fake image file
    $file = UploadedFile::fake()->image('resident.jpg', 800, 600);
    
    $result = $this->fileStorageService->storeResidentPhoto($file, 'resident_123', 'profile');
    
    expect($result['success'])->toBeTrue();
    expect($result)->toHaveKeys(['files', 'url', 'thumbnail_url', 'filename']);
    expect($result['files'])->toHaveKeys(['original', 'thumbnail', 'medium', 'large']);
    
    // Verify files exist in storage
    Storage::disk('photos')->assertExists($result['files']['original']);
    Storage::disk('photos')->assertExists($result['files']['thumbnail']);
    Storage::disk('photos')->assertExists($result['files']['medium']);
    Storage::disk('photos')->assertExists($result['files']['large']);
});

test('it can store public documents', function () {
    $file = UploadedFile::fake()->create('certificate.pdf', 1024, 'application/pdf');
    
    $result = $this->fileStorageService->storePublicDocument($file, 'certificates', 'birth_cert_123.pdf');
    
    expect($result['success'])->toBeTrue();
    expect($result['path'])->toBe('certificates/birth_cert_123.pdf');
    expect($result['filename'])->toBe('birth_cert_123.pdf');
    
    Storage::disk('documents')->assertExists($result['path']);
});

test('it can store private documents', function () {
    $file = UploadedFile::fake()->create('sensitive.pdf', 1024, 'application/pdf');
    
    $result = $this->fileStorageService->storePrivateDocument($file, 'temp', 'sensitive_doc.pdf');
    
    expect($result['success'])->toBeTrue();
    expect($result['path'])->toBe('temp/sensitive_doc.pdf');
    
    Storage::disk('private_documents')->assertExists($result['path']);
});

test('it can store exports with automatic naming', function () {
    $content = 'Sample export content';
    
    $result = $this->fileStorageService->storeExport($content, 'residents_report', 'pdf');
    
    expect($result['success'])->toBeTrue();
    expect($result['filename'])->toContain('residents_report.pdf');
    expect($result['expires_at'])->not->toBeNull();
    
    Storage::disk('exports')->assertExists($result['path']);
});

test('it validates photo file types', function () {
    $file = UploadedFile::fake()->create('document.txt', 100, 'text/plain');
    
    expect(fn() => $this->fileStorageService->storeResidentPhoto($file, 'resident_123', 'profile'))
        ->toThrow(Exception::class, 'Photo file type not allowed');
});

test('it validates photo file size', function () {
    // Create a file larger than 5MB (mock it since we can't actually create large files in tests)
    $file = UploadedFile::fake()->create('large_image.jpg', 6 * 1024 * 1024, 'image/jpeg');
    
    expect(fn() => $this->fileStorageService->storeResidentPhoto($file, 'resident_123', 'profile'))
        ->toThrow(Exception::class, 'Photo file size exceeds maximum');
});

test('it can retrieve resident photos', function () {
    // First store a photo
    $file = UploadedFile::fake()->image('resident.jpg', 400, 300);
    $storeResult = $this->fileStorageService->storeResidentPhoto($file, 'resident_456', 'profile');
    
    // Then retrieve it
    $photos = $this->fileStorageService->getResidentPhotos('resident_456', 'profile');
    
    expect($photos)->toHaveKeys(['original', 'thumbnail', 'medium', 'large']);
    
    foreach ($photos as $size => $photo) {
        expect($photo)->toHaveKeys(['path', 'url', 'size']);
    }
});

test('it can delete resident photos', function () {
    // First store a photo
    $file = UploadedFile::fake()->image('resident.jpg', 400, 300);
    $storeResult = $this->fileStorageService->storeResidentPhoto($file, 'resident_789', 'profile');
    
    // Verify files exist
    Storage::disk('photos')->assertExists($storeResult['files']['original']);
    
    // Delete the photos
    $deleted = $this->fileStorageService->deleteResidentPhotos('resident_789', 'profile');
    
    expect($deleted)->toBeTrue();
    
    // Verify files are deleted
    Storage::disk('photos')->assertMissing($storeResult['files']['original']);
});