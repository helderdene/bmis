<?php

namespace Database\Factories;

use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Program>
 */
class ProgramFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Program::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = [
            'cash_assistance', 'food_assistance', 'medical_assistance', 
            'educational_assistance', 'livelihood', 'infrastructure', 
            'disaster_relief', 'senior_citizen', 'pwd_assistance', 
            'housing', 'other'
        ];

        $benefitTypes = ['one_time', 'recurring', 'as_needed'];
        $scopes = ['national', 'city', 'district', 'barangay'];
        $statuses = ['active', 'inactive', 'completed', 'suspended'];

        $type = $this->faker->randomElement($types);
        $benefitType = $this->faker->randomElement($benefitTypes);
        $startDate = Carbon::now()->addDays($this->faker->numberBetween(-30, 30));
        $endDate = $this->faker->optional(0.7)->passthrough(
            $startDate->copy()->addDays($this->faker->numberBetween(30, 365))
        );
        $registrationDeadline = $this->faker->optional(0.8)->passthrough(
            $startDate->copy()->addDays($this->faker->numberBetween(-15, 60))
        );

        // Generate appropriate eligibility criteria based on program type
        $eligibilityCriteria = $this->generateEligibilityCriteria($type);
        
        // Generate required documents
        $requiredDocuments = $this->generateRequiredDocuments($type);
        
        // Generate distribution schedule for recurring benefits
        $distributionSchedule = $benefitType === 'recurring' ? $this->generateDistributionSchedule() : null;

        $user = User::first();

        return [
            'name' => $this->generateProgramName($type),
            'description' => $this->generateProgramDescription($type),
            'type' => $type,
            'status' => $this->faker->randomElement($statuses),
            'scope' => $this->faker->randomElement($scopes),
            'eligibility_criteria' => $eligibilityCriteria,
            'required_documents' => $requiredDocuments,
            'benefit_type' => $benefitType,
            'benefit_amount' => in_array($type, ['cash_assistance', 'senior_citizen', 'pwd_assistance']) 
                ? $this->faker->randomFloat(2, 500, 5000) 
                : null,
            'benefit_description' => $this->generateBenefitDescription($type, $benefitType),
            'distribution_schedule' => $distributionSchedule,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'registration_deadline' => $registrationDeadline,
            'max_beneficiaries' => $this->faker->optional(0.8)->numberBetween(50, 1000),
            'total_budget' => $this->faker->optional(0.9)->randomFloat(2, 50000, 1000000),
            'allocated_budget' => 0,
            'implementing_agency' => $this->faker->randomElement([
                'Department of Social Welfare and Development',
                'Barangay Council',
                'City Social Services Office',
                'Office of Senior Citizens Affairs',
                'Disaster Risk Reduction and Management Office',
                'Public Employment Service Office',
                'City Health Office'
            ]),
            'funding_source' => $this->faker->randomElement([
                'National Government',
                'Local Government Unit',
                'Private Donations',
                'International Aid',
                'Community Fund',
                'Corporate Sponsorship'
            ]),
            'program_code' => strtoupper($this->faker->unique()->lexify('PGM-???-####')),
            'created_by' => $user?->id ?? 1,
            'updated_by' => $user?->id ?? 1,
            'notes' => $this->faker->optional(0.3)->text(200),
            'metadata' => $this->generateMetadata($type),
        ];
    }

    /**
     * Generate program name based on type
     */
    private function generateProgramName(string $type): string
    {
        $names = [
            'cash_assistance' => [
                'Emergency Cash Assistance Program',
                'Financial Support for Families',
                'Crisis Intervention Cash Aid',
                'Immediate Financial Relief',
                'Emergency Family Support'
            ],
            'food_assistance' => [
                'Food Security Program',
                'Nutrition Support Initiative',
                'Community Food Distribution',
                'Emergency Food Relief',
                'Family Nutrition Program'
            ],
            'medical_assistance' => [
                'Medical Assistance Program',
                'Healthcare Support Initiative',
                'Emergency Medical Aid',
                'Community Health Program',
                'Medical Relief Fund'
            ],
            'educational_assistance' => [
                'Educational Scholarship Program',
                'Student Financial Support',
                'Academic Assistance Initiative',
                'School Supplies Program',
                'Education Support Fund'
            ],
            'livelihood' => [
                'Livelihood Development Program',
                'Skills Training Initiative',
                'Microenterprise Development',
                'Community Business Program',
                'Entrepreneurship Support'
            ],
            'infrastructure' => [
                'Community Infrastructure Project',
                'Barangay Development Program',
                'Public Facility Improvement',
                'Infrastructure Enhancement',
                'Community Development Project'
            ],
            'disaster_relief' => [
                'Disaster Relief Program',
                'Emergency Response Initiative',
                'Calamity Assistance Program',
                'Disaster Recovery Support',
                'Emergency Preparedness Program'
            ],
            'senior_citizen' => [
                'Senior Citizens Support Program',
                'Elderly Care Initiative',
                'Senior Wellness Program',
                'Golden Years Support',
                'Elder Care Assistance'
            ],
            'pwd_assistance' => [
                'PWD Assistance Program',
                'Disability Support Initiative',
                'Inclusive Community Program',
                'Special Needs Assistance',
                'Accessibility Support Program'
            ],
            'housing' => [
                'Housing Assistance Program',
                'Shelter Support Initiative',
                'Home Improvement Program',
                'Community Housing Project',
                'Affordable Housing Program'
            ],
            'other' => [
                'Community Welfare Program',
                'Special Assistance Initiative',
                'General Support Program',
                'Community Care Project',
                'Welfare Enhancement Program'
            ]
        ];

        return $this->faker->randomElement($names[$type] ?? $names['other']);
    }

    /**
     * Generate program description based on type
     */
    private function generateProgramDescription(string $type): string
    {
        $descriptions = [
            'cash_assistance' => 'Provides immediate financial assistance to qualified families facing economic hardships or emergency situations.',
            'food_assistance' => 'Ensures food security for vulnerable families through regular distribution of food packs and nutritional supplements.',
            'medical_assistance' => 'Offers medical and healthcare support to residents who cannot afford proper medical treatment and medications.',
            'educational_assistance' => 'Supports students and families with educational expenses including tuition, school supplies, and educational materials.',
            'livelihood' => 'Provides skills training, business development support, and microfinancing to help residents establish sustainable livelihoods.',
            'infrastructure' => 'Implements community infrastructure projects to improve public facilities and enhance quality of life for residents.',
            'disaster_relief' => 'Provides emergency assistance and support to families affected by natural disasters and calamities.',
            'senior_citizen' => 'Offers comprehensive support services for senior citizens including healthcare, social services, and financial assistance.',
            'pwd_assistance' => 'Provides specialized assistance and support services for persons with disabilities to promote inclusion and accessibility.',
            'housing' => 'Assists qualified families with housing needs through construction support, housing materials, or temporary shelter.',
            'other' => 'Provides general welfare support and assistance to community members based on specific needs and circumstances.'
        ];

        return $descriptions[$type] ?? $descriptions['other'];
    }

    /**
     * Generate benefit description based on type
     */
    private function generateBenefitDescription(string $type, string $benefitType): string
    {
        if (in_array($type, ['cash_assistance', 'senior_citizen', 'pwd_assistance'])) {
            return null; // These use benefit_amount instead
        }

        $descriptions = [
            'food_assistance' => 'Monthly food pack containing rice, canned goods, noodles, and other essential food items',
            'medical_assistance' => 'Medical consultation, laboratory tests, medications, and emergency treatment coverage',
            'educational_assistance' => 'School supplies, uniforms, books, and educational materials for enrolled students',
            'livelihood' => 'Skills training workshops, business startup kits, and microfinance loan assistance',
            'infrastructure' => 'Construction materials, labor support, and technical assistance for community projects',
            'disaster_relief' => 'Emergency shelter, relief goods, medical aid, and temporary financial assistance',
            'housing' => 'Construction materials, technical assistance, and skilled labor for housing projects',
            'other' => 'Various forms of assistance based on specific community needs and program objectives'
        ];

        return $descriptions[$type] ?? $descriptions['other'];
    }

    /**
     * Generate eligibility criteria based on program type
     */
    private function generateEligibilityCriteria(string $type): ?array
    {
        $baseCriteria = [];

        switch ($type) {
            case 'senior_citizen':
                $baseCriteria['min_age'] = 60;
                break;
            case 'educational_assistance':
                $baseCriteria['min_age'] = 5;
                $baseCriteria['max_age'] = 25;
                break;
            case 'pwd_assistance':
                $baseCriteria['is_pwd'] = true;
                break;
            case 'cash_assistance':
            case 'food_assistance':
                if ($this->faker->boolean(70)) {
                    $baseCriteria['is_4ps'] = $this->faker->boolean(60);
                }
                break;
        }

        // Add common criteria randomly
        if ($this->faker->boolean(30)) {
            $baseCriteria['registered_voter'] = $this->faker->boolean(80);
        }

        if ($this->faker->boolean(20)) {
            $baseCriteria['civil_status'] = $this->faker->randomElements(
                ['single', 'married', 'widowed', 'separated'], 
                $this->faker->numberBetween(1, 3)
            );
        }

        return empty($baseCriteria) ? null : $baseCriteria;
    }

    /**
     * Generate required documents based on program type
     */
    private function generateRequiredDocuments(string $type): array
    {
        $commonDocs = [
            'Valid ID',
            'Barangay Certificate of Residency',
            'Certificate of Indigency'
        ];

        $specificDocs = [
            'senior_citizen' => ['Senior Citizen ID', 'Birth Certificate'],
            'pwd_assistance' => ['PWD ID', 'Medical Certificate'],
            'educational_assistance' => ['School Enrollment Certificate', 'Report Card'],
            'medical_assistance' => ['Medical Certificate', 'Hospital Bills/Prescriptions'],
            'livelihood' => ['Business Plan', 'Skills Certificate'],
            'housing' => ['Property Documents', 'Building Permit'],
            'disaster_relief' => ['Damage Assessment Report', 'Incident Report']
        ];

        $docs = $commonDocs;
        if (isset($specificDocs[$type])) {
            $docs = array_merge($docs, $specificDocs[$type]);
        }

        return $this->faker->randomElements($docs, $this->faker->numberBetween(2, count($docs)));
    }

    /**
     * Generate distribution schedule for recurring benefits
     */
    private function generateDistributionSchedule(): array
    {
        $frequency = $this->faker->randomElement(['weekly', 'monthly', 'quarterly']);
        
        return [
            'frequency' => $frequency,
            'day_of_week' => $frequency === 'weekly' ? $this->faker->randomElement(['Monday', 'Wednesday', 'Friday']) : null,
            'day_of_month' => in_array($frequency, ['monthly', 'quarterly']) ? $this->faker->numberBetween(1, 28) : null,
            'start_time' => '08:00',
            'end_time' => '17:00',
            'location' => 'Barangay Hall'
        ];
    }

    /**
     * Generate metadata based on program type
     */
    private function generateMetadata(string $type): ?array
    {
        $metadata = [];

        // Add benefit multipliers for certain programs
        if (in_array($type, ['cash_assistance', 'senior_citizen', 'pwd_assistance'])) {
            $metadata['benefit_multipliers'] = [
                'senior_citizen' => $this->faker->randomFloat(2, 1.0, 1.5),
                'pwd' => $this->faker->randomFloat(2, 1.0, 1.3),
                '4ps' => $this->faker->randomFloat(2, 1.0, 1.2)
            ];
        }

        // Add program-specific metadata
        if ($type === 'livelihood') {
            $metadata['training_duration'] = $this->faker->numberBetween(2, 12) . ' weeks';
            $metadata['max_loan_amount'] = $this->faker->numberBetween(5000, 50000);
        }

        if ($type === 'educational_assistance') {
            $metadata['grade_levels'] = $this->faker->randomElements(
                ['Elementary', 'High School', 'Senior High School', 'College'], 
                $this->faker->numberBetween(1, 4)
            );
        }

        return empty($metadata) ? null : $metadata;
    }

    /**
     * State for cash assistance programs
     */
    public function cashAssistance(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'cash_assistance',
            'benefit_type' => 'one_time',
            'benefit_amount' => $this->faker->randomFloat(2, 1000, 5000),
        ]);
    }

    /**
     * State for senior citizen programs
     */
    public function seniorCitizen(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'senior_citizen',
            'benefit_type' => 'recurring',
            'benefit_amount' => $this->faker->randomFloat(2, 500, 2000),
            'eligibility_criteria' => ['min_age' => 60],
        ]);
    }

    /**
     * State for active programs
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
        ]);
    }

    /**
     * State for barangay scope programs
     */
    public function barangayScope(): static
    {
        return $this->state(fn (array $attributes) => [
            'scope' => 'barangay',
        ]);
    }
}
