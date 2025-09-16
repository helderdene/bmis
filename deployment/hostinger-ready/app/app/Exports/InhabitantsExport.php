<?php

namespace App\Exports;

use App\Models\Inhabitant;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Collection;

class InhabitantsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $filters;
    protected $options;

    public function __construct(array $filters = [], array $options = [])
    {
        $this->filters = $filters;
        $this->options = array_merge([
            'include_photos' => false,
            'include_contact' => true,
            'include_demographics' => true,
            'include_special_categories' => true,
            'include_programs' => false,
            'format_phone' => true,
        ], $options);
    }

    /**
     * @return Collection
     */
    public function collection()
    {
        $relationships = ['barangay'];
        
        if ($this->options['include_programs']) {
            $relationships[] = 'programBeneficiaries.program';
        }
        
        $query = Inhabitant::with($relationships);

        // Apply filters from the request
        if (isset($this->filters['barangay_id']) && $this->filters['barangay_id']) {
            $query->where('barangay_id', $this->filters['barangay_id']);
        }

        if (isset($this->filters['status']) && $this->filters['status']) {
            $query->where('status', $this->filters['status']);
        }

        if (isset($this->filters['gender']) && $this->filters['gender']) {
            $query->where('gender', $this->filters['gender']);
        }

        if (isset($this->filters['zone']) && $this->filters['zone']) {
            $query->where('zone', $this->filters['zone']);
        }

        if (isset($this->filters['age_min']) && $this->filters['age_min']) {
            $query->whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) >= ?', [$this->filters['age_min']]);
        }

        if (isset($this->filters['age_max']) && $this->filters['age_max']) {
            $query->whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) <= ?', [$this->filters['age_max']]);
        }

        if (isset($this->filters['senior']) && $this->filters['senior']) {
            $query->where('is_senior', true);
        }

        if (isset($this->filters['4ps']) && $this->filters['4ps']) {
            $query->where('is_4ps', true);
        }

        if (isset($this->filters['pwd']) && $this->filters['pwd']) {
            $query->where('is_pwd', true);
        }

        if (isset($this->filters['search']) && $this->filters['search']) {
            $search = $this->filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('middle_name', 'like', "%{$search}%")
                  ->orWhereRaw("CONCAT(first_name, ' ', last_name) like ?", ["%{$search}%"]);
            });
        }

        return $query->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        $headings = [
            'ID',
            'Full Name',
            'First Name',
            'Middle Name',
            'Last Name',
            'Suffix',
            'Age',
            'Birth Date',
            'Gender',
            'Civil Status',
            'Address',
            'Zone',
            'Barangay',
        ];

        if ($this->options['include_contact']) {
            $headings = array_merge($headings, [
                'Mobile',
                'Email',
            ]);
        }

        if ($this->options['include_demographics']) {
            $headings = array_merge($headings, [
                'Occupation',
                'Education',
                'Religion',
                'Ethnicity',
                'Citizenship',
                'Blood Type',
                'Height (cm)',
                'Weight (kg)',
            ]);
        }

        if ($this->options['include_special_categories']) {
            $headings = array_merge($headings, [
                'Senior Citizen',
                '4Ps Beneficiary',
                'PWD',
                'PWD Type',
                'Indigenous People',
                'IP Tribe',
                'Voter Status',
                'Resident Voter',
                'Last Voted Year',
            ]);
        }

        $headings = array_merge($headings, [
            'ID Type',
            'ID Number',
            'Status',
            'Date Registered',
            'Last Updated'
        ]);

        if ($this->options['include_programs']) {
            $headings[] = 'Active Programs';
        }

        return $headings;
    }

    /**
     * @param mixed $inhabitant
     */
    public function map($inhabitant): array
    {
        $data = [
            $inhabitant->id,
            $inhabitant->full_name,
            $inhabitant->first_name,
            $inhabitant->middle_name,
            $inhabitant->last_name,
            $inhabitant->suffix,
            $inhabitant->age,
            $inhabitant->birth_date ? $inhabitant->birth_date->format('Y-m-d') : '',
            ucfirst($inhabitant->gender),
            ucfirst($inhabitant->civil_status ?? ''),
            $inhabitant->address,
            $inhabitant->zone,
            $inhabitant->barangay->name ?? '',
        ];

        if ($this->options['include_contact']) {
            $mobile = $this->options['format_phone'] ? $inhabitant->formatted_mobile : $inhabitant->mobile;
            $data = array_merge($data, [
                $mobile,
                $inhabitant->email,
            ]);
        }

        if ($this->options['include_demographics']) {
            $data = array_merge($data, [
                $inhabitant->occupation,
                $inhabitant->education,
                $inhabitant->religion,
                $inhabitant->ethnicity,
                $inhabitant->citizenship ?? 'Filipino',
                $inhabitant->blood_type,
                $inhabitant->height,
                $inhabitant->weight,
            ]);
        }

        if ($this->options['include_special_categories']) {
            $data = array_merge($data, [
                $inhabitant->is_senior ? 'Yes' : 'No',
                $inhabitant->is_4ps ? 'Yes' : 'No',
                $inhabitant->is_pwd ? 'Yes' : 'No',
                $inhabitant->pwd_type,
                $inhabitant->is_ip ? 'Yes' : 'No',
                $inhabitant->ip_tribe,
                $inhabitant->registered_voter ? 'Registered' : 'Not Registered',
                $inhabitant->resident_voter ? 'Yes' : 'No',
                $inhabitant->last_voted_year,
            ]);
        }

        $data = array_merge($data, [
            $inhabitant->id_type,
            $inhabitant->id_number,
            ucfirst($inhabitant->status),
            $inhabitant->registered_at ? $inhabitant->registered_at->format('Y-m-d H:i:s') : $inhabitant->created_at->format('Y-m-d H:i:s'),
            $inhabitant->updated_at->format('Y-m-d H:i:s')
        ]);

        if ($this->options['include_programs']) {
            $programs = $inhabitant->programBeneficiaries()
                ->with('program')
                ->where('status', 'approved')
                ->get()
                ->pluck('program.name')
                ->join(', ');
            $data[] = $programs;
        }

        return $data;
    }

    /**
     * @param Worksheet $sheet
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text.
            1 => ['font' => ['bold' => true]],
        ];
    }
}