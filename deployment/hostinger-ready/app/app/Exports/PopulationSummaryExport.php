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

class PopulationSummaryExport implements WithMultipleSheets
{
    private array $summaryData;
    private array $filters;

    public function __construct(array $summaryData, array $filters)
    {
        $this->summaryData = $summaryData;
        $this->filters = $filters;
    }

    public function sheets(): array
    {
        return [
            'Summary' => new PopulationSummarySheet($this->summaryData, $this->filters),
            'Age Groups' => new AgeGroupSheet($this->summaryData['age_groups']),
            'Gender Distribution' => new GenderSheet($this->summaryData['gender']),
            'Zones' => new ZoneSheet($this->summaryData['zones']),
            'Ethnicity' => new EthnicitySheet($this->summaryData['ethnicity']),
            'Religion' => new ReligionSheet($this->summaryData['religion']),
            'Education' => new EducationSheet($this->summaryData['education']),
            'Occupation' => new OccupationSheet($this->summaryData['occupation']),
        ];
    }
}

class PopulationSummarySheet implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    private array $summaryData;
    private array $filters;

    public function __construct(array $summaryData, array $filters)
    {
        $this->summaryData = $summaryData;
        $this->filters = $filters;
    }

    public function collection()
    {
        $data = [
            ['Metric', 'Value', 'Percentage'],
            ['Total Population', $this->summaryData['total_population'], '100%'],
            ['', '', ''],
            ['SPECIAL CATEGORIES', '', ''],
            ['4Ps Beneficiaries', $this->summaryData['special_categories']['fourps'], $this->getPercentage($this->summaryData['special_categories']['fourps'])],
            ['Senior Citizens', $this->summaryData['special_categories']['senior_citizens'], $this->getPercentage($this->summaryData['special_categories']['senior_citizens'])],
            ['Persons with Disabilities', $this->summaryData['special_categories']['pwd'], $this->getPercentage($this->summaryData['special_categories']['pwd'])],
            ['Indigenous People', $this->summaryData['special_categories']['indigenous_people'], $this->getPercentage($this->summaryData['special_categories']['indigenous_people'])],
            ['Registered Voters', $this->summaryData['special_categories']['registered_voters'], $this->getPercentage($this->summaryData['special_categories']['registered_voters'])],
            ['', '', ''],
            ['HOUSEHOLD STATISTICS', '', ''],
            ['Total Households', $this->summaryData['household_stats']['total_households'], ''],
            ['Average Household Size', $this->summaryData['household_stats']['average_household_size'], ''],
            ['', '', ''],
            ['REPORT INFORMATION', '', ''],
            ['Generated On', $this->summaryData['generated_at']->format('F j, Y g:i A'), ''],
            ['Scope', $this->summaryData['scope'], ''],
        ];

        return collect($data);
    }

    public function headings(): array
    {
        return [
            'Barangay Population Summary Report',
            'Manila City Government - BMIS',
            ''
        ];
    }

    public function title(): string
    {
        return 'Population Summary';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 16]],
            2 => ['font' => ['bold' => true, 'size' => 12]],
            4 => ['font' => ['bold' => true, 'color' => ['rgb' => '1E40AF']]],
            5 => ['font' => ['bold' => true]],
            11 => ['font' => ['bold' => true, 'color' => ['rgb' => '1E40AF']]],
            15 => ['font' => ['bold' => true, 'color' => ['rgb' => '1E40AF']]],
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
        if ($this->summaryData['total_population'] == 0) return '0%';
        return round(($value / $this->summaryData['total_population']) * 100, 1) . '%';
    }
}

class AgeGroupSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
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
                $item['age_group'],
                $item['count'],
                $this->getPercentage($item['count'])
            ];
        });
    }

    public function headings(): array
    {
        return ['Age Group', 'Population', 'Percentage'];
    }

    public function title(): string
    {
        return 'Age Groups';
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
        ];
    }

    private function getPercentage($value): string
    {
        $total = collect($this->data)->sum('count');
        if ($total == 0) return '0%';
        return round(($value / $total) * 100, 1) . '%';
    }
}

class GenderSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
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
                $item['gender'],
                $item['count'],
                $this->getPercentage($item['count'])
            ];
        });
    }

    public function headings(): array
    {
        return ['Gender', 'Population', 'Percentage'];
    }

    public function title(): string
    {
        return 'Gender Distribution';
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

class ZoneSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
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
                $item['zone'],
                $item['count'],
                $this->getPercentage($item['count'])
            ];
        });
    }

    public function headings(): array
    {
        return ['Zone', 'Population', 'Percentage'];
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

class EthnicitySheet implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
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
                $item['ethnicity'],
                $item['count'],
                $this->getPercentage($item['count'])
            ];
        });
    }

    public function headings(): array
    {
        return ['Ethnicity', 'Population', 'Percentage'];
    }

    public function title(): string
    {
        return 'Ethnicity Distribution';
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
        ];
    }

    private function getPercentage($value): string
    {
        $total = collect($this->data)->sum('count');
        if ($total == 0) return '0%';
        return round(($value / $total) * 100, 1) . '%';
    }
}

class ReligionSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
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
                $item['religion'],
                $item['count'],
                $this->getPercentage($item['count'])
            ];
        });
    }

    public function headings(): array
    {
        return ['Religion', 'Population', 'Percentage'];
    }

    public function title(): string
    {
        return 'Religion Distribution';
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
        ];
    }

    private function getPercentage($value): string
    {
        $total = collect($this->data)->sum('count');
        if ($total == 0) return '0%';
        return round(($value / $total) * 100, 1) . '%';
    }
}

class EducationSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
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
                $item['education'],
                $item['count'],
                $this->getPercentage($item['count'])
            ];
        });
    }

    public function headings(): array
    {
        return ['Education Level', 'Population', 'Percentage'];
    }

    public function title(): string
    {
        return 'Education Distribution';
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

class OccupationSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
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
                $item['occupation'],
                $item['count'],
                $this->getPercentage($item['count'])
            ];
        });
    }

    public function headings(): array
    {
        return ['Occupation', 'Population', 'Percentage'];
    }

    public function title(): string
    {
        return 'Occupation Distribution';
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
