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
        Schema::create('households', function (Blueprint $table) {
            $table->id();
            
            // Core Household Info
            $table->string('household_id')->unique()->comment('Auto-generated ID like HH-MNL-2025-0001');
            $table->foreignId('head_id')->nullable()->constrained('inhabitants')->onDelete('set null')->comment('Head of Household');
            $table->text('address');
            $table->string('zone', 20)->nullable();
            $table->integer('member_count')->default(0)->comment('Auto-calculated from household members');

            // Household Classification
            $table->enum('household_type', [
                'nuclear', 'single_parent', 'extended', 'childless', 
                'grandparent_led', 'stepfamily', 'other'
            ])->nullable();
            $table->enum('household_unit', [
                'single_family_house', 'townhouse', 'condominium', 'duplex', 
                'mobile_home', 'informal_dwelling', 'apartment', 'boarding_house', 'other'
            ])->nullable();

            // Socioeconomic & Utilities
            $table->enum('income_bracket', ['low', 'medium', 'high'])->nullable()->comment('Low: <₱10k, Medium: ₱10k-₱50k, High: >₱50k');
            $table->enum('housing_tenure', [
                'owned', 'rented', 'rent_free', 'informal_settler', 'caretaker'
            ])->nullable();
            $table->enum('water_source', [
                'faucet', 'deep_well', 'shallow_well', 'public_standpipe', 
                'spring', 'rainwater', 'water_vendor', 'other'
            ])->nullable();
            $table->enum('sanitation_type', [
                'water_sealed', 'pit_latrine', 'open_pit', 'pour_flush', 
                'composting', 'none', 'shared'
            ])->nullable();
            $table->enum('electricity_source', [
                'grid', 'solar', 'generator', 'battery', 'candle_kerosene', 'none'
            ])->nullable();

            // Geographic Coordinates (for Phase 2)
            $table->decimal('latitude', 10, 8)->nullable()->comment('Decimal degrees');
            $table->decimal('longitude', 11, 8)->nullable()->comment('Decimal degrees');
            $table->enum('location_accuracy', [
                'manual', 'gps_device', 'google_maps', 'geocoded', 'approximate'
            ])->nullable();
            $table->text('map_notes')->nullable()->comment('Notes about location/coordinates');

            // System Fields
            $table->enum('status', ['active', 'inactive', 'abandoned', 'relocated'])->default('active');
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
            $table->index(['zone']);
            $table->index(['household_type']);
            $table->index(['income_bracket']);
            $table->index(['housing_tenure']);
            $table->index(['member_count']);
            $table->index(['created_at']);
            
            // Spatial index for coordinates (MySQL 5.7+ with spatial support)
            $table->index(['latitude', 'longitude'], 'coordinates_index');
            
            // Composite index for address searches
            $table->index(['barangay_id', 'zone', 'status'], 'location_status_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('households');
    }
};
