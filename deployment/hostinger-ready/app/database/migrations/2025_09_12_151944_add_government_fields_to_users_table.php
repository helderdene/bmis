<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Name fields (split from single 'name' field)
            $table->string('first_name')->nullable()->after('name');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('middle_name')->nullable()->after('last_name');
            
            // Government position information
            $table->string('position')->nullable()->after('email');
            $table->string('department')->nullable()->after('position');
            $table->string('phone')->nullable()->after('department');
            
            // Barangay assignment
            $table->string('barangay_code')->nullable()->after('phone');
            $table->foreign('barangay_code')->references('code')->on('barangays')->onDelete('set null');
            $table->index('barangay_code');
            
            // Account status and security
            $table->boolean('is_active')->default(false)->after('barangay_code');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
            $table->boolean('must_change_password')->default(true)->after('last_login_at');
            $table->timestamp('password_changed_at')->nullable()->after('must_change_password');
            
            // Two-factor authentication
            $table->boolean('two_factor_enabled')->default(false)->after('password_changed_at');
            $table->text('two_factor_secret')->nullable()->after('two_factor_enabled');
            $table->text('two_factor_recovery_codes')->nullable()->after('two_factor_secret');
            
            // Approval workflow
            $table->timestamp('approved_at')->nullable()->after('two_factor_recovery_codes');
            $table->unsignedBigInteger('approved_by')->nullable()->after('approved_at');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
            
            // Administrative notes
            $table->text('notes')->nullable()->after('approved_by');
            
            // Soft deletes for audit trail
            $table->softDeletes()->after('notes');
            
            // Indexes for performance
            $table->index('is_active');
            $table->index('approved_at');
            $table->index(['barangay_code', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop foreign keys first
            $table->dropForeign(['barangay_code']);
            $table->dropForeign(['approved_by']);
            
            // Drop indexes
            $table->dropIndex(['barangay_code']);
            $table->dropIndex(['is_active']);
            $table->dropIndex(['approved_at']);
            $table->dropIndex(['barangay_code', 'is_active']);
            
            // Drop columns
            $table->dropColumn([
                'first_name',
                'last_name', 
                'middle_name',
                'position',
                'department',
                'phone',
                'barangay_code',
                'is_active',
                'last_login_at',
                'must_change_password',
                'password_changed_at',
                'two_factor_enabled',
                'two_factor_secret',
                'two_factor_recovery_codes',
                'approved_at',
                'approved_by',
                'notes',
                'deleted_at',
            ]);
        });
    }
};
