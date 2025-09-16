<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Barangay;
use Spatie\Permission\Models\Role;

class BulkUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Creates bulk users for testing with different roles distributed across barangays.
     */
    public function run(): void
    {
        $this->command->info('Creating bulk users for BMIS testing...');

        // Check if roles exist
        $roles = Role::whereIn('name', ['encoder', 'approver', 'admin', 'super_admin'])->get();
        if ($roles->count() < 4) {
            $this->command->error('Missing roles. Please run the role seeder first.');
            return;
        }

        // Get available barangays
        $barangays = Barangay::limit(10)->get();
        if ($barangays->isEmpty()) {
            $this->command->error('No barangays found. Please run the barangay seeder first.');
            return;
        }

        $this->command->newLine();

        // Create Super Admins (2-3 users)
        $this->createRoleUsers('super_admin', 2, 'Super Administrators');

        // Create Admins (3-5 users) - not tied to specific barangays
        $this->createRoleUsers('admin', 4, 'City Administrators');

        // Create Approvers (8-12 users) - some for each barangay
        $this->createBarangayUsers('approver', 10, 'Barangay Approvers', $barangays);

        // Create Encoders (15-25 users) - distributed across barangays
        $this->createBarangayUsers('encoder', 20, 'Data Entry Staff', $barangays);

        // Create some pending approval users
        $this->createPendingUsers(5);

        $this->command->newLine();
        $this->command->info('✅ Bulk user generation completed successfully!');
        
        // Display summary
        $this->displaySummary();
    }

    /**
     * Create users for a specific role.
     */
    protected function createRoleUsers(string $roleName, int $count, string $description): void
    {
        $this->command->line("Creating {$count} {$description}...");

        $factoryMethod = $roleName === 'super_admin' ? 'superAdmin' : $roleName;
        
        $users = User::factory()
            ->count($count)
            ->{$factoryMethod}()
            ->create();

        foreach ($users as $user) {
            $user->assignRole($roleName);
        }

        $this->command->line("✓ Created {$count} {$description}");
    }

    /**
     * Create users distributed across barangays.
     */
    protected function createBarangayUsers(string $roleName, int $count, string $description, $barangays): void
    {
        $this->command->line("Creating {$count} {$description} across barangays...");

        $usersPerBarangay = intval($count / $barangays->count());
        $remainingUsers = $count % $barangays->count();

        foreach ($barangays as $index => $barangay) {
            $currentCount = $usersPerBarangay;
            
            // Distribute remaining users to first few barangays
            if ($index < $remainingUsers) {
                $currentCount++;
            }

            if ($currentCount > 0) {
            $factoryMethod = $roleName === 'super_admin' ? 'superAdmin' : $roleName;
            
            $users = User::factory()
                ->count($currentCount)
                ->{$factoryMethod}()
                ->forBarangay($barangay->code)
                ->create();

                foreach ($users as $user) {
                    $user->assignRole($roleName);
                }
            }
        }

        $this->command->line("✓ Created {$count} {$description} across " . $barangays->count() . " barangays");
    }

    /**
     * Create users pending approval.
     */
    protected function createPendingUsers(int $count): void
    {
        $this->command->line("Creating {$count} users pending approval...");

        $barangays = Barangay::limit(5)->get();
        
        $users = User::factory()
            ->count($count)
            ->pendingApproval()
            ->create();

        // Assign random roles and barangays to pending users
        foreach ($users as $user) {
            $role = fake()->randomElement(['encoder', 'approver']);
            $user->assignRole($role);
            
            if ($barangays->isNotEmpty()) {
                $user->update(['barangay_code' => $barangays->random()->code]);
            }
        }

        $this->command->line("✓ Created {$count} users pending approval");
    }

    /**
     * Display generation summary.
     */
    protected function displaySummary(): void
    {
        $this->command->newLine();
        $this->command->line('<fg=cyan>📊 User Generation Summary:</fg=cyan>');

        $totalUsers = User::count();
        $activeUsers = User::where('is_active', true)->count();
        $pendingUsers = User::where('is_active', false)->count();

        $this->command->table(
            ['Metric', 'Count'],
            [
                ['Total Users', $totalUsers],
                ['Active Users', $activeUsers],
                ['Pending Approval', $pendingUsers],
                ['---', '---'],
                ['Super Admins', User::role('super_admin')->count()],
                ['Admins', User::role('admin')->count()],
                ['Approvers', User::role('approver')->count()],
                ['Encoders', User::role('encoder')->count()],
            ]
        );

        $this->command->newLine();
        $this->command->line('<fg=green>🔑 Default Login Information:</fg=green>');
        $this->command->line('Password for all users: <fg=yellow>password</fg=yellow>');
        $this->command->line('Login URL: <fg=cyan>' . config('app.url') . '/login</fg=cyan>');
        
        $this->command->newLine();
        $this->command->line('<fg=yellow>💡 Sample Users by Role:</fg=yellow>');
        
        // Show sample users for each role
        foreach (['super_admin', 'admin', 'approver', 'encoder'] as $role) {
            $sampleUser = User::role($role)->active()->first();
            if ($sampleUser) {
                $status = $sampleUser->is_active ? '✅' : '⏳';
                $barangay = $sampleUser->barangay_code ?: 'All';
                $this->command->line("  {$role}: {$sampleUser->email} {$status} ({$barangay})");
            }
        }

        if ($pendingUsers > 0) {
            $this->command->newLine();
            $this->command->line('<fg=yellow>⚠️  Note: ' . $pendingUsers . ' users need admin approval before they can login</fg=yellow>');
        }
    }
}