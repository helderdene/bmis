<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Barangay;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Creates sample users for testing the BMIS role system.
     */
    public function run(): void
    {
        $this->command->info('Creating sample users for BMIS...');

        // Get some barangay codes for assignment
        $barangays = Barangay::limit(5)->pluck('code')->toArray();
        $sampleBarangay = $barangays[0] ?? 'MNL-1';

        // 1. Super Admin - System Administrator
        $superAdmin = User::create([
            'name' => 'System Administrator',
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@bmis.test',
            'password' => Hash::make('admin123!'),
            'position' => 'System Administrator',
            'department' => 'IT Department',
            'phone' => '+63 917 123 4567',
            'is_active' => true,
            'email_verified_at' => now(),
            'approved_at' => now(),
            'password_changed_at' => now(),
            'must_change_password' => false,
        ]);
        $superAdmin->assignRole('super_admin');

        // 2. City Admin - Manila City Administrator
        $cityAdmin = User::create([
            'name' => 'Maria Santos',
            'first_name' => 'Maria',
            'last_name' => 'Santos',
            'middle_name' => 'Cruz',
            'email' => 'maria.santos@manila.gov.ph',
            'password' => Hash::make('admin123!'),
            'position' => 'City Administrator',
            'department' => 'Manila City Hall',
            'phone' => '+63 917 234 5678',
            'is_active' => true,
            'email_verified_at' => now(),
            'approved_at' => now(),
            'approved_by' => $superAdmin->id,
            'password_changed_at' => now(),
            'must_change_password' => false,
        ]);
        $cityAdmin->assignRole('admin');

        // 3. Barangay Approver - Senior Barangay Official
        $approver = User::create([
            'name' => 'Juan Dela Cruz',
            'first_name' => 'Juan',
            'last_name' => 'Dela Cruz',
            'middle_name' => 'Martinez',
            'email' => 'juan.delacruz@bmis.test',
            'password' => Hash::make('approver123!'),
            'position' => 'Barangay Secretary',
            'department' => 'Barangay Administration',
            'phone' => '+63 917 345 6789',
            'barangay_code' => $sampleBarangay,
            'is_active' => true,
            'email_verified_at' => now(),
            'approved_at' => now(),
            'approved_by' => $cityAdmin->id,
            'password_changed_at' => now(),
            'must_change_password' => false,
        ]);
        $approver->assignRole('approver');

        // 4. Data Encoder - Regular Staff
        $encoder = User::create([
            'name' => 'Ana Reyes',
            'first_name' => 'Ana',
            'last_name' => 'Reyes',
            'middle_name' => 'Garcia',
            'email' => 'ana.reyes@bmis.test',
            'password' => Hash::make('encoder123!'),
            'position' => 'Data Entry Clerk',
            'department' => 'Records Management',
            'phone' => '+63 917 456 7890',
            'barangay_code' => $sampleBarangay,
            'is_active' => true,
            'email_verified_at' => now(),
            'approved_at' => now(),
            'approved_by' => $approver->id,
            'password_changed_at' => now(),
            'must_change_password' => false,
        ]);
        $encoder->assignRole('encoder');

        // 5. Pending User - Needs Approval
        $pendingUser = User::create([
            'name' => 'Pedro Silva',
            'first_name' => 'Pedro',
            'last_name' => 'Silva',
            'email' => 'pedro.silva@bmis.test',
            'password' => Hash::make('pending123!'),
            'position' => 'Assistant Clerk',
            'department' => 'Barangay Office',
            'phone' => '+63 917 567 8901',
            'barangay_code' => $sampleBarangay,
            'is_active' => false,
            'email_verified_at' => now(),
            'must_change_password' => true,
        ]);
        $pendingUser->assignRole('encoder');

        // 6. Another Barangay User (different barangay)
        if (count($barangays) > 1) {
            $otherBarangayUser = User::create([
                'name' => 'Luz Fernandez',
                'first_name' => 'Luz',
                'last_name' => 'Fernandez',
                'email' => 'luz.fernandez@bmis.test',
                'password' => Hash::make('encoder123!'),
                'position' => 'Barangay Clerk',
                'department' => 'Records Office',
                'phone' => '+63 917 678 9012',
                'barangay_code' => $barangays[1],
                'is_active' => true,
                'email_verified_at' => now(),
                'approved_at' => now(),
                'approved_by' => $cityAdmin->id,
                'password_changed_at' => now(),
                'must_change_password' => false,
            ]);
            $otherBarangayUser->assignRole('encoder');
        }

        $this->command->info('✓ Sample users created successfully:');
        $this->command->line('  📧 Super Admin: admin@bmis.test (Password: admin123!)');
        $this->command->line('  📧 City Admin: maria.santos@manila.gov.ph (Password: admin123!)');
        $this->command->line('  📧 Approver: juan.delacruz@bmis.test (Password: approver123!)');
        $this->command->line('  📧 Encoder: ana.reyes@bmis.test (Password: encoder123!)');
        $this->command->line('  📧 Pending: pedro.silva@bmis.test (Password: pending123!) - Needs approval');
        
        if (count($barangays) > 1) {
            $this->command->line('  📧 Other Barangay: luz.fernandez@bmis.test (Password: encoder123!)');
        }

        $this->command->newLine();
        $this->command->comment('Use these credentials to test different role access levels.');
        $this->command->comment('Visit /login to access the system.');
    }
}
