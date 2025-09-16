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
        Schema::create('program_beneficiaries', function (Blueprint $table) {
            $table->id();
            
            // Relationships
            $table->foreignId('program_id')->constrained()->onDelete('cascade');
            $table->foreignId('inhabitant_id')->constrained()->onDelete('cascade');
            $table->foreignId('barangay_id')->constrained()->onDelete('restrict');
            
            // Registration Details
            $table->enum('status', ['registered', 'approved', 'rejected', 'suspended', 'completed'])->default('registered');
            $table->date('registered_date');
            $table->text('registration_notes')->nullable();
            
            // Eligibility Assessment
            $table->boolean('eligibility_verified')->default(false);
            $table->json('eligibility_checklist')->nullable()->comment('Checklist of met eligibility criteria');
            $table->json('submitted_documents')->nullable()->comment('List of submitted documents');
            $table->text('eligibility_notes')->nullable();
            
            // Approval Workflow
            $table->date('approved_date')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('approval_notes')->nullable();
            $table->date('rejected_date')->nullable();
            $table->foreignId('rejected_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('rejection_reason')->nullable();
            
            // Benefit Calculation
            $table->decimal('calculated_benefit_amount', 10, 2)->nullable()->comment('Calculated benefit amount for this beneficiary');
            $table->json('benefit_details')->nullable()->comment('Details of benefits to be received');
            
            // Priority and Ranking
            $table->integer('priority_score')->nullable()->comment('Priority score for benefit distribution');
            $table->text('priority_justification')->nullable();
            
            // System Fields
            $table->foreignId('registered_by')->constrained('users')->onDelete('restrict');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Unique constraint - one registration per inhabitant per program
            $table->unique(['program_id', 'inhabitant_id'], 'unique_program_beneficiary');
            
            // Indexes
            $table->index(['program_id', 'status']);
            $table->index(['inhabitant_id', 'status']);
            $table->index(['barangay_id', 'status']);
            $table->index(['registered_date']);
            $table->index(['approved_date']);
            $table->index(['priority_score']);
            $table->index(['eligibility_verified']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_beneficiaries');
    }
};
