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
        Schema::create('inhabitants', function (Blueprint $table) {
            $table->id();
            
            // Personal & Physical Details
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('suffix')->nullable();
            $table->date('birth_date');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->enum('blood_type', ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', 'Unknown'])->nullable();
            $table->decimal('height', 5, 2)->nullable()->comment('Height in meters');
            $table->decimal('weight', 5, 2)->nullable()->comment('Weight in kilograms');
            $table->enum('complexion', ['fair', 'medium', 'dark', 'very_dark'])->nullable();
            $table->enum('civil_status', ['single', 'married', 'widowed', 'separated', 'divorced', 'annulled'])->nullable();
            $table->string('citizenship', 100)->default('Filipino');
            $table->string('religion', 100)->nullable();
            $table->string('ethnicity', 100)->nullable();
            $table->string('education', 100)->nullable();
            $table->string('occupation', 100)->nullable();

            // Civic & Voter Information
            $table->boolean('registered_voter')->default(false);
            $table->boolean('resident_voter')->default(false);
            $table->year('last_voted_year')->nullable();

            // Identification & Social Services
            $table->enum('id_type', [
                'philsys', 'voters_id', 'sss', 'tin', 'umid', 'passport', 
                'drivers_license', 'postal_id', 'senior_citizen_id', 'pwd_id', 'other'
            ])->nullable();
            $table->string('id_number')->nullable();
            $table->boolean('is_4ps')->default(false)->comment('4Ps Beneficiary');
            $table->boolean('is_senior')->default(false)->comment('Senior Citizen (60+)');
            $table->boolean('is_pwd')->default(false)->comment('Person with Disability');
            $table->string('pwd_type')->nullable()->comment('Type of disability');
            $table->boolean('is_ip')->default(false)->comment('Indigenous Person');
            $table->string('ip_tribe')->nullable()->comment('Indigenous tribe name');

            // Contact & Location
            $table->string('mobile', 20)->nullable();
            $table->string('email')->nullable();
            $table->text('address');
            $table->string('zone', 20)->nullable();
            $table->string('photo_path')->nullable();

            // System Fields
            $table->enum('status', ['active', 'inactive', 'deceased', 'moved'])->default('active');
            $table->timestamp('registered_at')->nullable();
            $table->foreignId('barangay_id')->constrained()->onDelete('restrict');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes for performance
            $table->index(['barangay_id', 'status']);
            $table->index(['last_name', 'first_name']);
            $table->index(['birth_date']);
            $table->index(['zone']);
            $table->index(['registered_voter', 'resident_voter']);
            $table->index(['is_4ps']);
            $table->index(['is_senior']);
            $table->index(['is_pwd']);
            $table->index(['created_at']);
            
            // Unique constraint for ID number within barangay (if provided)
            $table->unique(['barangay_id', 'id_type', 'id_number'], 'unique_id_per_barangay');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inhabitants');
    }
};
