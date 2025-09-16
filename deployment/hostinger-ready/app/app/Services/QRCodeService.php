<?php

namespace App\Services;

use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class QRCodeService
{
    /**
     * Generate QR code for an inhabitant or data.
     *
     * @param string $data The data to encode in QR code
     * @param string|null $label Optional label for the QR code
     * @param string $format Output format (svg, png, eps, pdf)
     * @param int $size Size in pixels (for raster formats)
     * @return string Generated QR code content
     */
    public function generateQRCode(
        string $data, 
        ?string $label = null, 
        string $format = 'svg', 
        int $size = 200
    ): string {
        $qrCode = QrCode::size($size)
            ->margin(1)
            ->errorCorrection('M'); // Medium error correction
        
        // Note: Label functionality is not available in this version of simple-qrcode
        // Labels will need to be added separately in the UI if needed

        // Set format and generate
        return match (strtolower($format)) {
            'png' => $qrCode->format('png')->generate($data),
            'eps' => $qrCode->format('eps')->generate($data),
            'pdf' => $qrCode->format('pdf')->generate($data),
            default => $qrCode->format('svg')->generate($data),
        };
    }

    /**
     * Generate QR code for inhabitant profile.
     *
     * @param object $inhabitant Inhabitant model instance
     * @param string $format Output format
     * @param int $size Size in pixels
     * @return string Generated QR code content
     */
    public function generateInhabitantQRCode(
        object $inhabitant, 
        string $format = 'svg', 
        int $size = 200
    ): string {
        $data = $this->buildInhabitantQRData($inhabitant);
        $label = "ID: {$inhabitant->first_name} {$inhabitant->last_name}";
        
        return $this->generateQRCode($data, $label, $format, $size);
    }

    /**
     * Generate QR code with verification URL.
     *
     * @param string $url The verification URL
     * @param string|null $label Optional label
     * @param string $format Output format
     * @param int $size Size in pixels
     * @return string Generated QR code content
     */
    public function generateVerificationQRCode(
        string $url, 
        ?string $label = null, 
        string $format = 'svg', 
        int $size = 200
    ): string {
        return $this->generateQRCode($url, $label, $format, $size);
    }

    /**
     * Generate QR code and save to storage.
     *
     * @param string $data The data to encode
     * @param string $filename Filename without extension
     * @param string $disk Storage disk
     * @param string $format File format
     * @param int $size Size in pixels
     * @return string Path to saved file
     */
    public function generateAndSaveQRCode(
        string $data,
        string $filename,
        string $disk = 'public',
        string $format = 'png',
        int $size = 200
    ): string {
        $qrCode = $this->generateQRCode($data, null, $format, $size);
        $path = "qr-codes/{$filename}.{$format}";
        
        Storage::disk($disk)->put($path, $qrCode);
        
        return $path;
    }

    /**
     * Generate batch QR codes for multiple inhabitants.
     *
     * @param array $inhabitants Array of inhabitant objects
     * @param string $format Output format
     * @param int $size Size in pixels
     * @return array Array of QR codes with inhabitant IDs as keys
     */
    public function generateBatchQRCodes(
        array $inhabitants, 
        string $format = 'svg', 
        int $size = 200
    ): array {
        $qrCodes = [];
        
        foreach ($inhabitants as $inhabitant) {
            $qrCodes[$inhabitant->id] = $this->generateInhabitantQRCode(
                $inhabitant, 
                $format, 
                $size
            );
        }
        
        return $qrCodes;
    }

    /**
     * Generate QR code for household.
     *
     * @param object $household Household model instance
     * @param string $format Output format
     * @param int $size Size in pixels
     * @return string Generated QR code content
     */
    public function generateHouseholdQRCode(
        object $household, 
        string $format = 'svg', 
        int $size = 200
    ): string {
        $data = $this->buildHouseholdQRData($household);
        $label = "Household ID: {$household->household_id}";
        
        return $this->generateQRCode($data, $label, $format, $size);
    }

    /**
     * Generate QR code with contact information (vCard format).
     *
     * @param object $inhabitant Inhabitant model instance
     * @param string $format Output format
     * @param int $size Size in pixels
     * @return string Generated QR code content
     */
    public function generateContactQRCode(
        object $inhabitant, 
        string $format = 'svg', 
        int $size = 200
    ): string {
        $vCard = $this->buildVCardData($inhabitant);
        $label = "Contact: {$inhabitant->first_name} {$inhabitant->last_name}";
        
        return $this->generateQRCode($vCard, $label, $format, $size);
    }

    /**
     * Build inhabitant data for QR code.
     *
     * @param object $inhabitant Inhabitant model instance
     * @return string JSON encoded inhabitant data
     */
    protected function buildInhabitantQRData(object $inhabitant): string
    {
        $data = [
            'type' => 'inhabitant',
            'id' => $inhabitant->id,
            'name' => $inhabitant->full_name,
            'birth_date' => $inhabitant->birth_date?->format('Y-m-d'),
            'gender' => $inhabitant->gender,
            'barangay' => $inhabitant->barangay?->name,
            'address' => $inhabitant->address,
            'verification_url' => route('inhabitants.show', $inhabitant),
            'generated_at' => now()->toISOString(),
        ];

        // Add ID information if available
        if ($inhabitant->id_type && $inhabitant->id_number) {
            $data['id_type'] = $inhabitant->id_type;
            $data['id_number'] = $inhabitant->id_number;
        }

        // Add contact information if available
        if ($inhabitant->mobile) {
            $data['mobile'] = $inhabitant->formatted_mobile;
        }

        return json_encode($data, JSON_UNESCAPED_SLASHES);
    }

    /**
     * Build household data for QR code.
     *
     * @param object $household Household model instance
     * @return string JSON encoded household data
     */
    protected function buildHouseholdQRData(object $household): string
    {
        $data = [
            'type' => 'household',
            'id' => $household->id,
            'household_id' => $household->household_id,
            'address' => $household->address,
            'zone' => $household->zone,
            'barangay' => $household->barangay?->name,
            'member_count' => $household->member_count,
            'head_name' => $household->head?->full_name,
            'verification_url' => route('households.show', $household),
            'generated_at' => now()->toISOString(),
        ];

        return json_encode($data, JSON_UNESCAPED_SLASHES);
    }

    /**
     * Build vCard data for contact QR code.
     *
     * @param object $inhabitant Inhabitant model instance
     * @return string vCard formatted data
     */
    protected function buildVCardData(object $inhabitant): string
    {
        $vCard = "BEGIN:VCARD\n";
        $vCard .= "VERSION:3.0\n";
        $vCard .= "FN:{$inhabitant->full_name}\n";
        $vCard .= "N:{$inhabitant->last_name};{$inhabitant->first_name};{$inhabitant->middle_name};;\n";
        
        if ($inhabitant->mobile) {
            $vCard .= "TEL;TYPE=CELL:{$inhabitant->formatted_mobile}\n";
        }
        
        if ($inhabitant->email) {
            $vCard .= "EMAIL:{$inhabitant->email}\n";
        }
        
        if ($inhabitant->address) {
            $address = $inhabitant->address;
            if ($inhabitant->zone) {
                $address .= ", Zone {$inhabitant->zone}";
            }
            if ($inhabitant->barangay) {
                $address .= ", Barangay {$inhabitant->barangay->name}";
            }
            $vCard .= "ADR:;;{$address};;;;\n";
        }
        
        if ($inhabitant->occupation) {
            $vCard .= "TITLE:{$inhabitant->occupation}\n";
        }
        
        $vCard .= "NOTE:Barangay Management Information System - Resident Profile\n";
        $vCard .= "URL:" . route('inhabitants.show', $inhabitant) . "\n";
        $vCard .= "END:VCARD\n";
        
        return $vCard;
    }

    /**
     * Validate QR code data.
     *
     * @param string $data QR code data to validate
     * @return array Validation result with 'valid' boolean and 'data' array
     */
    public function validateQRCodeData(string $data): array
    {
        try {
            // Try to decode as JSON first
            $decoded = json_decode($data, true);
            
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                // Validate required fields for inhabitant QR code
                if (isset($decoded['type']) && $decoded['type'] === 'inhabitant') {
                    $required = ['id', 'name', 'verification_url'];
                    foreach ($required as $field) {
                        if (!isset($decoded[$field])) {
                            return ['valid' => false, 'error' => "Missing required field: {$field}"];
                        }
                    }
                    return ['valid' => true, 'data' => $decoded, 'type' => 'inhabitant'];
                }
                
                // Validate required fields for household QR code
                if (isset($decoded['type']) && $decoded['type'] === 'household') {
                    $required = ['id', 'household_id', 'verification_url'];
                    foreach ($required as $field) {
                        if (!isset($decoded[$field])) {
                            return ['valid' => false, 'error' => "Missing required field: {$field}"];
                        }
                    }
                    return ['valid' => true, 'data' => $decoded, 'type' => 'household'];
                }
            }
            
            // Check if it's a vCard
            if (str_starts_with($data, 'BEGIN:VCARD')) {
                return ['valid' => true, 'data' => $data, 'type' => 'vcard'];
            }
            
            // Check if it's a URL
            if (filter_var($data, FILTER_VALIDATE_URL)) {
                return ['valid' => true, 'data' => $data, 'type' => 'url'];
            }
            
            // Generic data
            return ['valid' => true, 'data' => $data, 'type' => 'text'];
            
        } catch (\Exception $e) {
            return ['valid' => false, 'error' => 'Invalid QR code data: ' . $e->getMessage()];
        }
    }

    /**
     * Get QR code image dimensions.
     *
     * @param int $size Base size
     * @param bool $hasLabel Whether QR code has a label
     * @return array Width and height
     */
    public function getQRCodeDimensions(int $size, bool $hasLabel = false): array
    {
        $width = $size;
        $height = $size;
        
        if ($hasLabel) {
            $height += 30; // Add space for label
        }
        
        return ['width' => $width, 'height' => $height];
    }

    /**
     * Generate QR code with custom styling.
     *
     * @param string $data Data to encode
     * @param array $options Styling options
     * @return string Generated QR code content
     */
    public function generateStyledQRCode(string $data, array $options = []): string
    {
        $qrCode = QrCode::size($options['size'] ?? 200)
            ->margin($options['margin'] ?? 1)
            ->errorCorrection($options['error_correction'] ?? 'M');

        // Set colors if provided
        if (isset($options['foreground_color'])) {
            $qrCode->color($options['foreground_color']['r'], $options['foreground_color']['g'], $options['foreground_color']['b']);
        }

        if (isset($options['background_color'])) {
            $qrCode->backgroundColor($options['background_color']['r'], $options['background_color']['g'], $options['background_color']['b']);
        }

        // Add logo if provided
        if (isset($options['logo_path'])) {
            $qrCode->merge($options['logo_path'], 0.3, true);
        }

        // Note: Label functionality is not available in this version of simple-qrcode
        // Labels will need to be added separately in the UI if needed

        return $qrCode->format($options['format'] ?? 'svg')->generate($data);
    }
}
