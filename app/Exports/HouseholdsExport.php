<?php

namespace App\Exports;

use App\Models\Household;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Collection;

class HouseholdsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $filters;
    protected $options;

    public function __construct(array $filters = [], array $options = [])
    {
        $this->filters = $filters;
        $this->options = array_merge([
            'include_members' => true,
            'include_utilities' => true,
            'include_coordinates' => false,
            'include_income' => true,
            'include_demographics' => true,
        ], $options);
    }

    /**
     * @return Collection
     */
    public function collection()
    {
        $relationships = ['barangay', 'head'];
        
        if ($this->options['include_members']) {
            $relationships[] = 'members';
        }
        
        $query = Household::with($relationships)->withCount('members');

        // Apply filters
        if (isset($this->filters['barangay_id']) && $this->filters['barangay_id']) {
            $query->where('barangay_id', $this->filters['barangay_id']);
        }

        if (isset($this->filters['zone']) && $this->filters['zone']) {
            $query->where('zone', $this->filters['zone']);
        }

        if (isset($this->filters['household_type']) && $this->filters['household_type']) {
            $query->where('household_type', $this->filters['household_type']);
        }

        if (isset($this->filters['structure_type']) && $this->filters['structure_type']) {
            $query->where('structure_type', $this->filters['structure_type']);
        }

        if (isset($this->filters['has_electricity']) && $this->filters['has_electricity'] !== '') {
            $query->where('has_electricity', (bool) $this->filters['has_electricity']);
        }

        if (isset($this->filters['water_source']) && $this->filters['water_source']) {
            $query->where('water_source', $this->filters['water_source']);
        }

        if (isset($this->filters['min_income']) && $this->filters['min_income']) {
            $query->where('monthly_income', '>=', $this->filters['min_income']);
        }

        if (isset($this->filters['max_income']) && $this->filters['max_income']) {
            $query->where('monthly_income', '<=', $this->filters['max_income']);
        }

        return $query->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        $headings = [
            'Household ID',
            'Household Number',
            'Head Name',
            'Address',
            'Zone',
            'Barangay',
            'Household Type',
            'Structure Type',
            'Total Members',
        ];

        if ($this->options['include_demographics']) {
            $headings = array_merge($headings, [
                'Adults (18+)',
                'Children (<18)',
                'Senior Citizens',
                'PWD Members',
                '4Ps Members',
                'Registered Voters',
            ]);
        }

        if ($this->options['include_income']) {
            $headings = array_merge($headings, [
                'Monthly Income',
                'Income Source',
                'Estimated Annual Income',
            ]);
        }

        if ($this->options['include_utilities']) {
            $headings = array_merge($headings, [
                'Electricity',
                'Water Source',
                'Toilet Type',
                'Internet Access',
            ]);
        }

        if ($this->options['include_coordinates']) {
            $headings = array_merge($headings, [
                'Latitude',
                'Longitude',
                'Location Accuracy',
            ]);
        }

        $headings = array_merge($headings, [
            'Created Date',
            'Last Updated',
            'Status'
        ]);

        if ($this->options['include_members']) {
            $headings[] = 'Member Names';
        }

        return $headings;
    }

    /**
     * @param mixed $household
     */
    public function map($household): array
    {
        $data = [
            $household->id,
            $household->household_number,
            $household->head?->full_name ?? 'No Head Assigned',
            $household->address,
            $household->zone,
            $household->barangay?->name ?? '',
            ucfirst($household->household_type ?? ''),
            ucfirst($household->structure_type ?? ''),
            $household->members_count ?? 0,
        ];

        if ($this->options['include_demographics']) {
            $adults = $household->members()->whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) >= 18')->count();
            $children = $household->members()->whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) < 18')->count();
            $seniors = $household->members()->where('is_senior', true)->count();
            $pwd = $household->members()->where('is_pwd', true)->count();
            $fourps = $household->members()->where('is_4ps', true)->count();
            $voters = $household->members()->where('registered_voter', true)->count();

            $data = array_merge($data, [
                $adults,
                $children,
                $seniors,
                $pwd,
                $fourps,
                $voters,
            ]);
        }

        if ($this->options['include_income']) {
            $annualIncome = ($household->monthly_income ?? 0) * 12;
            $data = array_merge($data, [
                $household->monthly_income ? '₱' . number_format($household->monthly_income, 2) : '',
                $household->income_source ?? '',
                $annualIncome ? '₱' . number_format($annualIncome, 2) : '',
            ]);
        }

        if ($this->options['include_utilities']) {
            $data = array_merge($data, [
                $household->has_electricity ? 'Yes' : 'No',
                ucfirst($household->water_source ?? ''),
                ucfirst($household->toilet_type ?? ''),
                $household->has_internet ? 'Yes' : 'No',
            ]);
        }

        if ($this->options['include_coordinates']) {
            $data = array_merge($data, [
                $household->latitude ?? '',
                $household->longitude ?? '',
                $household->location_accuracy ?? '',
            ]);
        }

        $data = array_merge($data, [
            $household->created_at->format('Y-m-d H:i:s'),
            $household->updated_at->format('Y-m-d H:i:s'),
            'Active', // Households don't have soft delete yet
        ]);

        if ($this->options['include_members']) {
            $memberNames = $household->members->pluck('full_name')->join(', ');
            $data[] = $memberNames;
        }

        return $data;
    }

    /**
     * @param Worksheet $sheet
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text with background
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF']
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1E40AF']
                ]
            ],
            // Add borders to all cells
            'A1:' . $sheet->getHighestColumn() . $sheet->getHighestRow() => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['rgb' => 'E5E7EB']
                    ]
                ]
            ]
        ];
    }
}
