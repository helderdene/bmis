<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Barangay;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class GenerateUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:generate 
                            {count=10 : Number of users to generate}
                            {--role= : Specific role to assign (encoder, approver, admin, super_admin)}
                            {--barangay= : Specific barangay code to assign users to}
                            {--department= : Specific department}
                            {--verified : Mark users as email verified}
                            {--approved : Mark users as approved and active}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate users for the BMIS system with government-specific fields and roles';

    /**
     * Available roles for user generation.
     */
    protected $availableRoles = ['encoder', 'approver', 'admin', 'super_admin'];

    /**
     * Available departments.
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
     * Available positions by role.
     */
    protected $positionsByRole = [
        'encoder' => [
            'Data Entry Clerk',
            'Records Officer',
            'Administrative Assistant',
            'Information Officer',
            'Community Relations Officer'
        ],
        'approver' => [
            'Barangay Secretary',
            'Department Supervisor',
            'Senior Administrative Officer',
            'Program Coordinator',
            'Division Chief'
        ],
        'admin' => [
            'Assistant Department Head',
            'Regional Coordinator',
            'City Administrator',
            'Department Manager',
            'Executive Assistant'
        ],
        'super_admin' => [
            'System Administrator',
            'IT Director',
            'Department Head',
            'City Mayor',
            'Regional Director'
        ]
    ];

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = (int) $this->argument('count');
        $specificRole = $this->option('role');
        $specificBarangay = $this->option('barangay');
        $specificDepartment = $this->option('department');
        $verified = $this->option('verified');
        $approved = $this->option('approved');

        // Validate role if specified
        if ($specificRole && !in_array($specificRole, $this->availableRoles)) {
            $this->error("Invalid role. Available roles: " . implode(', ', $this->availableRoles));
            return 1;
        }

        // Validate barangay if specified
        if ($specificBarangay && !Barangay::where('code', $specificBarangay)->exists()) {
            $this->error("Barangay code '{$specificBarangay}' not found.");
            return 1;
        }

        // Get available barangays
        $barangays = Barangay::pluck('code')->toArray();
        if (empty($barangays)) {
            $this->error('No barangays found. Please run barangay seeders first.');
            return 1;
        }

        // Check if roles exist
        $existingRoles = Role::whereIn('name', $this->availableRoles)->pluck('name')->toArray();
        if (empty($existingRoles)) {
            $this->error('No roles found. Please run role seeders first.');
            return 1;
        }

        $this->info("Generating {$count} users...");
        $this->newLine();

        $progressBar = $this->output->createProgressBar($count);
        $progressBar->start();

        $generatedUsers = [];

        for ($i = 0; $i < $count; $i++) {
            $user = $this->generateUser(
                $specificRole,
                $specificBarangay ?: fake()->randomElement($barangays),
                $specificDepartment,
                $verified,
                $approved
            );

            if ($user) {
                $generatedUsers[] = $user;
            }

            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine(2);

        // Display summary
        $this->displaySummary($generatedUsers);

        return 0;
    }

    /**
     * Generate a single user.
     */
    protected function generateUser($specificRole = null, $barangayCode = null, $specificDepartment = null, $verified = false, $approved = false)
    {
        $role = $specificRole ?: fake()->randomElement($this->availableRoles);
        $department = $specificDepartment ?: fake()->randomElement($this->departments);
        $position = fake()->randomElement($this->positionsByRole[$role]);
        
        $firstName = fake()->firstName();
        $lastName = fake()->lastName();
        $middleName = fake()->optional(0.7)->lastName();
        
        // Build full name
        $nameParts = array_filter([$firstName, $middleName, $lastName]);
        $fullName = implode(' ', $nameParts);

        // Generate email based on name and role
        $emailBase = strtolower($firstName . '.' . $lastName);
        $emailBase = preg_replace('/[^a-z0-9.]/', '', $emailBase);
        $email = $emailBase . '@bmis.test';
        
        // Ensure unique email
        $counter = 1;
        while (User::where('email', $email)->exists()) {
            $email = $emailBase . $counter . '@bmis.test';
            $counter++;
        }

        try {
            $user = User::create([
                'name' => $fullName,
                'first_name' => $firstName,
                'middle_name' => $middleName,
                'last_name' => $lastName,
                'email' => $email,
                'password' => Hash::make('password'), // Default password
                'position' => $position,
                'department' => $department,
                'phone' => '+63 9' . fake()->numerify('## ### ####'),
                'barangay_code' => $barangayCode,
                'is_active' => $approved,
                'email_verified_at' => $verified ? now() : null,
                'approved_at' => $approved ? now() : null,
                'password_changed_at' => now(),
                'must_change_password' => !$approved, // Approved users don't need to change password immediately
                'notes' => fake()->optional(0.3)->sentence(),
            ]);

            // Assign role
            $user->assignRole($role);

            return [
                'user' => $user,
                'role' => $role,
                'email' => $email,
                'password' => 'password'
            ];

        } catch (\Exception $e) {
            $this->error("Failed to create user: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Display generation summary.
     */
    protected function displaySummary(array $generatedUsers)
    {
        if (empty($generatedUsers)) {
            $this->error('No users were generated.');
            return;
        }

        $this->info('✅ Successfully generated ' . count($generatedUsers) . ' users');
        $this->newLine();

        // Group by role
        $roleGroups = [];
        foreach ($generatedUsers as $userData) {
            $role = $userData['role'];
            if (!isset($roleGroups[$role])) {
                $roleGroups[$role] = [];
            }
            $roleGroups[$role][] = $userData;
        }

        // Display by role
        foreach ($roleGroups as $role => $users) {
            $this->line("<fg=yellow>📋 Role: {$role}</fg=yellow> (" . count($users) . " users)");
            
            $table = [];
            foreach ($users as $userData) {
                $user = $userData['user'];
                $table[] = [
                    $user->display_name,
                    $userData['email'],
                    $user->position,
                    $user->department,
                    $user->barangay_code ?: 'N/A',
                    $user->is_active ? '✅ Active' : '⏳ Pending'
                ];
            }

            $this->table(
                ['Name', 'Email', 'Position', 'Department', 'Barangay', 'Status'],
                $table
            );
            $this->newLine();
        }

        // Show login information
        $this->line('<fg=green>🔑 Login Information:</fg=green>');
        $this->line('Default password for all users: <fg=yellow>password</fg=yellow>');
        $this->line('Users can login at: <fg=cyan>' . config('app.url') . '/login</fg=cyan>');
        
        if ($this->generatedApprovedUsers($generatedUsers)) {
            $this->newLine();
            $this->line('<fg=green>✅ Approved users can login immediately</fg=green>');
        }
        
        if ($this->generatedUnapprovedUsers($generatedUsers)) {
            $this->newLine();
            $this->line('<fg=yellow>⏳ Unapproved users need admin approval before login</fg=yellow>');
        }
    }

    /**
     * Check if any approved users were generated.
     */
    protected function generatedApprovedUsers(array $generatedUsers): bool
    {
        foreach ($generatedUsers as $userData) {
            if ($userData['user']->is_active) {
                return true;
            }
        }
        return false;
    }

    /**
     * Check if any unapproved users were generated.
     */
    protected function generatedUnapprovedUsers(array $generatedUsers): bool
    {
        foreach ($generatedUsers as $userData) {
            if (!$userData['user']->is_active) {
                return true;
            }
        }
        return false;
    }
}