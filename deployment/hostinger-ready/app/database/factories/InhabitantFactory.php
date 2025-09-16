<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Inhabitant;
use App\Models\Barangay;
use App\Models\User;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Inhabitant>
 */
class InhabitantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $birthDate = $this->faker->dateTimeBetween('-90 years', '-18 years');
        $age = Carbon::parse($birthDate)->age;
        $isSenior = $age >= 60;
        $gender = $this->faker->randomElement(['male', 'female']);
        
        return [
            // Personal & Physical Details
            'first_name' => $this->faker->firstName($gender),
            'middle_name' => $this->faker->optional(0.8)->lastName(),
            'last_name' => $this->faker->lastName(),
            'suffix' => $this->faker->optional(0.1)->randomElement(['Jr.', 'Sr.', 'II', 'III']),
            'birth_date' => $birthDate,
            'gender' => $gender,
            'blood_type' => $this->faker->optional(0.7)->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', 'Unknown']),
            'height' => $this->faker->optional(0.6)->randomFloat(2, 1.40, 2.00), // 1.40m to 2.00m
            'weight' => $this->faker->optional(0.6)->randomFloat(2, 40, 120), // 40kg to 120kg
            'complexion' => $this->faker->optional(0.7)->randomElement(['fair', 'medium', 'dark', 'very_dark']),
            'civil_status' => $this->faker->randomElement(['single', 'married', 'widowed', 'separated', 'divorced', 'annulled']),
            'citizenship' => $this->faker->optional(0.95, 'Filipino')->randomElement(['American', 'Chinese', 'Japanese', 'Korean']),
            'religion' => $this->faker->optional(0.9)->randomElement([
                'Roman Catholic', 'Protestant', 'Iglesia ni Cristo', 'Islam', 'Buddhism', 
                'Seventh-day Adventist', 'Born Again Christian', 'Other'
            ]),
            'ethnicity' => $this->faker->optional(0.8)->randomElement([
                'Tagalog', 'Cebuano', 'Ilocano', 'Hiligaynon', 'Waray', 'Chinese-Filipino', 
                'Kapampangan', 'Pangasinan', 'Other'
            ]),
            'education' => $this->faker->optional(0.8)->randomElement([
                'Elementary Graduate', 'High School Graduate', 'Vocational Graduate',
                'College Graduate', 'Post Graduate', 'No Formal Education'
            ]),
            'occupation' => $this->faker->optional(0.7)->randomElement([
                'Student', 'Teacher', 'Driver', 'Vendor', 'OFW', 'Government Employee',
                'Private Employee', 'Self-employed', 'Retired', 'Unemployed', 'Housewife'
            ]),

            // Civic & Voter Information
            'registered_voter' => $this->faker->boolean(70), // 70% are registered voters
            'resident_voter' => function (array $attributes) {
                return $attributes['registered_voter'] ? $this->faker->boolean(85) : false;
            },
            'last_voted_year' => function (array $attributes) {
                return $attributes['registered_voter'] ? $this->faker->optional(0.8)->numberBetween(2016, 2022) : null;
            },

            // Identification & Social Services
            'id_type' => $this->faker->optional(0.8)->randomElement([
                'philsys', 'voters_id', 'sss', 'tin', 'umid', 'passport', 
                'drivers_license', 'postal_id', 'senior_citizen_id', 'pwd_id', 'other'
            ]),
            'id_number' => function (array $attributes) {
                if (!$attributes['id_type']) return null;
                return match ($attributes['id_type']) {
                    'philsys' => $this->faker->numerify('####-####-####'),
                    'voters_id' => $this->faker->numerify('####-####-####'),
                    'sss' => $this->faker->numerify('##-#######-#'),
                    'tin' => $this->faker->numerify('###-###-###'),
                    'umid' => $this->faker->numerify('####-####-####'),
                    'passport' => $this->faker->bothify('??######'),
                    'drivers_license' => $this->faker->bothify('?##-##-######'),
                    default => $this->faker->numerify('############'),
                };
            },
            'is_4ps' => $this->faker->boolean(15), // 15% are 4Ps beneficiaries
            'is_senior' => $isSenior,
            'is_pwd' => $this->faker->boolean(5), // 5% are PWDs
            'pwd_type' => function (array $attributes) {
                return $attributes['is_pwd'] ? $this->faker->randomElement([
                    'Visual Impairment', 'Hearing Impairment', 'Physical Disability',
                    'Intellectual Disability', 'Psychosocial Disability', 'Multiple Disabilities'
                ]) : null;
            },
            'is_ip' => $this->faker->boolean(2), // 2% are indigenous persons
            'ip_tribe' => function (array $attributes) {
                return $attributes['is_ip'] ? $this->faker->randomElement([
                    'Aeta', 'Mangyan', 'Igorot', 'Lumad', 'Moro', 'Other'
                ]) : null;
            },

            // Contact & Location
            'mobile' => $this->faker->optional(0.8)->numerify('09#########'),
            'email' => $this->faker->optional(0.3)->safeEmail(),
            'address' => $this->faker->streetAddress(),
            'zone' => $this->faker->numberBetween(1, 10),
            'photo_path' => null, // Will be populated when photos are uploaded

            // System Fields
            'status' => $this->faker->randomElement(['active', 'active', 'active', 'active', 'active', 'inactive', 'moved']), // Weighted towards active
            'registered_at' => $this->faker->dateTimeBetween('-5 years', 'now'),
            'barangay_id' => 1, // Default to barangay 1, can be overridden
            'created_by' => 1, // Default to user 1, can be overridden
            'updated_by' => function (array $attributes) {
                return $this->faker->optional(0.3)->randomElement([null, $attributes['created_by']]);
            },
            'notes' => $this->faker->optional(0.2)->sentence(),
            'metadata' => null,
        ];
    }

    /**
     * Indicate that the inhabitant is a senior citizen.
     */
    public function senior(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'birth_date' => $this->faker->dateTimeBetween('-90 years', '-60 years'),
                'is_senior' => true,
            ];
        });
    }

    /**
     * Indicate that the inhabitant is a 4Ps beneficiary.
     */
    public function fourPs(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'is_4ps' => true,
            ];
        });
    }

    /**
     * Indicate that the inhabitant is a PWD.
     */
    public function pwd(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'is_pwd' => true,
                'pwd_type' => $this->faker->randomElement([
                    'Visual Impairment', 'Hearing Impairment', 'Physical Disability',
                    'Intellectual Disability', 'Psychosocial Disability', 'Multiple Disabilities'
                ]),
            ];
        });
    }

    /**
     * Indicate that the inhabitant is a registered voter.
     */
    public function voter(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'registered_voter' => true,
                'resident_voter' => true,
                'last_voted_year' => $this->faker->numberBetween(2016, 2022),
            ];
        });
    }

    /**
     * Indicate that the inhabitant has moved out.
     */
    public function moved(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'moved',
            ];
        });
    }

    /**
     * Indicate that the inhabitant is deceased.
     */
    public function deceased(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'deceased',
            ];
        });
    }

    /**
     * Create an inhabitant for a specific barangay.
     */
    public function forBarangay(int $barangayId): static
    {
        return $this->state(function (array $attributes) use ($barangayId) {
            return [
                'barangay_id' => $barangayId,
            ];
        });
    }
}
