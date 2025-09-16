<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class CustomReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $reportData;

    public function __construct($reportData)
    {
        $this->reportData = $reportData;
    }

    /**
     * Return the collection of data to export.
     */
    public function collection()
    {
        return collect($this->reportData['results']);
    }

    /**
     * Return the headings for the export.
     */
    public function headings(): array
    {
        $headings = [];
        
        foreach ($this->reportData['fields'] as $field) {
            $headings[] = $this->reportData['field_labels'][$field] ?? $field;
        }
        
        return $headings;
    }

    /**
     * Map each row of data.
     */
    public function map($row): array
    {
        $mappedRow = [];
        
        foreach ($this->reportData['fields'] as $field) {
            $value = $row->{$field} ?? '';
            
            // Format specific field types
            $mappedRow[] = $this->formatValue($field, $value);
        }
        
        return $mappedRow;
    }

    /**
     * Format values based on field type.
     */
    private function formatValue($field, $value)
    {
        // Handle boolean fields
        if (in_array($field, ['is_pwd', 'is_senior', 'is_4ps', 'is_ip', 'is_solo_parent', 'registered_voter', 'resident_voter'])) {
            return $value ? 'Yes' : 'No';
        }
        
        // Handle date fields
        if (in_array($field, ['birth_date', 'created_at', 'updated_at'])) {
            return $value ? \Carbon\Carbon::parse($value)->format('Y-m-d') : '';
        }
        
        // Handle numeric fields
        if (in_array($field, ['monthly_income', 'household_income'])) {
            return $value ? number_format($value, 2) : '';
        }
        
        return $value;
    }

    /**
     * Apply styles to the worksheet.
     */
    public function styles(Worksheet $sheet)
    {
        $highestColumn = $sheet->getHighestColumn();
        $highestRow = $sheet->getHighestRow();
        
        // Style the header row
        $sheet->getStyle('A1:' . $highestColumn . '1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1E40AF'],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);
        
        // Style the data rows
        if ($highestRow > 1) {
            $sheet->getStyle('A2:' . $highestColumn . $highestRow)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'CCCCCC'],
                    ],
                ],
            ]);
        }
        
        // Auto-size columns
        foreach (range('A', $highestColumn) as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        
        return $sheet;
    }

    /**
     * Return the title for the worksheet.
     */
    public function title(): string
    {
        return 'Custom Report';
    }
}
