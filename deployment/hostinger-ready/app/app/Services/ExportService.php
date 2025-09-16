<?php

namespace App\Services;

use App\Models\Inhabitant;
use App\Models\Household;
use App\Models\User;
use App\Exports\InhabitantsExport;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;

class ExportService
{
    /**
     * Export inhabitants data in specified format.
     *
     * @param array $filters Export filters
     * @param string $format Export format (excel, csv, pdf)
     * @param array $options Export options
     * @param User $user User performing the export
     * @return array Export result with file path and metadata
     */
    public function exportInhabitants(array $filters = [], string $format = 'excel', array $options = [], User $user = null): array
    {
        try {
            Log::info('Starting inhabitants export', [
                'user_id' => $user?->id,
                'format' => $format,
                'filters' => $filters,
                'options' => $options
            ]);

            // Apply barangay scope for non-admin users
            if ($user && !$user->hasRole(['admin', 'super_admin'])) {
                $filters['barangay_id'] = $user->barangay_id;
            }

            $timestamp = now()->format('Y-m-d_H-i-s');
            $barangayName = $user?->barangay?->name ?? 'All_Barangays';
            $filename = "inhabitants_export_{$barangayName}_{$timestamp}";

            switch ($format) {
                case 'pdf':
                    return $this->exportInhabitantsToPDF($filters, $options, $filename);
                case 'csv':
                    return $this->exportInhabitantsToCSV($filters, $options, $filename);
                case 'excel':
                default:
                    return $this->exportInhabitantsToExcel($filters, $options, $filename);
            }

        } catch (Exception $e) {
            Log::error('Export failed', [
                'user_id' => $user?->id,
                'format' => $format,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw $e;
        }
    }

    /**
     * Export households data in specified format.
     *
     * @param array $filters Export filters
     * @param string $format Export format (excel, csv, pdf)
     * @param array $options Export options
     * @param User $user User performing the export
     * @return array Export result with file path and metadata
     */
    public function exportHouseholds(array $filters = [], string $format = 'excel', array $options = [], User $user = null): array
    {
        try {
            Log::info('Starting households export', [
                'user_id' => $user?->id,
                'format' => $format,
                'filters' => $filters,
                'options' => $options
            ]);

            // Apply barangay scope for non-admin users
            if ($user && !$user->hasRole(['admin', 'super_admin'])) {
                $filters['barangay_id'] = $user->barangay_id;
            }

            $timestamp = now()->format('Y-m-d_H-i-s');
            $barangayName = $user?->barangay?->name ?? 'All_Barangays';
            $filename = "households_export_{$barangayName}_{$timestamp}";

            switch ($format) {
                case 'pdf':
                    return $this->exportHouseholdsToPDF($filters, $options, $filename);
                case 'csv':
                    return $this->exportHouseholdsToCSV($filters, $options, $filename);
                case 'excel':
                default:
                    return $this->exportHouseholdsToExcel($filters, $options, $filename);
            }

        } catch (Exception $e) {
            Log::error('Household export failed', [
                'user_id' => $user?->id,
                'format' => $format,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw $e;
        }
    }

    /**
     * Export inhabitants to Excel format.
     */
    protected function exportInhabitantsToExcel(array $filters, array $options, string $filename): array
    {
        $export = new InhabitantsExport($filters, $options);
        $filePath = "exports/{$filename}.xlsx";
        
        Excel::store($export, $filePath, 'private_documents');

        return [
            'success' => true,
            'file_path' => $filePath,
            'filename' => "{$filename}.xlsx",
            'format' => 'excel',
            'size' => Storage::disk('private_documents')->size($filePath),
            'record_count' => $this->getInhabitantCount($filters),
            'generated_at' => now(),
        ];
    }

    /**
     * Export inhabitants to CSV format.
     */
    protected function exportInhabitantsToCSV(array $filters, array $options, string $filename): array
    {
        $export = new InhabitantsExport($filters, $options);
        $filePath = "exports/{$filename}.csv";
        
        Excel::store($export, $filePath, 'private_documents', \Maatwebsite\Excel\Excel::CSV);

        return [
            'success' => true,
            'file_path' => $filePath,
            'filename' => "{$filename}.csv",
            'format' => 'csv',
            'size' => Storage::disk('private_documents')->size($filePath),
            'record_count' => $this->getInhabitantCount($filters),
            'generated_at' => now(),
        ];
    }

    /**
     * Export inhabitants to PDF format.
     */
    protected function exportInhabitantsToPDF(array $filters, array $options, string $filename): array
    {
        $inhabitants = $this->getInhabitantsQuery($filters)->get();
        
        $data = [
            'inhabitants' => $inhabitants,
            'filters' => $filters,
            'options' => $options,
            'generated_at' => now(),
            'total_count' => $inhabitants->count(),
            'report_title' => $options['title'] ?? 'Inhabitants Report',
        ];

        $pdf = Pdf::loadView('exports.inhabitants-pdf', $data);
        $pdf->setPaper('A4', 'landscape');

        $filePath = "exports/{$filename}.pdf";
        Storage::disk('private_documents')->put($filePath, $pdf->output());

        return [
            'success' => true,
            'file_path' => $filePath,
            'filename' => "{$filename}.pdf",
            'format' => 'pdf',
            'size' => Storage::disk('private_documents')->size($filePath),
            'record_count' => $inhabitants->count(),
            'generated_at' => now(),
        ];
    }

    /**
     * Export households to Excel format.
     */
    protected function exportHouseholdsToExcel(array $filters, array $options, string $filename): array
    {
        $households = $this->getHouseholdsQuery($filters)->get();
        
        $exportData = $households->map(function ($household) {
            return [
                'household_id' => $household->id,
                'household_number' => $household->household_number,
                'head_name' => $household->head?->full_name ?? 'No Head Assigned',
                'address' => $household->address,
                'zone' => $household->zone,
                'barangay' => $household->barangay?->name,
                'household_type' => ucfirst($household->household_type),
                'structure_type' => ucfirst($household->structure_type),
                'total_members' => $household->members_count,
                'adults' => $household->members()->whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) >= 18')->count(),
                'children' => $household->members()->whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) < 18')->count(),
                'senior_citizens' => $household->members()->where('is_senior', true)->count(),
                'pwd_members' => $household->members()->where('is_pwd', true)->count(),
                '4ps_members' => $household->members()->where('is_4ps', true)->count(),
                'monthly_income' => $household->monthly_income,
                'income_source' => $household->income_source,
                'electricity' => $household->has_electricity ? 'Yes' : 'No',
                'water_source' => ucfirst($household->water_source),
                'toilet_type' => ucfirst($household->toilet_type),
                'created_at' => $household->created_at->format('Y-m-d H:i:s'),
            ];
        });

        $filePath = "exports/{$filename}.xlsx";
        
        // Create Excel file manually for custom formatting
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Set headers
        $headers = array_keys($exportData->first());
        $sheet->fromArray($headers, null, 'A1');
        
        // Set data
        $sheet->fromArray($exportData->toArray(), null, 'A2');
        
        // Auto-size columns
        foreach (range('A', $sheet->getHighestColumn()) as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        
        // Style header row
        $sheet->getStyle('A1:' . $sheet->getHighestColumn() . '1')->applyFromArray([
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E8F4FD']
            ]
        ]);

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save(Storage::disk('private_documents')->path($filePath));

        return [
            'success' => true,
            'file_path' => $filePath,
            'filename' => "{$filename}.xlsx",
            'format' => 'excel',
            'size' => Storage::disk('private_documents')->size($filePath),
            'record_count' => $households->count(),
            'generated_at' => now(),
        ];
    }

    /**
     * Export households to CSV format.
     */
    protected function exportHouseholdsToCSV(array $filters, array $options, string $filename): array
    {
        $households = $this->getHouseholdsQuery($filters)->get();
        
        $csvData = [];
        $csvData[] = [
            'Household ID', 'Household Number', 'Head Name', 'Address', 'Zone', 'Barangay',
            'Household Type', 'Structure Type', 'Total Members', 'Adults', 'Children',
            'Senior Citizens', 'PWD Members', '4Ps Members', 'Monthly Income', 'Income Source',
            'Electricity', 'Water Source', 'Toilet Type', 'Created At'
        ];

        foreach ($households as $household) {
            $csvData[] = [
                $household->id,
                $household->household_number,
                $household->head?->full_name ?? 'No Head Assigned',
                $household->address,
                $household->zone,
                $household->barangay?->name,
                ucfirst($household->household_type),
                ucfirst($household->structure_type),
                $household->members_count,
                $household->members()->whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) >= 18')->count(),
                $household->members()->whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) < 18')->count(),
                $household->members()->where('is_senior', true)->count(),
                $household->members()->where('is_pwd', true)->count(),
                $household->members()->where('is_4ps', true)->count(),
                $household->monthly_income,
                $household->income_source,
                $household->has_electricity ? 'Yes' : 'No',
                ucfirst($household->water_source),
                ucfirst($household->toilet_type),
                $household->created_at->format('Y-m-d H:i:s'),
            ];
        }

        $filePath = "exports/{$filename}.csv";
        $csvContent = '';
        
        foreach ($csvData as $row) {
            $csvContent .= '"' . implode('","', $row) . '"' . "\n";
        }

        Storage::disk('private_documents')->put($filePath, $csvContent);

        return [
            'success' => true,
            'file_path' => $filePath,
            'filename' => "{$filename}.csv",
            'format' => 'csv',
            'size' => Storage::disk('private_documents')->size($filePath),
            'record_count' => $households->count(),
            'generated_at' => now(),
        ];
    }

    /**
     * Export households to PDF format.
     */
    protected function exportHouseholdsToPDF(array $filters, array $options, string $filename): array
    {
        $households = $this->getHouseholdsQuery($filters)->with(['head', 'members', 'barangay'])->get();
        
        $data = [
            'households' => $households,
            'filters' => $filters,
            'options' => $options,
            'generated_at' => now(),
            'total_count' => $households->count(),
            'report_title' => $options['title'] ?? 'Households Report',
        ];

        $pdf = Pdf::loadView('exports.households-pdf', $data);
        $pdf->setPaper('A4', 'landscape');

        $filePath = "exports/{$filename}.pdf";
        Storage::disk('private_documents')->put($filePath, $pdf->output());

        return [
            'success' => true,
            'file_path' => $filePath,
            'filename' => "{$filename}.pdf",
            'format' => 'pdf',
            'size' => Storage::disk('private_documents')->size($filePath),
            'record_count' => $households->count(),
            'generated_at' => now(),
        ];
    }

    /**
     * Generate individual resident profile PDF.
     */
    public function exportResidentProfile(Inhabitant $inhabitant, array $options = []): array
    {
        $data = [
            'inhabitant' => $inhabitant->load(['barangay', 'households', 'programBeneficiaries.program']),
            'options' => $options,
            'generated_at' => now(),
            'qr_code' => $this->generateQRCode($inhabitant),
        ];

        $pdf = Pdf::loadView('exports.resident-profile-pdf', $data);
        $pdf->setPaper('A4', 'portrait');

        $filename = "resident_profile_{$inhabitant->id}_{$inhabitant->last_name}_{now()->format('Y-m-d_H-i-s')}";
        $filePath = "exports/{$filename}.pdf";
        
        Storage::disk('private_documents')->put($filePath, $pdf->output());

        return [
            'success' => true,
            'file_path' => $filePath,
            'filename' => "{$filename}.pdf",
            'format' => 'pdf',
            'size' => Storage::disk('private_documents')->size($filePath),
            'generated_at' => now(),
        ];
    }

    /**
     * Generate household summary card PDF.
     */
    public function exportHouseholdCard(Household $household, array $options = []): array
    {
        $data = [
            'household' => $household->load(['head', 'members', 'barangay']),
            'options' => $options,
            'generated_at' => now(),
        ];

        $pdf = Pdf::loadView('exports.household-card-pdf', $data);
        $pdf->setPaper('A4', 'portrait');

        $filename = "household_card_{$household->id}_{$household->household_number}_{now()->format('Y-m-d_H-i-s')}";
        $filePath = "exports/{$filename}.pdf";
        
        Storage::disk('private_documents')->put($filePath, $pdf->output());

        return [
            'success' => true,
            'file_path' => $filePath,
            'filename' => "{$filename}.pdf",
            'format' => 'pdf',
            'size' => Storage::disk('private_documents')->size($filePath),
            'generated_at' => now(),
        ];
    }

    /**
     * Get filtered inhabitants query.
     */
    protected function getInhabitantsQuery(array $filters)
    {
        $query = Inhabitant::with(['barangay']);

        // Apply filters (reuse existing filter logic from InhabitantsExport)
        if (isset($filters['barangay_id']) && $filters['barangay_id']) {
            $query->where('barangay_id', $filters['barangay_id']);
        }

        if (isset($filters['status']) && $filters['status']) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['gender']) && $filters['gender']) {
            $query->where('gender', $filters['gender']);
        }

        if (isset($filters['zone']) && $filters['zone']) {
            $query->where('zone', $filters['zone']);
        }

        if (isset($filters['age_min']) && $filters['age_min']) {
            $query->whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) >= ?', [$filters['age_min']]);
        }

        if (isset($filters['age_max']) && $filters['age_max']) {
            $query->whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) <= ?', [$filters['age_max']]);
        }

        if (isset($filters['senior']) && $filters['senior']) {
            $query->where('is_senior', true);
        }

        if (isset($filters['4ps']) && $filters['4ps']) {
            $query->where('is_4ps', true);
        }

        if (isset($filters['pwd']) && $filters['pwd']) {
            $query->where('is_pwd', true);
        }

        if (isset($filters['search']) && $filters['search']) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('middle_name', 'like', "%{$search}%")
                  ->orWhereRaw("CONCAT(first_name, ' ', last_name) like ?", ["%{$search}%"]);
            });
        }

        return $query;
    }

    /**
     * Get filtered households query.
     */
    protected function getHouseholdsQuery(array $filters)
    {
        $query = Household::with(['head', 'barangay'])->withCount('members');

        // Apply filters
        if (isset($filters['barangay_id']) && $filters['barangay_id']) {
            $query->where('barangay_id', $filters['barangay_id']);
        }

        if (isset($filters['zone']) && $filters['zone']) {
            $query->where('zone', $filters['zone']);
        }

        if (isset($filters['household_type']) && $filters['household_type']) {
            $query->where('household_type', $filters['household_type']);
        }

        if (isset($filters['structure_type']) && $filters['structure_type']) {
            $query->where('structure_type', $filters['structure_type']);
        }

        if (isset($filters['has_electricity']) && $filters['has_electricity'] !== '') {
            $query->where('has_electricity', (bool) $filters['has_electricity']);
        }

        if (isset($filters['water_source']) && $filters['water_source']) {
            $query->where('water_source', $filters['water_source']);
        }

        return $query;
    }

    /**
     * Get inhabitant count with filters.
     */
    protected function getInhabitantCount(array $filters): int
    {
        return $this->getInhabitantsQuery($filters)->count();
    }

    /**
     * Generate QR code for resident (placeholder for now).
     */
    protected function generateQRCode(Inhabitant $inhabitant): string
    {
        // TODO: Integrate with QRCodeService when implemented
        return "QR_{$inhabitant->id}";
    }

    /**
     * Clean up old export files.
     */
    public function cleanupOldExports(int $daysToKeep = 7): array
    {
        $cutoffDate = Carbon::now()->subDays($daysToKeep);
        $exportDirectory = 'exports';
        
        $files = Storage::disk('private_documents')->files($exportDirectory);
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

        Log::info('Export cleanup completed', [
            'deleted_count' => $deletedCount,
            'deleted_size' => $deletedSize,
            'cutoff_date' => $cutoffDate->toISOString(),
        ]);

        return [
            'deleted_count' => $deletedCount,
            'deleted_size' => $deletedSize,
            'cutoff_date' => $cutoffDate,
        ];
    }
}
