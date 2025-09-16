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
        Schema::create('benefit_distributions', function (Blueprint $table) {
            $table->id();
            
            // Relationships
            $table->foreignId('program_beneficiary_id')->constrained()->onDelete('cascade');
            $table->foreignId('program_id')->constrained()->onDelete('restrict');
            $table->foreignId('inhabitant_id')->constrained()->onDelete('restrict');
            $table->foreignId('barangay_id')->constrained()->onDelete('restrict');
            
            // Distribution Details
            $table->string('distribution_batch')->nullable()->comment('Batch identifier for group distributions');
            $table->date('scheduled_date')->nullable();
            $table->date('distributed_date')->nullable();
            $table->enum('status', ['scheduled', 'distributed', 'received', 'verified', 'completed', 'cancelled'])->default('scheduled');
            
            // Benefit Details
            $table->decimal('distributed_amount', 10, 2)->nullable()->comment('Actual amount distributed');
            $table->text('benefit_description')->nullable()->comment('Description of benefits distributed');
            $table->json('distributed_items')->nullable()->comment('List of items/services provided');
            
            // Distribution Method
            $table->enum('distribution_method', [
                'cash', 'check', 'bank_transfer', 'mobile_wallet', 
                'goods', 'voucher', 'service', 'other'
            ]);
            $table->string('distribution_reference')->nullable()->comment('Reference number (check number, transfer ID, etc.)');
            $table->string('distribution_location')->nullable();
            
            // Receiving Confirmation
            $table->boolean('received_confirmed')->default(false);
            $table->date('received_date')->nullable();
            $table->time('received_time')->nullable();
            $table->string('receiver_name')->nullable()->comment('Name of person who received (if different from beneficiary)');
            $table->string('receiver_relationship')->nullable()->comment('Relationship to beneficiary');
            $table->string('receiver_id_type')->nullable();
            $table->string('receiver_id_number')->nullable();
            $table->text('receiving_notes')->nullable();
            
            // Verification
            $table->boolean('verified')->default(false);
            $table->date('verified_date')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('verification_notes')->nullable();
            $table->json('verification_evidence')->nullable()->comment('Photos, documents, etc.');
            
            // Quality Control
            $table->boolean('quality_check_passed')->nullable();
            $table->text('quality_check_notes')->nullable();
            $table->foreignId('quality_checked_by')->nullable()->constrained('users')->onDelete('set null');
            $table->date('quality_check_date')->nullable();
            
            // Issues and Follow-up
            $table->boolean('has_issues')->default(false);
            $table->json('issues_reported')->nullable()->comment('List of issues encountered');
            $table->text('resolution_notes')->nullable();
            $table->date('resolved_date')->nullable();
            
            // System Fields
            $table->foreignId('distributed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('recorded_by')->constrained('users')->onDelete('restrict');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['program_id', 'status']);
            $table->index(['inhabitant_id', 'status']);
            $table->index(['barangay_id', 'status']);
            $table->index(['distribution_batch']);
            $table->index(['scheduled_date']);
            $table->index(['distributed_date']);
            $table->index(['received_date']);
            $table->index(['verified_date']);
            $table->index(['received_confirmed', 'verified']);
            $table->index(['has_issues']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('benefit_distributions');
    }
};
