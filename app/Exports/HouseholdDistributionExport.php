<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Illuminate\Support\Collection;

class HouseholdDistributionExport implements WithMultipleSheets
{
    private array $distributionData;
    private array $filters;

    public function __construct(array $distributionData, array $filters)
    {
        $this->distributionData = $distributionData;
        $this->filters = $filters;
    }

    public function sheets(): array
    {
        return [
            'Summary' => new HouseholdSummarySheet($this->distributionData, $this->filters),
            'Household Types' => new HouseholdTypesSheet($this->distributionData['household_types']),
            'Income Brackets' => new IncomeBracketsSheet($this->distributionData['income_brackets']),
            'Housing Tenure' => new HousingTenureSheet($this->distributionData['housing_tenure']),
            'Zone Distribution' => new HouseholdZoneSheet($this->distributionData['zone_distribution']),
            'Member Size' => new MemberSizeSheet($this->distributionData['member_size_distribution']),
            'Utilities' => new UtilitiesSheet($this->distributionData['utility_analysis']),
        ];
    }
}

class HouseholdSummarySheet implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    private array $distributionData;
    private array $filters;

    public function __construct(array $distributionData, array $filters)
    {
        $this->distributionData = $distributionData;
        $this->filters = $filters;
    }

    public function collection()
    {
        $data = [
            ['Metric', 'Value'],
            ['Total Households', $this->distributionData['total_households']],
            ['Total Population', $this->distributionData['summary_stats']['total_population']],
            ['Average Household Size', $this->distributionData['summary_stats']['average_household_size']],
            ['Min Household Size', $this->distributionData['summary_stats']['min_household_size']],
            ['Max Household Size', $this->distributionData['summary_stats']['max_household_size']],
            ['', ''],
            ['GEOGRAPHIC DATA', ''],
            ['Households with Coordinates', $this->distributionData['geographic_stats']['with_coordinates']],
            ['Households without Coordinates', $this->distributionData['geographic_stats']['without_coordinates']],
            ['Coordinates Coverage', $this->distributionData['geographic_stats']['coordinates_percentage'] . '%'],
            ['', ''],
            ['REPORT INFORMATION', ''],
            ['Generated On', $this->distributionData['generated_at']->format('F j, Y g:i A')],
            ['Scope', $this->distributionData['scope']],
        ];

        return collect($data);
    }

    public function headings(): array
    {
        return [
            'Household Distribution Report',
            'Manila City Government - BMIS',
            ''
        ];
    }

    public function title(): string
    {
        return 'Household Summary';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 16]],
            2 => ['font' => ['bold' => true, 'size' => 12]],
            4 => ['font' => ['bold' => true]],
            8 => ['font' => ['bold' => true, 'color' => ['rgb' => '1E40AF']]],
            12 => ['font' => ['bold' => true, 'color' => ['rgb' => '1E40AF']]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 25,
            'B' => 20,
        ];
    }
}

class HouseholdTypesSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data)->map(function ($item) {
            return [
                $item['type_display'],
                $item['count'],
                $this->getPercentage($item['count'])
            ];
        });
    }

    public function headings(): array
    {
        return ['Household Type', 'Count', 'Percentage'];
    }

    public function title(): string
    {
        return 'Household Types';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 25,
            'B' => 15,
            'C' => 15,
        ];
    }

    private function getPercentage($value): string
    {
        $total = collect($this->data)->sum('count');
        if ($total == 0) return '0%';
        return round(($value / $total) * 100, 1) . '%';
    }
}

class IncomeBracketsSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data)->map(function ($item) {
            return [
                $item['bracket_display'],
                $item['count'],
                $this->getPercentage($item['count'])
            ];
        });
    }

    public function headings(): array
    {
        return ['Income Bracket', 'Count', 'Percentage'];
    }

    public function title(): string
    {
        return 'Income Brackets';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 25,
            'B' => 15,
            'C' => 15,
        ];
    }

    private function getPercentage($value): string
    {
        $total = collect($this->data)->sum('count');
        if ($total == 0) return '0%';
        return round(($value / $total) * 100, 1) . '%';
    }
}

class HousingTenureSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data)->map(function ($item) {
            return [
                $item['tenure_display'],
                $item['count'],
                $this->getPercentage($item['count'])
            ];
        });
    }

    public function headings(): array
    {
        return ['Housing Tenure', 'Count', 'Percentage'];
    }

    public function title(): string
    {
        return 'Housing Tenure';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 25,
            'B' => 15,
            'C' => 15,
        ];
    }

    private function getPercentage($value): string
    {
        $total = collect($this->data)->sum('count');
        if ($total == 0) return '0%';
        return round(($value / $total) * 100, 1) . '%';
    }
}

class HouseholdZoneSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data)->map(function ($item) {
            return [
                'Zone ' . $item['zone'],
                $item['count'],
                $this->getPercentage($item['count'])
            ];
        });
    }

    public function headings(): array
    {
        return ['Zone', 'Households', 'Percentage'];
    }

    public function title(): string
    {
        return 'Zone Distribution';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 15,
            'B' => 15,
            'C' => 15,
        ];
    }

    private function getPercentage($value): string
    {
        $total = collect($this->data)->sum('count');
        if ($total == 0) return '0%';
        return round(($value / $total) * 100, 1) . '%';
    }
}

class MemberSizeSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data)->map(function ($item) {
            return [
                $item['size_group'],
                $item['count'],
                round($item['avg_size'], 2),
                $this->getPercentage($item['count'])
            ];
        });
    }

    public function headings(): array
    {
        return ['Size Group', 'Households', 'Avg Size', 'Percentage'];
    }

    public function title(): string
    {
        return 'Member Size Distribution';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20,
            'B' => 15,
            'C' => 15,
            'D' => 15,
        ];
    }

    private function getPercentage($value): string
    {
        $total = collect($this->data)->sum('count');
        if ($total == 0) return '0%';
        return round(($value / $total) * 100, 1) . '%';
    }
}

class UtilitiesSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        $rows = [
            ['WATER SOURCES', '', ''],
        ];
        
        foreach ($this->data['water_sources'] as $item) {
            $rows[] = [ucwords(str_replace('_', ' ', $item['water_source'])), $item['count'], ''];
        }
        
        $rows[] = ['', '', ''];
        $rows[] = ['ELECTRICITY SOURCES', '', ''];
        
        foreach ($this->data['electricity_sources'] as $item) {
            $rows[] = [ucwords(str_replace('_', ' ', $item['electricity_source'])), $item['count'], ''];
        }
        
        $rows[] = ['', '', ''];
        $rows[] = ['SANITATION TYPES', '', ''];
        
        foreach ($this->data['sanitation_types'] as $item) {
            $rows[] = [ucwords(str_replace('_', ' ', $item['sanitation_type'])), $item['count'], ''];
        }
        
        return collect($rows);
    }

    public function headings(): array
    {
        return ['Utility Type', 'Households', 'Notes'];
    }

    public function title(): string
    {
        return 'Utilities Analysis';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            2 => ['font' => ['bold' => true, 'color' => ['rgb' => '1E40AF']]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 25,
            'B' => 15,
            'C' => 20,
        ];
    }
}
