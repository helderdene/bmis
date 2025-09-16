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
        Schema::create('household_members', function (Blueprint $table) {
            $table->id();
            
            // Core Relationship Fields
            $table->foreignId('household_id')->constrained()->onDelete('cascade');
            $table->foreignId('inhabitant_id')->constrained()->onDelete('cascade');
            $table->enum('relationship_to_head', [
                // Core family relationships
                'head', 'spouse', 'partner', 'child', 'parent', 'sibling',
                // Extended family
                'grandparent', 'grandchild', 'aunt_uncle', 'nephew_niece', 
                'cousin', 'in_law',
                // Step/Adopted relationships
                'stepchild', 'stepparent', 'adopted_child', 'foster_child',
                // Non-family relationships
                'boarder', 'domestic_helper', 'caregiver', 'other_relative', 'other_non_relative'
            ]);

            // Membership Details
            $table->date('date_joined')->nullable()->comment('When this person joined the household');
            $table->date('date_left')->nullable()->comment('When this person left the household');
            $table->enum('status', ['active', 'inactive', 'temporary', 'moved_out'])->default('active');
            $table->boolean('is_primary_residence')->default(true)->comment('Is this their primary residence?');
            $table->text('notes')->nullable()->comment('Additional notes about the relationship or membership');

            // System Fields
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');

            $table->timestamps();
            $table->softDeletes();

            // Indexes for performance
            $table->index(['household_id', 'status']);
            $table->index(['inhabitant_id', 'is_primary_residence']);
            $table->index(['relationship_to_head']);
            $table->index(['date_joined']);
            $table->index(['status']);

            // Unique constraint to prevent duplicate active memberships
            $table->unique(['household_id', 'inhabitant_id', 'status'], 'unique_active_membership')
                  ->where('status', 'active');
            
            // Ensure only one head per household
            $table->unique(['household_id', 'relationship_to_head'], 'unique_household_head')
                  ->where('relationship_to_head', 'head')
                  ->where('status', 'active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('household_members');
    }
};
