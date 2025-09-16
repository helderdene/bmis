<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Program;
use App\Models\User;
use Carbon\Carbon;

class SampleProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Creates 10 diverse sample programs for the BMIS system.
     */
    public function run(): void
    {
        $this->command->info('Creating 10 sample programs...');

        // Get a user to set as creator (first available user)
        $creator = User::first();
        if (!$creator) {
            $this->command->error('No users found. Please create at least one user first.');
            return;
        }

        $this->command->info("Creating programs with creator: {$creator->name}");

        // Define 10 specific sample programs
        $programs = [
            [
                'name' => 'Emergency Cash Assistance Program',
                'description' => 'Provides immediate financial assistance to qualified families facing economic hardships, natural disasters, or emergency situations. This program aims to help families meet their basic needs during difficult times.',
                'type' => 'cash_assistance',
                'status' => 'active',
                'scope' => 'barangay',
                'eligibility_criteria' => [
                    'is_4ps' => true,
                    'registered_voter' => true
                ],
                'required_documents' => [
                    'Valid ID',
                    'Barangay Certificate of Residency',
                    'Certificate of Indigency',
                    '4Ps ID'
                ],
                'benefit_type' => 'one_time',
                'benefit_amount' => 3000.00,
                'benefit_description' => null,
                'distribution_schedule' => null,
                'start_date' => Carbon::now()->subDays(30),
                'end_date' => Carbon::now()->addDays(335),
                'registration_deadline' => Carbon::now()->addDays(60),
                'max_beneficiaries' => 200,
                'total_budget' => 600000.00,
                'allocated_budget' => 0.00,
                'implementing_agency' => 'Barangay Council',
                'funding_source' => 'Local Government Unit',
                'program_code' => 'ECAP-2025-001',
                'notes' => 'Priority given to families with children and senior citizens.',
                'metadata' => [
                    'benefit_multipliers' => [
                        'senior_citizen' => 1.2,
                        'pwd' => 1.1,
                        '4ps' => 1.0
                    ]
                ]
            ],
            [
                'name' => 'Senior Citizens Monthly Pension',
                'description' => 'Monthly financial support program for registered senior citizens aged 60 and above. This program ensures that elderly residents receive regular financial assistance to help with their daily needs and medical expenses.',
                'type' => 'senior_citizen',
                'status' => 'active',
                'scope' => 'barangay',
                'eligibility_criteria' => [
                    'min_age' => 60,
                    'registered_voter' => true
                ],
                'required_documents' => [
                    'Senior Citizen ID',
                    'Birth Certificate',
                    'Valid ID',
                    'Barangay Certificate of Residency'
                ],
                'benefit_type' => 'recurring',
                'benefit_amount' => 1500.00,
                'benefit_description' => null,
                'distribution_schedule' => [
                    'frequency' => 'monthly',
                    'day_of_month' => 15,
                    'start_time' => '08:00',
                    'end_time' => '16:00',
                    'location' => 'Barangay Hall'
                ],
                'start_date' => Carbon::now()->subMonths(6),
                'end_date' => null,
                'registration_deadline' => null,
                'max_beneficiaries' => 150,
                'total_budget' => 2700000.00,
                'allocated_budget' => 810000.00,
                'implementing_agency' => 'Office of Senior Citizens Affairs',
                'funding_source' => 'National Government',
                'program_code' => 'SCMP-2025-002',
                'notes' => 'Distributed every 15th of the month at the Barangay Hall.',
                'metadata' => [
                    'benefit_multipliers' => [
                        'pwd' => 1.2
                    ]
                ]
            ],
            [
                'name' => 'Food Security Program',
                'description' => 'Monthly distribution of food packs to vulnerable families to ensure food security and proper nutrition. Each food pack contains rice, canned goods, noodles, and other essential food items.',
                'type' => 'food_assistance',
                'status' => 'active',
                'scope' => 'barangay',
                'eligibility_criteria' => [
                    'is_4ps' => false
                ],
                'required_documents' => [
                    'Valid ID',
                    'Barangay Certificate of Residency',
                    'Certificate of Indigency'
                ],
                'benefit_type' => 'recurring',
                'benefit_amount' => null,
                'benefit_description' => 'Monthly food pack containing 5kg rice, assorted canned goods, noodles, coffee, sugar, and cooking oil',
                'distribution_schedule' => [
                    'frequency' => 'monthly',
                    'day_of_month' => 1,
                    'start_time' => '08:00',
                    'end_time' => '17:00',
                    'location' => 'Barangay Hall'
                ],
                'start_date' => Carbon::now()->subMonths(3),
                'end_date' => Carbon::now()->addMonths(9),
                'registration_deadline' => Carbon::now()->addDays(30),
                'max_beneficiaries' => 300,
                'total_budget' => 720000.00,
                'allocated_budget' => 180000.00,
                'implementing_agency' => 'Department of Social Welfare and Development',
                'funding_source' => 'National Government',
                'program_code' => 'FSP-2025-003',
                'notes' => 'Food packs distributed on the first day of each month.',
                'metadata' => null
            ],
            [
                'name' => 'Educational Scholarship Program',
                'description' => 'Provides educational assistance to qualified students from elementary to college level. Covers tuition fees, school supplies, uniforms, and other educational expenses.',
                'type' => 'educational_assistance',
                'status' => 'active',
                'scope' => 'barangay',
                'eligibility_criteria' => [
                    'min_age' => 5,
                    'max_age' => 25
                ],
                'required_documents' => [
                    'School Enrollment Certificate',
                    'Report Card',
                    'Valid ID',
                    'Certificate of Indigency',
                    'Birth Certificate'
                ],
                'benefit_type' => 'recurring',
                'benefit_amount' => null,
                'benefit_description' => 'School supplies, uniforms, books, and partial tuition assistance for enrolled students',
                'distribution_schedule' => [
                    'frequency' => 'quarterly',
                    'day_of_month' => 1,
                    'start_time' => '09:00',
                    'end_time' => '15:00',
                    'location' => 'Barangay Hall'
                ],
                'start_date' => Carbon::create(2025, 6, 1),
                'end_date' => Carbon::create(2026, 5, 31),
                'registration_deadline' => Carbon::create(2025, 5, 15),
                'max_beneficiaries' => 100,
                'total_budget' => 500000.00,
                'allocated_budget' => 0.00,
                'implementing_agency' => 'Barangay Council',
                'funding_source' => 'Local Government Unit',
                'program_code' => 'ESP-2025-004',
                'notes' => 'Scholarship assistance distributed quarterly aligned with school terms.',
                'metadata' => [
                    'grade_levels' => ['Elementary', 'High School', 'Senior High School', 'College']
                ]
            ],
            [
                'name' => 'PWD Assistance and Support Program',
                'description' => 'Comprehensive assistance program for Persons with Disabilities providing financial support, assistive devices, and other forms of assistance to promote inclusion and accessibility.',
                'type' => 'pwd_assistance',
                'status' => 'active',
                'scope' => 'barangay',
                'eligibility_criteria' => [
                    'is_pwd' => true,
                    'registered_voter' => true
                ],
                'required_documents' => [
                    'PWD ID',
                    'Medical Certificate',
                    'Valid ID',
                    'Barangay Certificate of Residency'
                ],
                'benefit_type' => 'recurring',
                'benefit_amount' => 2000.00,
                'benefit_description' => null,
                'distribution_schedule' => [
                    'frequency' => 'monthly',
                    'day_of_month' => 20,
                    'start_time' => '08:00',
                    'end_time' => '16:00',
                    'location' => 'Barangay Hall'
                ],
                'start_date' => Carbon::now()->subMonths(2),
                'end_date' => null,
                'registration_deadline' => null,
                'max_beneficiaries' => 75,
                'total_budget' => 1800000.00,
                'allocated_budget' => 300000.00,
                'implementing_agency' => 'Office of Senior Citizens Affairs',
                'funding_source' => 'National Government',
                'program_code' => 'PWDAP-2025-005',
                'notes' => 'Additional support for assistive devices provided on case-by-case basis.',
                'metadata' => [
                    'benefit_multipliers' => [
                        'senior_citizen' => 1.15
                    ]
                ]
            ],
            [
                'name' => 'Livelihood Skills Training Program',
                'description' => 'Provides skills training and microenterprise development support to help residents establish sustainable sources of income. Includes business development training and startup assistance.',
                'type' => 'livelihood',
                'status' => 'active',
                'scope' => 'barangay',
                'eligibility_criteria' => [
                    'min_age' => 18,
                    'max_age' => 60,
                    'registered_voter' => true
                ],
                'required_documents' => [
                    'Valid ID',
                    'Barangay Certificate of Residency',
                    'Business Plan',
                    'Certificate of Attendance (Training)'
                ],
                'benefit_type' => 'one_time',
                'benefit_amount' => null,
                'benefit_description' => 'Skills training workshops, business startup kits, and microfinance loan assistance up to ₱25,000',
                'distribution_schedule' => null,
                'start_date' => Carbon::now()->addDays(15),
                'end_date' => Carbon::now()->addMonths(8),
                'registration_deadline' => Carbon::now()->addDays(45),
                'max_beneficiaries' => 50,
                'total_budget' => 1250000.00,
                'allocated_budget' => 0.00,
                'implementing_agency' => 'Public Employment Service Office',
                'funding_source' => 'Local Government Unit',
                'program_code' => 'LSTP-2025-006',
                'notes' => 'Training duration is 8 weeks followed by business startup support.',
                'metadata' => [
                    'training_duration' => '8 weeks',
                    'max_loan_amount' => 25000
                ]
            ],
            [
                'name' => 'Emergency Medical Assistance',
                'description' => 'Provides emergency medical and healthcare support to residents who cannot afford proper medical treatment, medications, and hospital expenses during medical emergencies.',
                'type' => 'medical_assistance',
                'status' => 'active',
                'scope' => 'barangay',
                'eligibility_criteria' => null,
                'required_documents' => [
                    'Medical Certificate',
                    'Hospital Bills/Prescriptions',
                    'Valid ID',
                    'Certificate of Indigency'
                ],
                'benefit_type' => 'as_needed',
                'benefit_amount' => null,
                'benefit_description' => 'Medical consultation, laboratory tests, medications, and emergency treatment coverage up to ₱15,000 per case',
                'distribution_schedule' => null,
                'start_date' => Carbon::now()->subMonths(12),
                'end_date' => null,
                'registration_deadline' => null,
                'max_beneficiaries' => null,
                'total_budget' => 750000.00,
                'allocated_budget' => 245000.00,
                'implementing_agency' => 'City Health Office',
                'funding_source' => 'Local Government Unit',
                'program_code' => 'EMA-2025-007',
                'notes' => 'Available 24/7 for medical emergencies. Maximum assistance of ₱15,000 per case.',
                'metadata' => null
            ],
            [
                'name' => 'Disaster Relief and Recovery Program',
                'description' => 'Comprehensive disaster relief program providing immediate assistance to families affected by natural disasters, calamities, and emergency situations within the barangay.',
                'type' => 'disaster_relief',
                'status' => 'inactive',
                'scope' => 'barangay',
                'eligibility_criteria' => null,
                'required_documents' => [
                    'Damage Assessment Report',
                    'Incident Report',
                    'Valid ID',
                    'Barangay Certificate of Residency'
                ],
                'benefit_type' => 'as_needed',
                'benefit_amount' => null,
                'benefit_description' => 'Emergency shelter, relief goods, medical aid, temporary financial assistance, and rehabilitation support',
                'distribution_schedule' => null,
                'start_date' => Carbon::now()->subYears(1),
                'end_date' => Carbon::now()->subMonths(6),
                'registration_deadline' => null,
                'max_beneficiaries' => null,
                'total_budget' => 2000000.00,
                'allocated_budget' => 1850000.00,
                'implementing_agency' => 'Disaster Risk Reduction and Management Office',
                'funding_source' => 'National Government',
                'program_code' => 'DRRP-2024-008',
                'notes' => 'Activated during disaster declarations. Last activated during Typhoon season 2024.',
                'metadata' => null
            ],
            [
                'name' => 'Community Housing Improvement Program',
                'description' => 'Assists qualified families with housing needs through construction support, housing materials provision, and technical assistance for home improvement and repair.',
                'type' => 'housing',
                'status' => 'active',
                'scope' => 'barangay',
                'eligibility_criteria' => [
                    'registered_voter' => true
                ],
                'required_documents' => [
                    'Property Documents',
                    'Building Permit',
                    'Valid ID',
                    'Certificate of Indigency',
                    'Barangay Certificate of Residency'
                ],
                'benefit_type' => 'one_time',
                'benefit_amount' => null,
                'benefit_description' => 'Construction materials worth up to ₱50,000, technical assistance, and skilled labor support for housing projects',
                'distribution_schedule' => null,
                'start_date' => Carbon::now()->subMonths(4),
                'end_date' => Carbon::now()->addMonths(14),
                'registration_deadline' => Carbon::now()->addMonths(2),
                'max_beneficiaries' => 25,
                'total_budget' => 1250000.00,
                'allocated_budget' => 200000.00,
                'implementing_agency' => 'Barangay Council',
                'funding_source' => 'Local Government Unit',
                'program_code' => 'CHIP-2025-009',
                'notes' => 'Priority given to families with substandard housing conditions.',
                'metadata' => null
            ],
            [
                'name' => 'Community Development Infrastructure Project',
                'description' => 'Implements various infrastructure projects to improve public facilities, roads, drainage systems, and other community infrastructure to enhance the quality of life for all residents.',
                'type' => 'infrastructure',
                'status' => 'active',
                'scope' => 'barangay',
                'eligibility_criteria' => null,
                'required_documents' => null,
                'benefit_type' => 'one_time',
                'benefit_amount' => null,
                'benefit_description' => 'Construction and improvement of public facilities including covered court, daycare center, health station, and drainage systems',
                'distribution_schedule' => null,
                'start_date' => Carbon::now()->addMonths(1),
                'end_date' => Carbon::now()->addMonths(18),
                'registration_deadline' => null,
                'max_beneficiaries' => null,
                'total_budget' => 5000000.00,
                'allocated_budget' => 0.00,
                'implementing_agency' => 'Barangay Council',
                'funding_source' => 'Local Government Unit',
                'program_code' => 'CDIP-2025-010',
                'notes' => 'Multi-phase project spanning 18 months. Community participation encouraged.',
                'metadata' => null
            ]
        ];

        // Create the programs
        foreach ($programs as $index => $programData) {
            $programData['created_by'] = $creator->id;
            $programData['updated_by'] = $creator->id;
            
            $program = Program::create($programData);
            
            $this->command->info("✓ Created: {$program->name} (Type: {$program->type}, Status: {$program->status})");
        }

        $this->command->newLine();
        $this->command->info('✓ Successfully created 10 sample programs!');
        $this->command->newLine();

        // Display summary
        $activeCount = Program::where('status', 'active')->count();
        $inactiveCount = Program::where('status', 'inactive')->count();
        
        $this->command->comment('Program Status Summary:');
        $this->command->line("  Active: {$activeCount}");
        $this->command->line("  Inactive: {$inactiveCount}");
        $this->command->newLine();

        $typeBreakdown = Program::selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type');
            
        $this->command->comment('Program Type Breakdown:');
        foreach ($typeBreakdown as $type => $count) {
            $displayType = str_replace('_', ' ', ucfirst($type));
            $this->command->line("  {$displayType}: {$count}");
        }
        
        $this->command->newLine();
        $this->command->info('Sample programs are ready for testing and demonstration!');
    }
}
