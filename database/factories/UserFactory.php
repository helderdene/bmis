<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Barangay;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Available departments for government users.
     */
    protected $departments = [
        'Barangay Office',
        'Social Services',
        'Health Services',
        'Education Department',
        'Public Safety',
        'Environmental Management',
        'Finance Office',
        'Records Management',
        'IT Department',
        'Mayor\'s Office'
    ];

    /**
     * Available positions by user type.
     */
    protected $positions = [
        'Data Entry Clerk',
        'Records Officer',
        'Administrative Assistant',
        'Information Officer',
        'Community Relations Officer',
        'Barangay Secretary',
        'Department Supervisor',
        'Senior Administrative Officer',
        'Program Coordinator',
        'Division Chief',
        'Assistant Department Head',
        'Regional Coordinator',
        'City Administrator',
        'Department Manager',
        'Executive Assistant',
        'System Administrator',
        'IT Director',
        'Department Head'
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $firstName = fake()->firstName();
        $lastName = fake()->lastName();
        $middleName = fake()->optional(0.7)->lastName();
        
        // Build full name
        $nameParts = array_filter([$firstName, $middleName, $lastName]);
        $fullName = implode(' ', $nameParts);

        return [
            'name' => $fullName,
            'first_name' => $firstName,
            'middle_name' => $middleName,
            'last_name' => $lastName,
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => fake()->optional(0.8)->dateTimeThisYear(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'position' => fake()->randomElement($this->positions),
            'department' => fake()->randomElement($this->departments),
            'phone' => '+63 9' . fake()->numerify('## ### ####'),
            'barangay_code' => fake()->optional(0.9)->randomElement(
                Barangay::pluck('code')->toArray() ?: ['MNL-001']
            ),
            'is_active' => fake()->boolean(70), // 70% active by default
            'last_login_at' => fake()->optional(0.6)->dateTimeThisMonth(),
            'must_change_password' => fake()->boolean(30), // 30% need password change
            'password_changed_at' => fake()->optional(0.8)->dateTimeThisYear(),
            'two_factor_enabled' => fake()->boolean(20), // 20% have 2FA enabled
            'approved_at' => fake()->optional(0.8)->dateTimeThisYear(),
            'notes' => fake()->optional(0.3)->sentence(),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Create a user with encoder role characteristics.
     */
    public function encoder(): static
    {
        return $this->state(fn (array $attributes) => [
            'position' => fake()->randomElement([
                'Data Entry Clerk',
                'Records Officer',
                'Administrative Assistant',
                'Information Officer',
                'Community Relations Officer'
            ]),
            'department' => fake()->randomElement([
                'Barangay Office',
                'Records Management',
                'Social Services'
            ]),
            'is_active' => true,
            'approved_at' => now(),
            'must_change_password' => false,
        ]);
    }

    /**
     * Create a user with approver role characteristics.
     */
    public function approver(): static
    {
        return $this->state(fn (array $attributes) => [
            'position' => fake()->randomElement([
                'Barangay Secretary',
                'Department Supervisor',
                'Senior Administrative Officer',
                'Program Coordinator',
                'Division Chief'
            ]),
            'department' => fake()->randomElement([
                'Barangay Office',
                'Social Services',
                'Health Services',
                'Public Safety'
            ]),
            'is_active' => true,
            'approved_at' => now(),
            'two_factor_enabled' => fake()->boolean(40), // Higher 2FA adoption
            'must_change_password' => false,
        ]);
    }

    /**
     * Create a user with admin role characteristics.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'position' => fake()->randomElement([
                'Assistant Department Head',
                'Regional Coordinator',
                'City Administrator',
                'Department Manager',
                'Executive Assistant'
            ]),
            'department' => fake()->randomElement([
                'Mayor\'s Office',
                'City Administrator',
                'Regional Office'
            ]),
            'barangay_code' => null, // Admins may not be tied to specific barangay
            'is_active' => true,
            'approved_at' => now(),
            'two_factor_enabled' => fake()->boolean(60), // Even higher 2FA adoption
            'must_change_password' => false,
        ]);
    }

    /**
     * Create a user with super admin role characteristics.
     */
    public function superAdmin(): static
    {
        return $this->state(fn (array $attributes) => [
            'position' => fake()->randomElement([
                'System Administrator',
                'IT Director',
                'Department Head',
                'Regional Director'
            ]),
            'department' => 'IT Department',
            'barangay_code' => null, // Super admins not tied to specific barangay
            'is_active' => true,
            'approved_at' => now(),
            'email_verified_at' => now(),
            'two_factor_enabled' => true, // Always have 2FA
            'must_change_password' => false,
            'password_changed_at' => now(),
        ]);
    }

    /**
     * Create a user that needs approval.
     */
    public function pendingApproval(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
            'approved_at' => null,
            'must_change_password' => true,
        ]);
    }

    /**
     * Create an active and approved user.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
            'approved_at' => now(),
            'email_verified_at' => now(),
            'must_change_password' => false,
        ]);
    }

    /**
     * Create a user assigned to a specific barangay.
     */
    public function forBarangay(string $barangayCode): static
    {
        return $this->state(fn (array $attributes) => [
            'barangay_code' => $barangayCode,
        ]);
    }
}
