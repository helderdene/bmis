<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Sets up the BMIS four-tier role hierarchy and permissions system.
     */
    public function run(): void
    {
        $this->command->info('Setting up BMIS role-based permission system...');

        // Clear cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions first
        $this->createPermissions();

        // Create roles and assign permissions
        $this->createRoles();

        $this->command->info('✓ Role-based permission system configured successfully');
    }

    /**
     * Create all permissions for the BMIS system.
     */
    private function createPermissions(): void
    {
        $this->command->info('Creating permissions...');

        $permissions = [
            // Inhabitant/Resident Management
            'inhabitants.view' => 'View resident profiles',
            'inhabitants.create' => 'Create new resident profiles',
            'inhabitants.edit' => 'Edit resident profiles',
            'inhabitants.delete' => 'Delete resident profiles',
            'inhabitants.import' => 'Import residents from CSV/Excel',
            'inhabitants.export' => 'Export resident data',

            // Household Management
            'households.view' => 'View household information',
            'households.create' => 'Create household records',
            'households.edit' => 'Edit household information',
            'households.delete' => 'Delete household records',
            'households.export' => 'Export household data',

            // Officials Management
            'officials.view' => 'View barangay officials',
            'officials.create' => 'Add barangay officials',
            'officials.edit' => 'Edit official information',
            'officials.delete' => 'Remove officials',

            // Reports and Analytics
            'reports.view' => 'View reports and analytics',
            'reports.generate' => 'Generate custom reports',
            'reports.export' => 'Export reports to PDF/Excel',
            'reports.all_barangays' => 'Access reports from all barangays',

            // User Management
            'users.view' => 'View user accounts',
            'users.create' => 'Create new user accounts',
            'users.edit' => 'Edit user information',
            'users.delete' => 'Delete user accounts',
            'users.approve' => 'Approve new user registrations',
            'users.roles' => 'Manage user roles and permissions',

            // System Administration
            'system.settings' => 'Access system settings',
            'system.logs' => 'View system and audit logs',
            'system.backup' => 'Create and restore backups',
            'system.maintenance' => 'System maintenance mode',

            // Data Privacy and Compliance
            'privacy.access_sensitive' => 'Access sensitive personal data',
            'privacy.anonymize' => 'Anonymize personal data',
            'privacy.delete_permanent' => 'Permanently delete data',
            'privacy.audit' => 'View data access audit trails',

            // Barangay-specific permissions
            'barangay.manage_own' => 'Manage own barangay data',
            'barangay.manage_all' => 'Manage all barangay data',
            'barangay.assign_users' => 'Assign users to barangays',

            // File and Document Management
            'files.upload' => 'Upload files and documents',
            'files.download' => 'Download files and documents',
            'files.manage' => 'Manage file storage and organization',

            // Program/Benefits Management
            'programs.view' => 'View benefit programs',
            'programs.create' => 'Create new benefit programs',
            'programs.edit' => 'Edit benefit programs',
            'programs.delete' => 'Delete benefit programs',
            'programs.manage_all' => 'Manage all benefit programs',

            // Beneficiary Management
            'beneficiaries.view' => 'View program beneficiaries',
            'beneficiaries.register' => 'Register inhabitants to programs',
            'beneficiaries.edit' => 'Edit beneficiary information',
            'beneficiaries.approve' => 'Approve beneficiary applications',
            'beneficiaries.reject' => 'Reject beneficiary applications',
            'beneficiaries.export' => 'Export beneficiary lists',

            // Benefit Distribution Management
            'distributions.view' => 'View benefit distributions',
            'distributions.create' => 'Create benefit distributions',
            'distributions.mark_distributed' => 'Mark benefits as distributed',
            'distributions.mark_received' => 'Mark benefits as received',
            'distributions.verify' => 'Verify benefit distributions',
            'distributions.export' => 'Export distribution reports',
            'distributions.manage_batch' => 'Manage batch distributions',
        ];

        foreach ($permissions as $name => $description) {
            Permission::firstOrCreate([
                'name' => $name,
                'guard_name' => 'web',
            ]);
        }

        $this->command->line('✓ ' . count($permissions) . ' permissions created');
    }

    /**
     * Create roles and assign appropriate permissions.
     */
    private function createRoles(): void
    {
        $this->command->info('Creating roles...');

        // 1. ENCODER ROLE - Barangay-level data entry staff
        $encoder = Role::firstOrCreate([
            'name' => 'encoder',
            'guard_name' => 'web',
        ]);

        $encoder->syncPermissions([
            'inhabitants.view',
            'inhabitants.create',
            'inhabitants.edit',
            'households.view',
            'households.create',
            'households.edit',
            'officials.view',
            'reports.view',
            'barangay.manage_own',
            'files.upload',
            'files.download',
            // Benefits-related permissions for encoders
            'programs.view',
            'beneficiaries.view',
            'beneficiaries.register',
            'beneficiaries.edit',
            'distributions.view',
            'distributions.mark_received',
        ]);

        // 2. APPROVER ROLE - Senior staff with approval and multi-barangay oversight
        $approver = Role::firstOrCreate([
            'name' => 'approver',
            'guard_name' => 'web',
        ]);

        $approver->syncPermissions([
            // All encoder permissions plus:
            'inhabitants.view',
            'inhabitants.create',
            'inhabitants.edit',
            'inhabitants.delete',
            'inhabitants.import',
            'inhabitants.export',
            'households.view',
            'households.create',
            'households.edit',
            'households.delete',
            'households.export',
            'officials.view',
            'officials.create',
            'officials.edit',
            'reports.view',
            'reports.generate',
            'reports.export',
            'users.view',
            'users.approve',
            'barangay.manage_own',
            'privacy.access_sensitive',
            'files.upload',
            'files.download',
            'files.manage',
            // Benefits-related permissions for approvers (verifiers)
            'programs.view',
            'beneficiaries.view',
            'beneficiaries.register',
            'beneficiaries.edit',
            'beneficiaries.approve',
            'beneficiaries.reject',
            'beneficiaries.export',
            'distributions.view',
            'distributions.create',
            'distributions.mark_distributed',
            'distributions.mark_received',
            'distributions.verify',
            'distributions.export',
            'distributions.manage_batch',
        ]);

        // 3. ADMIN ROLE - City/regional management with broad access
        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $admin->syncPermissions([
            // All approver permissions plus:
            'inhabitants.view',
            'inhabitants.create',
            'inhabitants.edit',
            'inhabitants.delete',
            'inhabitants.import',
            'inhabitants.export',
            'households.view',
            'households.create',
            'households.edit',
            'households.delete',
            'households.export',
            'officials.view',
            'officials.create',
            'officials.edit',
            'officials.delete',
            'reports.view',
            'reports.generate',
            'reports.export',
            'reports.all_barangays',
            'users.view',
            'users.create',
            'users.edit',
            'users.approve',
            'users.roles',
            'system.logs',
            'barangay.manage_all',
            'barangay.assign_users',
            'privacy.access_sensitive',
            'privacy.anonymize',
            'privacy.audit',
            'files.upload',
            'files.download',
            'files.manage',
            // Full benefits management for admins
            'programs.view',
            'programs.create',
            'programs.edit',
            'programs.delete',
            'programs.manage_all',
            'beneficiaries.view',
            'beneficiaries.register',
            'beneficiaries.edit',
            'beneficiaries.approve',
            'beneficiaries.reject',
            'beneficiaries.export',
            'distributions.view',
            'distributions.create',
            'distributions.mark_distributed',
            'distributions.mark_received',
            'distributions.verify',
            'distributions.export',
            'distributions.manage_batch',
        ]);

        // 4. SUPER ADMIN ROLE - System-wide access and administration
        $superAdmin = Role::firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'web',
        ]);

        // Super admin gets all permissions
        $allPermissions = Permission::all();
        $superAdmin->syncPermissions($allPermissions);

        $this->command->line('✓ Four-tier role hierarchy created:');
        $this->command->line('  • Encoder: Barangay-level data entry (' . $encoder->permissions->count() . ' permissions)');
        $this->command->line('  • Approver: Multi-barangay oversight (' . $approver->permissions->count() . ' permissions)');
        $this->command->line('  • Admin: City/regional management (' . $admin->permissions->count() . ' permissions)');
        $this->command->line('  • Super Admin: System-wide administration (' . $superAdmin->permissions->count() . ' permissions)');
    }
}
