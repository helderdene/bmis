<?php

namespace App\Services;

use App\Models\Inhabitant;
use App\Models\User;
use App\Services\QRCodeService;
use App\Services\FileStorageService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;
use Spatie\Browsershot\Browsershot;

class InhabitantIDCardService
{
    protected QRCodeService $qrCodeService;
    protected FileStorageService $fileStorageService;

    public function __construct(QRCodeService $qrCodeService, FileStorageService $fileStorageService)
    {
        $this->qrCodeService = $qrCodeService;
        $this->fileStorageService = $fileStorageService;
    }

    /**
     * Generate ID card for a single inhabitant.
     *
     * @param Inhabitant $inhabitant
     * @param array $options
     * @return array
     */
    public function generateIDCard(Inhabitant $inhabitant, array $options = []): array
    {
        try {
            Log::info('Generating ID card for inhabitant', [
                'inhabitant_id' => $inhabitant->id,
                'options' => $options
            ]);

            // Prepare ID card data
            $cardData = $this->prepareIDCardData($inhabitant, $options);
            
            // Generate QR code
            $qrCode = $this->generateIDCardQRCode($inhabitant, $options);
            
            // Process photo
            $photo = $this->processIDCardPhoto($inhabitant, $options);
            
            // Generate PDF
            $pdfData = [
                'inhabitant' => $inhabitant->load(['barangay']),
                'cardData' => $cardData,
                'qrCode' => $qrCode,
                'photo' => $photo,
                'options' => $options,
                'generated_at' => now(),
            ];

            $pdf = Pdf::loadView('exports.inhabitant-id-card-pdf', $pdfData);
            $pdf->setPaper([0, 0, 153, 243], 'portrait'); // ID-1 format (85.60 × 53.98 mm) at 72 DPI, scaled up for readability

            $filename = $this->generateIDCardFilename($inhabitant);
            $filePath = "id-cards/{$filename}.pdf";
            
            Storage::disk('private_documents')->put($filePath, $pdf->output());

            return [
                'success' => true,
                'file_path' => $filePath,
                'filename' => "{$filename}.pdf",
                'card_data' => $cardData,
                'generated_at' => now(),
                'inhabitant_id' => $inhabitant->id,
                'file_size' => Storage::disk('private_documents')->size($filePath)
            ];

        } catch (Exception $e) {
            Log::error('ID card generation failed', [
                'inhabitant_id' => $inhabitant->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'error' => 'Failed to generate ID card: ' . $e->getMessage(),
                'inhabitant_id' => $inhabitant->id
            ];
        }
    }

    /**
     * Generate ID card as PNG image for a single inhabitant.
     *
     * @param Inhabitant $inhabitant
     * @param array $options
     * @return array
     */
    public function generateIDCardPNG(Inhabitant $inhabitant, array $options = []): array
    {
        try {
            Log::info('Generating ID card PNG for inhabitant', [
                'inhabitant_id' => $inhabitant->id,
                'options' => $options
            ]);

            // Prepare ID card data
            $cardData = $this->prepareIDCardData($inhabitant, $options);
            
            // Generate QR code as SVG (works without ImageMagick)
            $qrCode = $this->generateIDCardQRCodeSVG($inhabitant, $options);
            
            // Process photo
            $photo = $this->processIDCardPhoto($inhabitant, $options);
            
            // Generate HTML for the ID card
            $htmlData = [
                'inhabitant' => $inhabitant->load(['barangay']),
                'cardData' => $cardData,
                'qrCode' => $qrCode,
                'photo' => $photo,
                'options' => $options,
                'generated_at' => now(),
                'format' => 'png'
            ];

            // Generate HTML content using minimal template for PNG generation
            try {
                $htmlContent = view('exports.inhabitant-id-card-minimal', $htmlData)->render();
            } catch (Exception $e) {
                Log::error('HTML template rendering failed', ['error' => $e->getMessage()]);
                // Fallback to direct GD generation
                $htmlContent = '';
            }
            
            // Create a temporary HTML file
            $tempDir = storage_path('app/temp');
            if (!file_exists($tempDir)) {
                mkdir($tempDir, 0755, true);
            }
            
            $tempHtmlPath = $tempDir . '/id-card-' . $inhabitant->id . '-' . time() . '.html';
            file_put_contents($tempHtmlPath, $htmlContent);
            
            $filename = $this->generateIDCardFilename($inhabitant);
            $pngFilename = "{$filename}.png";
            $filePath = "id-cards/{$pngFilename}";
            $fullPngPath = Storage::disk('private_documents')->path($filePath);
            
            // Ensure the directory exists
            $pngDir = dirname($fullPngPath);
            if (!file_exists($pngDir)) {
                mkdir($pngDir, 0755, true);
            }
            
            // Try HTML to image conversion first, fallback to GD if needed
            $conversionSuccess = false;
            
            if (!empty($htmlContent)) {
                // Try Browsershot first (highest quality)
                if ($this->isBrowsershotAvailable()) {
                    Log::info('Using Browsershot (Puppeteer) for high-quality PNG conversion');
                    try {
                        $this->convertHtmlToPngWithBrowsershot($tempHtmlPath, $fullPngPath);
                        $conversionSuccess = file_exists($fullPngPath) && filesize($fullPngPath) > 0;
                    } catch (Exception $e) {
                        Log::warning('Browsershot conversion failed', ['error' => $e->getMessage()]);
                    }
                }
                
                // Fallback to wkhtmltoimage
                if (!$conversionSuccess && $this->isWkhtmltoImageAvailable()) {
                    Log::info('Using wkhtmltoimage for PNG conversion');
                    $this->convertHtmlToPngWithWkhtml($tempHtmlPath, $fullPngPath);
                    $conversionSuccess = file_exists($fullPngPath) && filesize($fullPngPath) > 0;
                }
                
                // Fallback to Chrome/Chromium
                if (!$conversionSuccess) {
                    Log::info('Using Chrome/Chromium for PNG conversion');
                    $this->convertHtmlToPngWithPhantom($tempHtmlPath, $fullPngPath);
                    $conversionSuccess = file_exists($fullPngPath) && filesize($fullPngPath) > 0;
                }
            }
            
            // If HTML conversion failed or no HTML content, use GD library
            if (!$conversionSuccess) {
                Log::info('HTML to PNG conversion failed, using GD library fallback');
                $this->convertHtmlToPngWithGD($htmlContent, $fullPngPath, $cardData, $photo, $qrCode);
            }
            
            // Clean up temp file
            if (file_exists($tempHtmlPath)) {
                unlink($tempHtmlPath);
            }

            return [
                'success' => true,
                'file_path' => $filePath,
                'filename' => $pngFilename,
                'card_data' => $cardData,
                'generated_at' => now(),
                'inhabitant_id' => $inhabitant->id,
                'file_size' => Storage::disk('private_documents')->size($filePath)
            ];

        } catch (Exception $e) {
            Log::error('ID card PNG generation failed', [
                'inhabitant_id' => $inhabitant->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'error' => 'ID card PNG generation failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Generate batch ID cards for multiple inhabitants.
     *
     * @param array $inhabitants
     * @param array $options
     * @return array
     */
    public function generateBatchIDCards(array $inhabitants, array $options = []): array
    {
        try {
            Log::info('Generating batch ID cards', [
                'count' => count($inhabitants),
                'options' => $options
            ]);

            $results = [];
            $successful = 0;
            $failed = 0;

            foreach ($inhabitants as $inhabitant) {
                $result = $this->generateIDCard($inhabitant, $options);
                $results[] = $result;
                
                if ($result['success']) {
                    $successful++;
                } else {
                    $failed++;
                }
            }

            // Create combined PDF if requested
            if (isset($options['create_combined_pdf']) && $options['create_combined_pdf']) {
                $combinedResult = $this->createCombinedIDCardPDF($inhabitants, $options);
                $results['combined_pdf'] = $combinedResult;
            }

            return [
                'success' => true,
                'total_cards' => count($inhabitants),
                'successful' => $successful,
                'failed' => $failed,
                'results' => $results,
                'generated_at' => now()
            ];

        } catch (Exception $e) {
            Log::error('Batch ID card generation failed', [
                'count' => count($inhabitants),
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => 'Batch ID card generation failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Prepare ID card data structure.
     *
     * @param Inhabitant $inhabitant
     * @param array $options
     * @return array
     */
    protected function prepareIDCardData(Inhabitant $inhabitant, array $options): array
    {
        $cardData = [
            // Basic Information
            'card_number' => $this->generateCardNumber($inhabitant),
            'full_name' => $inhabitant->full_name,
            'first_name' => $inhabitant->first_name,
            'middle_name' => $inhabitant->middle_name,
            'last_name' => $inhabitant->last_name,
            'suffix' => $inhabitant->suffix,
            
            // Personal Details
            'birth_date' => $inhabitant->birth_date?->format('M d, Y'),
            'age' => $inhabitant->age,
            'gender' => ucfirst($inhabitant->gender),
            'civil_status' => ucfirst($inhabitant->civil_status ?? 'Single'),
            'blood_type' => $inhabitant->blood_type,
            
            // Address Information
            'address' => $inhabitant->address,
            'zone' => $inhabitant->zone,
            'barangay' => $inhabitant->barangay?->name,
            'city' => 'Manila',
            
            // Contact Information
            'mobile' => $inhabitant->formatted_mobile,
            'email' => $inhabitant->email,
            
            // Government Information
            'id_type' => $inhabitant->id_type,
            'id_number' => $inhabitant->id_number,
            'registered_voter' => $inhabitant->registered_voter,
            
            // Special Categories
            'is_senior' => $inhabitant->is_senior,
            'is_pwd' => $inhabitant->is_pwd,
            'is_4ps' => $inhabitant->is_4ps,
            'is_ip' => $inhabitant->is_ip,
            
            // Card Metadata
            'issue_date' => now()->format('M d, Y'),
            'valid_until' => now()->addYears(3)->format('M d, Y'), // 3-year validity
            'issued_by' => \Illuminate\Support\Facades\Auth::user()?->name ?? 'System',
            'barangay_official' => $inhabitant->barangay?->captain_name ?? 'Barangay Captain',
            
            // Security Features
            'card_version' => '2025.1',
            'security_code' => $this->generateSecurityCode($inhabitant),
        ];

        // Add emergency contact if available
        if ($inhabitant->emergency_contact_name) {
            $cardData['emergency_contact'] = [
                'name' => $inhabitant->emergency_contact_name,
                'relationship' => $inhabitant->emergency_contact_relationship,
                'phone' => $inhabitant->emergency_contact_phone,
            ];
        }

        return $cardData;
    }

    /**
     * Generate QR code for ID card.
     *
     * @param Inhabitant $inhabitant
     * @param array $options
     * @return array
     */
    protected function generateIDCardQRCode(Inhabitant $inhabitant, array $options): array
    {
        try {
            // Create verification URL
            $verificationUrl = route('inhabitants.verify', [
                'id' => $inhabitant->id,
                'code' => $this->generateVerificationCode($inhabitant)
            ]);

            // Generate QR code data
            $qrData = [
                'type' => 'bmis_id_card',
                'version' => '2025.1',
                'inhabitant_id' => $inhabitant->id,
                'card_number' => $this->generateCardNumber($inhabitant),
                'name' => $inhabitant->full_name,
                'birth_date' => $inhabitant->birth_date?->format('Y-m-d'),
                'barangay' => $inhabitant->barangay?->name,
                'verification_url' => $verificationUrl,
                'issued_at' => now()->toISOString(),
                'expires_at' => now()->addYears(3)->toISOString(),
            ];

            $qrContent = $this->qrCodeService->generateQRCode(
                json_encode($qrData, JSON_UNESCAPED_SLASHES),
                null,
                'png',
                120 // Smaller size for ID card
            );

            return [
                'content' => base64_encode($qrContent),
                'data' => $qrData,
                'verification_url' => $verificationUrl
            ];

        } catch (Exception $e) {
            Log::error('QR code generation failed for ID card', [
                'inhabitant_id' => $inhabitant->id,
                'error' => $e->getMessage()
            ]);

            return [
                'content' => null,
                'error' => 'QR code generation failed'
            ];
        }
    }

    /**
     * Process photo for ID card.
     *
     * @param Inhabitant $inhabitant
     * @param array $options
     * @return array
     */
    protected function processIDCardPhoto(Inhabitant $inhabitant, array $options): array
    {
        try {
            if (!$inhabitant->photo_path) {
                return [
                    'has_photo' => false,
                    'placeholder' => true
                ];
            }

            // Check if photo file exists
            if (!Storage::disk('photos')->exists($inhabitant->photo_path)) {
                return [
                    'has_photo' => false,
                    'placeholder' => true,
                    'error' => 'Photo file not found'
                ];
            }

            $photoPath = Storage::disk('photos')->path($inhabitant->photo_path);
            $photoContent = file_get_contents($photoPath);

            return [
                'has_photo' => true,
                'content' => base64_encode($photoContent),
                'mime_type' => mime_content_type($photoPath),
                'path' => $inhabitant->photo_path,
                'placeholder' => false
            ];

        } catch (Exception $e) {
            Log::error('Photo processing failed for ID card', [
                'inhabitant_id' => $inhabitant->id,
                'photo_path' => $inhabitant->photo_path,
                'error' => $e->getMessage()
            ]);

            return [
                'has_photo' => false,
                'placeholder' => true,
                'error' => 'Photo processing failed'
            ];
        }
    }

    /**
     * Generate unique card number.
     *
     * @param Inhabitant $inhabitant
     * @return string
     */
    protected function generateCardNumber(Inhabitant $inhabitant): string
    {
        $barangayCode = $inhabitant->barangay?->code ?? 'UNK';
        $year = now()->format('Y');
        $sequence = str_pad($inhabitant->id, 6, '0', STR_PAD_LEFT);
        
        return "BMIS-{$barangayCode}-{$year}-{$sequence}";
    }

    /**
     * Generate security code for card.
     *
     * @param Inhabitant $inhabitant
     * @return string
     */
    protected function generateSecurityCode(Inhabitant $inhabitant): string
    {
        $data = $inhabitant->id . $inhabitant->birth_date?->format('Ymd') . $inhabitant->last_name;
        return strtoupper(substr(md5($data), 0, 8));
    }

    /**
     * Generate verification code for QR.
     *
     * @param Inhabitant $inhabitant
     * @return string
     */
    protected function generateVerificationCode(Inhabitant $inhabitant): string
    {
        $data = $inhabitant->id . now()->format('Y') . $inhabitant->barangay_id;
        return substr(hash('sha256', $data), 0, 16);
    }

    /**
     * Generate filename for ID card.
     *
     * @param Inhabitant $inhabitant
     * @return string
     */
    protected function generateIDCardFilename(Inhabitant $inhabitant): string
    {
        $name = preg_replace('/[^a-zA-Z0-9]/', '_', $inhabitant->full_name);
        $timestamp = now()->format('Y-m-d_H-i-s');
        return "id_card_{$inhabitant->id}_{$name}_{$timestamp}";
    }

    /**
     * Create combined PDF for batch printing.
     *
     * @param array $inhabitants
     * @param array $options
     * @return array
     */
    protected function createCombinedIDCardPDF(array $inhabitants, array $options): array
    {
        try {
            $combinedData = [];
            
            foreach ($inhabitants as $inhabitant) {
                $cardData = $this->prepareIDCardData($inhabitant, $options);
                $qrCode = $this->generateIDCardQRCode($inhabitant, $options);
                $photo = $this->processIDCardPhoto($inhabitant, $options);
                
                $combinedData[] = [
                    'inhabitant' => $inhabitant->load(['barangay']),
                    'cardData' => $cardData,
                    'qrCode' => $qrCode,
                    'photo' => $photo
                ];
            }

            $pdfData = [
                'cards' => $combinedData,
                'options' => $options,
                'generated_at' => now(),
                'total_cards' => count($inhabitants)
            ];

            $pdf = Pdf::loadView('exports.batch-id-cards-pdf', $pdfData);
            $pdf->setPaper('A4', 'portrait');

            $filename = 'batch_id_cards_' . now()->format('Y-m-d_H-i-s');
            $filePath = "id-cards/{$filename}.pdf";
            
            Storage::disk('private_documents')->put($filePath, $pdf->output());

            return [
                'success' => true,
                'file_path' => $filePath,
                'filename' => "{$filename}.pdf",
                'total_cards' => count($inhabitants),
                'file_size' => Storage::disk('private_documents')->size($filePath)
            ];

        } catch (Exception $e) {
            Log::error('Combined ID card PDF generation failed', [
                'count' => count($inhabitants),
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => 'Combined PDF generation failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Validate ID card for authenticity.
     *
     * @param string $cardNumber
     * @param string $securityCode
     * @return array
     */
    public function validateIDCard(string $cardNumber, string $securityCode): array
    {
        try {
            // Parse card number to extract inhabitant ID
            if (!preg_match('/BMIS-.*-\d{4}-(\d+)/', $cardNumber, $matches)) {
                return [
                    'valid' => false,
                    'error' => 'Invalid card number format'
                ];
            }

            $inhabitantId = intval($matches[1]);
            $inhabitant = Inhabitant::find($inhabitantId);

            if (!$inhabitant) {
                return [
                    'valid' => false,
                    'error' => 'Inhabitant not found'
                ];
            }

            $expectedSecurityCode = $this->generateSecurityCode($inhabitant);
            
            if ($securityCode !== $expectedSecurityCode) {
                return [
                    'valid' => false,
                    'error' => 'Invalid security code'
                ];
            }

            return [
                'valid' => true,
                'inhabitant' => $inhabitant,
                'card_number' => $cardNumber,
                'validated_at' => now()
            ];

        } catch (Exception $e) {
            Log::error('ID card validation failed', [
                'card_number' => $cardNumber,
                'error' => $e->getMessage()
            ]);

            return [
                'valid' => false,
                'error' => 'Validation failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get ID card statistics for a barangay.
     *
     * @param int $barangayId
     * @return array
     */
    public function getIDCardStatistics(int $barangayId): array
    {
        try {
            $totalInhabitants = Inhabitant::where('barangay_id', $barangayId)
                ->where('status', 'active')
                ->count();

            $withPhotos = Inhabitant::where('barangay_id', $barangayId)
                ->where('status', 'active')
                ->whereNotNull('photo_path')
                ->count();

            $seniors = Inhabitant::where('barangay_id', $barangayId)
                ->where('status', 'active')
                ->where('is_senior', true)
                ->count();

            $pwd = Inhabitant::where('barangay_id', $barangayId)
                ->where('status', 'active')
                ->where('is_pwd', true)
                ->count();

            return [
                'total_inhabitants' => $totalInhabitants,
                'with_photos' => $withPhotos,
                'without_photos' => $totalInhabitants - $withPhotos,
                'photo_completion_rate' => $totalInhabitants > 0 ? round(($withPhotos / $totalInhabitants) * 100, 1) : 0,
                'seniors' => $seniors,
                'pwd' => $pwd,
                'ready_for_id_cards' => $withPhotos,
                'generated_at' => now()
            ];

        } catch (Exception $e) {
            Log::error('ID card statistics generation failed', [
                'barangay_id' => $barangayId,
                'error' => $e->getMessage()
            ]);

            return [
                'error' => 'Statistics generation failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Clean up old ID card files.
     *
     * @param int $daysToKeep
     * @return array
     */
    public function cleanupOldIDCards(int $daysToKeep = 30): array
    {
        try {
            $cutoffDate = Carbon::now()->subDays($daysToKeep);
            $idCardDirectory = 'id-cards';
            
            $files = Storage::disk('private_documents')->files($idCardDirectory);
            $deletedCount = 0;
            $deletedSize = 0;

            foreach ($files as $file) {
                $lastModified = Carbon::createFromTimestamp(Storage::disk('private_documents')->lastModified($file));
                
                if ($lastModified->lt($cutoffDate)) {
                    $size = Storage::disk('private_documents')->size($file);
                    Storage::disk('private_documents')->delete($file);
                    $deletedCount++;
                    $deletedSize += $size;
                }
            }

            Log::info('ID card cleanup completed', [
                'deleted_count' => $deletedCount,
                'deleted_size' => $deletedSize,
                'cutoff_date' => $cutoffDate->toISOString(),
            ]);

            return [
                'success' => true,
                'deleted_count' => $deletedCount,
                'deleted_size' => $deletedSize,
                'cutoff_date' => $cutoffDate,
            ];

        } catch (Exception $e) {
            Log::error('ID card cleanup failed', [
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => 'Cleanup failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Generate QR code as SVG for PNG generation.
     *
     * @param Inhabitant $inhabitant
     * @param array $options
     * @return array
     */
    protected function generateIDCardQRCodeSVG(Inhabitant $inhabitant, array $options): array
    {
        try {
            // Create verification URL
            $verificationUrl = route('inhabitants.verify', [
                'id' => $inhabitant->id,
                'code' => $this->generateVerificationCode($inhabitant)
            ]);

            // Generate QR code data
            $qrData = [
                'type' => 'bmis_id_card',
                'version' => '2025.1',
                'inhabitant_id' => $inhabitant->id,
                'card_number' => $this->generateCardNumber($inhabitant),
                'name' => $inhabitant->full_name,
                'birth_date' => $inhabitant->birth_date?->format('Y-m-d'),
                'barangay' => $inhabitant->barangay?->name,
                'verification_url' => $verificationUrl,
                'issued_at' => now()->toISOString(),
                'expires_at' => now()->addYears(3)->toISOString(),
            ];

            // Generate QR code as SVG (doesn't require ImageMagick)
            $qrContent = $this->qrCodeService->generateQRCode(
                json_encode($qrData, JSON_UNESCAPED_SLASHES),
                null,
                'svg',
                120
            );

            return [
                'content' => base64_encode($qrContent),
                'svg_content' => $qrContent,
                'data' => $qrData,
                'verification_url' => $verificationUrl
            ];

        } catch (Exception $e) {
            Log::error('SVG QR code generation failed for ID card', [
                'inhabitant_id' => $inhabitant->id,
                'error' => $e->getMessage()
            ]);

            return [
                'content' => null,
                'svg_content' => null,
                'error' => 'SVG QR code generation failed'
            ];
        }
    }

    /**
     * Check if wkhtmltoimage is available.
     *
     * @return bool
     */
    protected function isWkhtmltoImageAvailable(): bool
    {
        $output = shell_exec('which wkhtmltoimage 2>/dev/null');
        return !empty($output);
    }

    /**
     * Convert HTML to PNG using wkhtmltoimage.
     *
     * @param string $htmlPath
     * @param string $pngPath
     * @return void
     */
    protected function convertHtmlToPngWithWkhtml(string $htmlPath, string $pngPath): void
    {
        // High resolution conversion for print quality (300 DPI equivalent)
        $command = sprintf(
            'wkhtmltoimage --page-size A4 --orientation Portrait --margin-top 0 --margin-bottom 0 --margin-left 0 --margin-right 0 --quality 100 --format png --width 1012 --height 638 "%s" "%s" 2>/dev/null',
            $htmlPath,
            $pngPath
        );
        
        exec($command, $output, $returnCode);
        
        // If wkhtmltoimage failed, try with simpler high-quality options
        if ($returnCode !== 0 || !file_exists($pngPath)) {
            $simpleCommand = sprintf(
                'wkhtmltoimage --format png --quality 100 --width 1012 --height 638 "%s" "%s" 2>/dev/null',
                $htmlPath,
                $pngPath
            );
            exec($simpleCommand);
        }
    }

    /**
     * Convert HTML to PNG using alternative methods.
     *
     * @param string $htmlPath
     * @param string $pngPath
     * @return void
     */
    protected function convertHtmlToPngWithPhantom(string $htmlPath, string $pngPath): void
    {
        // Try to use Chrome/Chromium in headless mode for high resolution capture
        // Higher window size for better quality rendering
        $chromeCommands = [
            'google-chrome --headless --disable-gpu --window-size=1400,900 --screenshot="' . $pngPath . '" "file://' . $htmlPath . '" 2>/dev/null',
            'chromium --headless --disable-gpu --window-size=1400,900 --screenshot="' . $pngPath . '" "file://' . $htmlPath . '" 2>/dev/null',
            'chromium-browser --headless --disable-gpu --window-size=1400,900 --screenshot="' . $pngPath . '" "file://' . $htmlPath . '" 2>/dev/null'
        ];
        
        foreach ($chromeCommands as $command) {
            exec($command, $output, $returnCode);
            if ($returnCode === 0 && file_exists($pngPath)) {
                return;
            }
        }
        
        // If no browser worked, fall back to GD
        Log::warning('No HTML to image converter available, falling back to GD');
    }

    /**
     * Convert HTML to PNG using GD library (fallback method).
     *
     * @param string $htmlContent
     * @param string $pngPath
     * @param array $cardData
     * @param array $photo
     * @param array $qrCode
     * @return void
     */
    protected function convertHtmlToPngWithGD(string $htmlContent, string $pngPath, array $cardData, array $photo, array $qrCode): void
    {
        // ID card dimensions at high resolution (3.375in x 2.125in at 300 DPI for print quality)
        $width = 1012;   // 3.375 * 300 DPI
        $height = 638;   // 2.125 * 300 DPI
        
        // Create image
        $image = imagecreatetruecolor($width, $height);
        
        // Enable alpha blending for transparency
        imagealphablending($image, true);
        imagesavealpha($image, true);
        
        // Create solid blue background (updated to match our new design)
        $white = imagecolorallocate($image, 255, 255, 255);
        $solidBlue = imagecolorallocate($image, 30, 64, 175); // #1e40af
        $darkBlue = imagecolorallocate($image, 30, 64, 175); // Same as solidBlue for consistency
        $lightBlue = imagecolorallocatealpha($image, 255, 255, 255, 51); // rgba(255,255,255,0.2) for logo
        $gray = imagecolorallocate($image, 107, 114, 128);
        $darkGray = imagecolorallocate($image, 31, 41, 55);
        
        // Draw header section with solid blue background (reduced height: 80px at 150 DPI = 160px at 300 DPI)
        $headerHeight = 160; // Reduced from 210px to match our optimized template
        imagefilledrectangle($image, 0, 0, $width - 1, $headerHeight - 1, $solidBlue);
        
        // Add Manila logo circle
        $this->drawManilaLogo($image, 50, (int)($headerHeight / 2), 104); // Scaled for 300 DPI
        
        // Add header text (adjusted for reduced header height and removed BARANGAY prefix)
        $font = $this->getSystemFont();
        if ($font) {
            // Title text (adjusted for smaller header - proportionally scaled)
            imagettftext($image, 28, 0, 180, 50, $white, $font, 'REPUBLIC OF THE PHILIPPINES');
            imagettftext($image, 28, 0, 180, 75, $white, $font, 'CITY OF MANILA');
            imagettftext($image, 24, 0, 180, 100, $white, $font, strtoupper($cardData['barangay'] ?? 'UNKNOWN'));
            imagettftext($image, 24, 0, 180, 125, $white, $font, 'RESIDENT IDENTIFICATION CARD');
        }
        
        // Draw white body section
        imagefilledrectangle($image, 0, $headerHeight, $width - 1, $height - 1, $white);
        
        // Add resident photo area (150×200px at 150 DPI = 300×400px at 300 DPI)
        $photoX = 40; // Adjusted for proportional scaling
        $photoY = $headerHeight + 40;
        $photoWidth = 300; // 150px * 2 for 300 DPI
        $photoHeight = 400; // 200px * 2 for 300 DPI
        
        // Draw photo frame (scaled borders for 300 DPI)
        imagerectangle($image, $photoX - 4, $photoY - 4, $photoX + $photoWidth + 4, $photoY + $photoHeight + 4, $darkBlue);
        imagerectangle($image, $photoX - 6, $photoY - 6, $photoX + $photoWidth + 6, $photoY + $photoHeight + 6, $darkBlue);
        
        if ($photo['has_photo'] && !$photo['placeholder']) {
            $this->addPhotoToImage($image, $photo, $photoX, $photoY, $photoWidth, $photoHeight);
        } else {
            // Draw placeholder
            imagefilledrectangle($image, $photoX, $photoY, $photoX + $photoWidth, $photoY + $photoHeight, imagecolorallocate($image, 243, 244, 246));
            if ($font) {
                imagettftext($image, 72, 0, $photoX + 100, $photoY + 200, imagecolorallocate($image, 156, 163, 175), $font, '📷');
            }
        }
        
        // Add resident information
        $infoX = $photoX + $photoWidth + 36; // 12px gap scaled for 300 DPI
        $infoY = $headerHeight + 50;
        
        if ($font) {
            // Name (doubled for 300 DPI)
            imagettftext($image, 42, 0, $infoX, $infoY, $darkBlue, $font, strtoupper($cardData['full_name']));
            
            // Card number (doubled for 300 DPI)
            $cardNumY = $infoY + 60;
            imagefilledrectangle($image, $infoX, $cardNumY - 16, $infoX + 300, $cardNumY + 16, imagecolorallocate($image, 243, 244, 246));
            imagettftext($image, 28, 0, $infoX + 10, $cardNumY, $gray, $this->getMonospaceFont() ?: $font, $cardData['card_number']);
            
            // Details (doubled for 300 DPI)
            $detailY = $cardNumY + 50;
            imagettftext($image, 30, 0, $infoX, $detailY, $darkGray, $font, 'Birth Date: ' . ($cardData['birth_date'] ?? 'N/A'));
            imagettftext($image, 30, 0, $infoX, $detailY + 40, $darkGray, $font, 'Age: ' . ($cardData['age'] ?? 'N/A') . ' years');
            imagettftext($image, 30, 0, $infoX, $detailY + 80, $darkGray, $font, 'Gender: ' . ($cardData['gender'] ?? 'N/A'));
        }
        
        // Add QR code (scaled for 300 DPI)
        if ($qrCode['svg_content']) {
            $this->addQRCodeToImage($image, $qrCode, $width - 180, $height - 180, 120, 120);
        }
        
        // Add badges for special categories (scaled for 300 DPI)
        $badgeY = 20;
        $badgeX = $width - 180;
        
        if ($cardData['is_senior']) {
            $this->addBadgeToImage($image, 'SENIOR', $badgeX, $badgeY, $font);
            $badgeY += 50;
        }
        if ($cardData['is_pwd']) {
            $this->addBadgeToImage($image, 'PWD', $badgeX, $badgeY, $font);
            $badgeY += 50;
        }
        if ($cardData['is_4ps']) {
            $this->addBadgeToImage($image, '4PS', $badgeX, $badgeY, $font);
            $badgeY += 50;
        }
        if ($cardData['registered_voter']) {
            $this->addBadgeToImage($image, 'VOTER', $badgeX, $badgeY, $font);
        }
        
        // Save the image
        imagepng($image, $pngPath, 9); // Maximum compression
        imagedestroy($image);
    }

    /**
     * Get system font for image generation.
     *
     * @return string|null
     */
    protected function getSystemFont(): ?string
    {
        // Try to find a system font
        $fonts = [
            '/System/Library/Fonts/Arial.ttf', // macOS
            '/System/Library/Fonts/Helvetica.ttc', // macOS
            '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf', // Linux
            '/Windows/Fonts/arial.ttf', // Windows
            storage_path('fonts/arial.ttf'), // Custom font in storage
        ];
        
        foreach ($fonts as $font) {
            if (file_exists($font)) {
                return $font;
            }
        }
        
        return null;
    }

    /**
     * Add photo to image.
     *
     * @param resource|\GdImage $image
     * @param array $photo
     * @param int $x
     * @param int $y
     * @param int $width
     * @param int $height
     * @return void
     */
    protected function addPhotoToImage($image, array $photo, int $x, int $y, int $width, int $height): void
    {
        try {
            $photoData = base64_decode($photo['content']);
            $photoImage = imagecreatefromstring($photoData);
            
            if ($photoImage !== false) {
                // Resize and copy photo
                imagecopyresampled($image, $photoImage, $x, $y, 0, 0, $width, $height, 
                    imagesx($photoImage), imagesy($photoImage));
                imagedestroy($photoImage);
            }
        } catch (Exception $e) {
            Log::error('Failed to add photo to image', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Add QR code to image.
     *
     * @param resource|\GdImage $image
     * @param array $qrCode
     * @param int $x
     * @param int $y
     * @param int $width
     * @param int $height
     * @return void
     */
    protected function addQRCodeToImage($image, array $qrCode, int $x, int $y, int $width, int $height): void
    {
        try {
            // For now, just draw a placeholder rectangle for QR code
            // In a production environment, you'd want to convert SVG to image
            $qrColor = imagecolorallocate($image, 0, 0, 0);
            $white = imagecolorallocate($image, 255, 255, 255);
            
            imagefilledrectangle($image, $x, $y, $x + $width, $y + $height, $white);
            imagerectangle($image, $x, $y, $x + $width, $y + $height, $qrColor);
            
            // Add QR label
            $font = $this->getSystemFont();
            if ($font) {
                imagettftext($image, 8, 0, $x + 10, $y + $height/2, $qrColor, $font, 'QR CODE');
            }
        } catch (Exception $e) {
            Log::error('Failed to add QR code to image', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Add badge to image.
     *
     * @param resource|\GdImage $image
     * @param string $text
     * @param int $x
     * @param int $y
     * @param string|null $font
     * @return void
     */
    protected function addBadgeToImage($image, string $text, int $x, int $y, ?string $font): void
    {
        $badgeColor = imagecolorallocate($image, 59, 130, 246);
        $white = imagecolorallocate($image, 255, 255, 255);
        
        // Draw badge background (scaled for 300 DPI)
        imagefilledrectangle($image, $x, $y, $x + 120, $y + 40, $badgeColor);
        
        // Add text
        if ($font) {
            imagettftext($image, 20, 0, $x + 10, $y + 26, $white, $font, $text);
        }
    }

    /**
     * Create gradient background for ID card.
     *
     * @param resource|\GdImage $image
     * @param int $width
     * @param int $height
     * @return void
     */
    protected function createGradientBackground($image, int $width, int $height): void
    {
        // Create blue gradient background
        for ($y = 0; $y < $height; $y++) {
            $ratio = $y / $height;
            
            // Calculate gradient colors from #1e40af to #60a5fa
            $r = intval(30 + ($ratio * (96 - 30)));
            $g = intval(64 + ($ratio * (165 - 64)));
            $b = intval(175 + ($ratio * (250 - 175)));
            
            $color = imagecolorallocate($image, $r, $g, $b);
            imageline($image, 0, $y, $width, $y, $color);
        }
    }

    /**
     * Draw header section with border.
     *
     * @param resource|\GdImage $image
     * @param int $width
     * @param int $height
     * @param int $overlayColor
     * @return void
     */
    protected function drawHeaderWithBorder($image, int $width, int $height, int $overlayColor): void
    {
        // Draw semi-transparent overlay
        $overlay = imagecolorallocatealpha($image, 255, 255, 255, 100); // Semi-transparent white
        imagefilledrectangle($image, 0, 0, $width - 1, $height - 1, $overlay);
        
        // Draw border
        $borderColor = imagecolorallocatealpha($image, 255, 255, 255, 50);
        imageline($image, 0, $height - 1, $width, $height - 1, $borderColor);
    }

    /**
     * Draw Manila logo circle.
     *
     * @param resource|\GdImage $image
     * @param int $x
     * @param int $y
     * @param int $size
     * @return void
     */
    protected function drawManilaLogo($image, int $x, int $y, int $size): void
    {
        // Draw circle background (scaled for 300 DPI)
        $logoColor = imagecolorallocatealpha($image, 255, 255, 255, 100);
        $borderColor = imagecolorallocatealpha($image, 255, 255, 255, 80);
        
        imagefilledellipse($image, $x, $y, $size, $size, $logoColor);
        imageellipse($image, $x, $y, $size, $size, $borderColor);
        imageellipse($image, $x, $y, $size - 8, $size - 8, $borderColor);
        
        // Add star symbol (scaled for 300 DPI)
        $starColor = imagecolorallocate($image, 255, 255, 255);
        $font = $this->getSystemFont();
        if ($font) {
            imagettftext($image, 36, 0, $x - 16, $y + 12, $starColor, $font, '★');
        }
    }

    /**
     * Get monospace font for card numbers.
     *
     * @return string|null
     */
    protected function getMonospaceFont(): ?string
    {
        $fonts = [
            '/System/Library/Fonts/Monaco.ttf', // macOS
            '/System/Library/Fonts/Courier New.ttf', // macOS
            '/usr/share/fonts/truetype/dejavu/DejaVuSansMono.ttf', // Linux
            '/Windows/Fonts/consola.ttf', // Windows
            storage_path('fonts/courier.ttf'), // Custom font
        ];
        
        foreach ($fonts as $font) {
            if (file_exists($font)) {
                return $font;
            }
        }
        
        return null;
    }

    /**
     * Check if Browsershot (Puppeteer) is available.
     *
     * @return bool
     */
    protected function isBrowsershotAvailable(): bool
    {
        try {
            // Check if node is available
            exec('node --version 2>/dev/null', $output, $returnCode);
            if ($returnCode !== 0) {
                return false;
            }

            // Check if puppeteer is installed
            exec('npm list puppeteer 2>/dev/null', $output, $returnCode);
            return $returnCode === 0;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Convert HTML to PNG using Browsershot (Puppeteer).
     *
     * @param string $htmlPath
     * @param string $pngPath
     * @return void
     * @throws Exception
     */
    protected function convertHtmlToPngWithBrowsershot(string $htmlPath, string $pngPath): void
    {
        try {
            // Calculate exact ID card dimensions (3.375" x 2.125" at high DPI)
            $cardWidth = 506;   // 3.375" * 150 DPI
            $cardHeight = 319;  // 2.125" * 150 DPI
            
            Browsershot::html(file_get_contents($htmlPath))
                ->setScreenshotType('png')
                ->windowSize($cardWidth, $cardHeight)  // Exact ID card dimensions
                ->deviceScaleFactor(2)    // High scale for quality
                ->hideBackground()        // Remove any default background
                ->waitUntilNetworkIdle()
                ->timeout(60)
                ->save($pngPath);

            Log::info('Browsershot PNG conversion completed successfully - exact ID card dimensions');
        } catch (Exception $e) {
            Log::error('Browsershot conversion failed', [
                'error' => $e->getMessage(),
                'html_path' => $htmlPath,
                'png_path' => $pngPath
            ]);
            throw $e;
        }
    }
}
