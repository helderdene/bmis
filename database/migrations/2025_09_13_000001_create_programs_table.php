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
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            
            // Program Details
            $table->string('name');
            $table->text('description');
            $table->enum('type', [
                'cash_assistance', 'food_assistance', 'medical_assistance', 
                'educational_assistance', 'livelihood', 'infrastructure', 
                'disaster_relief', 'senior_citizen', 'pwd_assistance', 
                'housing', 'other'
            ]);
            $table->enum('status', ['active', 'inactive', 'completed', 'suspended'])->default('active');
            
            // Program Scope and Eligibility
            $table->enum('scope', ['national', 'city', 'district', 'barangay'])->default('barangay');
            $table->json('eligibility_criteria')->nullable()->comment('JSON object with eligibility requirements');
            $table->json('required_documents')->nullable()->comment('List of required documents');
            
            // Benefit Details
            $table->enum('benefit_type', ['one_time', 'recurring', 'as_needed']);
            $table->decimal('benefit_amount', 10, 2)->nullable()->comment('Amount per beneficiary if cash assistance');
            $table->string('benefit_description')->nullable()->comment('Description of non-cash benefits');
            $table->json('distribution_schedule')->nullable()->comment('Schedule for recurring benefits');
            
            // Program Timeline
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->date('registration_deadline')->nullable();
            
            // Program Limits
            $table->integer('max_beneficiaries')->nullable()->comment('Maximum number of beneficiaries');
            $table->decimal('total_budget', 15, 2)->nullable()->comment('Total program budget');
            $table->decimal('allocated_budget', 15, 2)->nullable()->comment('Budget allocated so far');
            
            // Administrative Details
            $table->string('implementing_agency')->nullable();
            $table->string('funding_source')->nullable();
            $table->string('program_code')->unique()->nullable()->comment('Official program code/reference');
            
            // System Fields
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['status', 'scope']);
            $table->index(['type', 'status']);
            $table->index(['start_date', 'end_date']);
            $table->index(['registration_deadline']);
            $table->index(['created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
