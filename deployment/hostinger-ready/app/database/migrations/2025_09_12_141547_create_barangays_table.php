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
        Schema::create('barangays', function (Blueprint $table) {
            $table->id();
            
            // Basic Information
            $table->string('name', 100)->index();
            $table->string('code', 20)->unique()->comment('Official barangay code');
            $table->string('district', 50)->index()->comment('Administrative district (1-16)');
            $table->string('zone', 20)->nullable()->comment('Zone classification if applicable');
            
            // Geographic Information
            $table->decimal('latitude', 10, 8)->nullable()->comment('Barangay center latitude');
            $table->decimal('longitude', 11, 8)->nullable()->comment('Barangay center longitude');
            $table->text('boundaries')->nullable()->comment('Text description of boundaries');
            $table->decimal('area_hectares', 8, 4)->nullable()->comment('Area in hectares');
            
            // Administrative Information
            $table->string('city', 50)->default('Manila')->comment('Always Manila for this system');
            $table->string('province', 50)->default('Metro Manila')->comment('Province/Region');
            $table->string('region', 50)->default('NCR')->comment('Region code');
            $table->string('zip_code', 10)->nullable()->comment('Postal code');
            
            // Contact and Office Information
            $table->string('barangay_hall_address')->nullable()->comment('Physical address of barangay hall');
            $table->string('contact_number', 20)->nullable()->comment('Official contact number');
            $table->string('email')->nullable()->comment('Official email address');
            
            // Demographics (can be updated from census data)
            $table->integer('population')->nullable()->default(0)->comment('Current population estimate');
            $table->integer('households')->nullable()->default(0)->comment('Number of households');
            $table->integer('voters')->nullable()->default(0)->comment('Registered voters count');
            
            // Status and Metadata
            $table->boolean('is_active')->default(true)->comment('Whether barangay is active');
            $table->text('notes')->nullable()->comment('Additional notes or remarks');
            $table->json('metadata')->nullable()->comment('Additional flexible data storage');
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes for performance
            $table->index(['district', 'name']);
            $table->index(['is_active']);
            $table->index(['city', 'district']);
            $table->index(['deleted_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangays');
    }
};
