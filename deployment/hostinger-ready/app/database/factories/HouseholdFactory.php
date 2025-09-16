<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Household;
use App\Models\Barangay;
use App\Models\Inhabitant;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Household>
 */
class HouseholdFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $barangay = Barangay::factory();
        $memberCount = $this->faker->numberBetween(1, 8);
        
        // Manila coordinate bounds: 14.3°–14.8°N, 120.8°–121.1°E
        $latitude = $this->faker->optional(0.6)->randomFloat(8, 14.3, 14.8);
        $longitude = $latitude ? $this->faker->randomFloat(8, 120.8, 121.1) : null;
        
        return [
            // Core Household Info
            'household_id' => function (array $attributes) {
                return Household::generateHouseholdId($attributes['barangay_id']);
            },
            'head_id' => null, // Will be set when inhabitants are created
            'address' => $this->faker->streetAddress(),
            'zone' => $this->faker->numberBetween(1, 10),
            'member_count' => $memberCount,

            // Household Classification
            'household_type' => $this->faker->randomElement([
                'nuclear', 'single_parent', 'extended', 'childless', 
                'grandparent_led', 'stepfamily', 'other'
            ]),
            'household_unit' => $this->faker->randomElement([
                'single_family_house', 'townhouse', 'condominium', 'duplex', 
                'mobile_home', 'informal_dwelling', 'apartment', 'boarding_house', 'other'
            ]),

            // Socioeconomic & Utilities
            'income_bracket' => $this->faker->randomElement(['low', 'medium', 'high']),
            'housing_tenure' => $this->faker->randomElement([
                'owned', 'rented', 'rent_free', 'informal_settler', 'caretaker'
            ]),
            'water_source' => $this->faker->randomElement([
                'faucet', 'deep_well', 'shallow_well', 'public_standpipe', 
                'spring', 'rainwater', 'water_vendor', 'other'
            ]),
            'sanitation_type' => $this->faker->randomElement([
                'water_sealed', 'pit_latrine', 'open_pit', 'pour_flush', 
                'composting', 'none', 'shared'
            ]),
            'electricity_source' => $this->faker->randomElement([
                'grid', 'solar', 'generator', 'battery', 'candle_kerosene', 'none'
            ]),

            // Geographic Coordinates
            'latitude' => $latitude,
            'longitude' => $longitude,
            'location_accuracy' => $latitude ? $this->faker->randomElement([
                'manual', 'gps_device', 'google_maps', 'geocoded', 'approximate'
            ]) : null,
            'map_notes' => $this->faker->optional(0.3)->sentence(),

            // System Fields
            'status' => $this->faker->randomElement(['active' => 90, 'inactive' => 5, 'abandoned' => 3, 'relocated' => 2]),
            'registered_at' => $this->faker->dateTimeBetween('-5 years', 'now'),
            'barangay_id' => $barangay,
            'created_by' => User::factory(),
            'updated_by' => function (array $attributes) {
                return $this->faker->optional(0.3)->randomElement([null, $attributes['created_by']]);
            },
            'notes' => $this->faker->optional(0.2)->sentence(),
            'metadata' => null,
        ];
    }

    /**
     * Indicate that the household is a low-income household.
     */
    public function lowIncome(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'income_bracket' => 'low',
                'housing_tenure' => $this->faker->randomElement(['rented', 'rent_free', 'informal_settler']),
                'household_unit' => $this->faker->randomElement(['informal_dwelling', 'boarding_house', 'apartment']),
            ];
        });
    }

    /**
     * Indicate that the household is a high-income household.
     */
    public function highIncome(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'income_bracket' => 'high',
                'housing_tenure' => 'owned',
                'household_unit' => $this->faker->randomElement(['single_family_house', 'townhouse', 'condominium']),
                'water_source' => 'faucet',
                'sanitation_type' => 'water_sealed',
                'electricity_source' => 'grid',
            ];
        });
    }

    /**
     * Indicate that the household has coordinates.
     */
    public function withCoordinates(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'latitude' => $this->faker->randomFloat(8, 14.3, 14.8),
                'longitude' => $this->faker->randomFloat(8, 120.8, 121.1),
                'location_accuracy' => $this->faker->randomElement([
                    'gps_device', 'google_maps', 'geocoded'
                ]),
            ];
        });
    }

    /**
     * Indicate that the household does not have coordinates.
     */
    public function withoutCoordinates(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'latitude' => null,
                'longitude' => null,
                'location_accuracy' => null,
                'map_notes' => 'Coordinates not available',
            ];
        });
    }

    /**
     * Indicate that the household is an informal settler.
     */
    public function informalSettler(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'housing_tenure' => 'informal_settler',
                'household_unit' => 'informal_dwelling',
                'income_bracket' => 'low',
                'water_source' => $this->faker->randomElement(['deep_well', 'public_standpipe', 'water_vendor']),
                'sanitation_type' => $this->faker->randomElement(['pit_latrine', 'open_pit', 'shared']),
                'electricity_source' => $this->faker->randomElement(['none', 'candle_kerosene', 'battery']),
            ];
        });
    }

    /**
     * Indicate that the household is a nuclear family.
     */
    public function nuclear(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'household_type' => 'nuclear',
                'member_count' => $this->faker->numberBetween(2, 6),
            ];
        });
    }

    /**
     * Indicate that the household is a single-parent family.
     */
    public function singleParent(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'household_type' => 'single_parent',
                'member_count' => $this->faker->numberBetween(2, 5),
            ];
        });
    }

    /**
     * Indicate that the household is an extended family.
     */
    public function extended(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'household_type' => 'extended',
                'member_count' => $this->faker->numberBetween(4, 8),
            ];
        });
    }

    /**
     * Indicate that the household has been relocated.
     */
    public function relocated(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'relocated',
                'notes' => 'Household relocated to another area',
            ];
        });
    }

    /**
     * Indicate that the household is abandoned.
     */
    public function abandoned(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'abandoned',
                'notes' => 'Household appears to be abandoned',
            ];
        });
    }

    /**
     * Create a household for a specific barangay.
     */
    public function forBarangay(int $barangayId): static
    {
        return $this->state(function (array $attributes) use ($barangayId) {
            return [
                'barangay_id' => $barangayId,
                'household_id' => Household::generateHouseholdId($barangayId),
            ];
        });
    }

    /**
     * Create a household in a specific zone.
     */
    public function inZone(int $zone): static
    {
        return $this->state(function (array $attributes) use ($zone) {
            return [
                'zone' => $zone,
            ];
        });
    }
}
