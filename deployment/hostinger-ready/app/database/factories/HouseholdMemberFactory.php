<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\HouseholdMember;
use App\Models\Household;
use App\Models\Inhabitant;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\HouseholdMember>
 */
class HouseholdMemberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $relationshipWeights = [
            'head' => 5,
            'spouse' => 20,
            'partner' => 5,
            'child' => 50,
            'parent' => 8,
            'sibling' => 5,
            'grandparent' => 2,
            'grandchild' => 3,
            'other_relative' => 2,
        ];
        
        $relationship = $this->faker->randomElement(array_keys($relationshipWeights));
        
        return [
            'household_id' => Household::factory(),
            'inhabitant_id' => Inhabitant::factory(),
            'relationship_to_head' => $relationship,
            'date_joined' => $this->faker->dateTimeBetween('-10 years', '-1 month'),
            'date_left' => $this->faker->optional(0.05)->dateTimeBetween('-1 year', 'now'), // 5% have left
            'status' => function (array $attributes) {
                return $attributes['date_left'] ? 'moved_out' : $this->faker->randomElement([
                    'active' => 85,
                    'temporary' => 10,
                    'inactive' => 5
                ]);
            },
            'is_primary_residence' => $this->faker->boolean(85), // 85% primary residence
            'notes' => $this->faker->optional(0.15)->sentence(),
            'created_by' => User::factory(),
            'updated_by' => function (array $attributes) {
                return $this->faker->optional(0.3)->randomElement([null, $attributes['created_by']]);
            },
        ];
    }

    /**
     * Indicate that this member is the head of household.
     */
    public function head(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'relationship_to_head' => 'head',
                'status' => 'active',
                'is_primary_residence' => true,
                'date_left' => null,
            ];
        });
    }

    /**
     * Indicate that this member is a spouse.
     */
    public function spouse(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'relationship_to_head' => 'spouse',
                'status' => 'active',
                'is_primary_residence' => true,
                'date_left' => null,
            ];
        });
    }

    /**
     * Indicate that this member is a partner.
     */
    public function partner(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'relationship_to_head' => 'partner',
                'status' => 'active',
                'is_primary_residence' => true,
                'date_left' => null,
            ];
        });
    }

    /**
     * Indicate that this member is a child.
     */
    public function child(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'relationship_to_head' => 'child',
                'status' => 'active',
                'is_primary_residence' => true,
                'date_left' => null,
            ];
        });
    }

    /**
     * Indicate that this member is a parent.
     */
    public function parent(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'relationship_to_head' => 'parent',
                'status' => 'active',
                'is_primary_residence' => true,
                'date_left' => null,
            ];
        });
    }

    /**
     * Indicate that this member is a sibling.
     */
    public function sibling(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'relationship_to_head' => 'sibling',
                'status' => 'active',
                'is_primary_residence' => true,
                'date_left' => null,
            ];
        });
    }

    /**
     * Indicate that this member is a grandparent.
     */
    public function grandparent(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'relationship_to_head' => 'grandparent',
                'status' => 'active',
                'is_primary_residence' => true,
                'date_left' => null,
            ];
        });
    }

    /**
     * Indicate that this member is a grandchild.
     */
    public function grandchild(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'relationship_to_head' => 'grandchild',
                'status' => 'active',
                'is_primary_residence' => true,
                'date_left' => null,
            ];
        });
    }

    /**
     * Indicate that this member is a stepchild.
     */
    public function stepchild(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'relationship_to_head' => 'stepchild',
                'status' => 'active',
                'is_primary_residence' => true,
                'date_left' => null,
            ];
        });
    }

    /**
     * Indicate that this member is an adopted child.
     */
    public function adoptedChild(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'relationship_to_head' => 'adopted_child',
                'status' => 'active',
                'is_primary_residence' => true,
                'date_left' => null,
            ];
        });
    }

    /**
     * Indicate that this member is a foster child.
     */
    public function fosterChild(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'relationship_to_head' => 'foster_child',
                'status' => 'active',
                'is_primary_residence' => true,
                'date_left' => null,
            ];
        });
    }

    /**
     * Indicate that this member is a boarder.
     */
    public function boarder(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'relationship_to_head' => 'boarder',
                'status' => 'active',
                'is_primary_residence' => $this->faker->boolean(60), // 60% primary residence for boarders
                'date_left' => null,
            ];
        });
    }

    /**
     * Indicate that this member is a domestic helper.
     */
    public function domesticHelper(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'relationship_to_head' => 'domestic_helper',
                'status' => 'active',
                'is_primary_residence' => $this->faker->boolean(70), // 70% primary residence for helpers
                'date_left' => null,
            ];
        });
    }

    /**
     * Indicate that this member is a caregiver.
     */
    public function caregiver(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'relationship_to_head' => 'caregiver',
                'status' => 'active',
                'is_primary_residence' => $this->faker->boolean(50), // 50% primary residence for caregivers
                'date_left' => null,
            ];
        });
    }

    /**
     * Indicate that this member has moved out.
     */
    public function movedOut(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'moved_out',
                'date_left' => $this->faker->dateTimeBetween('-2 years', 'now'),
                'notes' => 'Member moved out of household',
            ];
        });
    }

    /**
     * Indicate that this member is temporary.
     */
    public function temporary(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'temporary',
                'is_primary_residence' => false,
                'notes' => 'Temporary member',
            ];
        });
    }

    /**
     * Indicate that this is not the member's primary residence.
     */
    public function secondaryResidence(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'is_primary_residence' => false,
                'notes' => 'Secondary residence',
            ];
        });
    }

    /**
     * Create a household member for a specific household.
     */
    public function forHousehold(int $householdId): static
    {
        return $this->state(function (array $attributes) use ($householdId) {
            return [
                'household_id' => $householdId,
            ];
        });
    }

    /**
     * Create a household member for a specific inhabitant.
     */
    public function forInhabitant(int $inhabitantId): static
    {
        return $this->state(function (array $attributes) use ($inhabitantId) {
            return [
                'inhabitant_id' => $inhabitantId,
            ];
        });
    }

    /**
     * Create a household member with a specific relationship.
     */
    public function withRelationship(string $relationship): static
    {
        return $this->state(function (array $attributes) use ($relationship) {
            return [
                'relationship_to_head' => $relationship,
            ];
        });
    }
}
