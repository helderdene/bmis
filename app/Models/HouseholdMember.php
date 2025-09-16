<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class HouseholdMember extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'household_id',
        'inhabitant_id',
        'relationship_to_head',
        'date_joined',
        'date_left',
        'status',
        'is_primary_residence',
        'notes',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_joined' => 'date',
        'date_left' => 'date',
        'is_primary_residence' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Boot the model to set up auto-calculations.
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-update household member count when member is saved/deleted
        static::created(function ($member) {
            if ($member->household) {
                $member->household->updateMemberCount();
            }
        });

        static::updated(function ($member) {
            if ($member->household) {
                $member->household->updateMemberCount();
            }
        });

        static::deleted(function ($member) {
            if ($member->household) {
                $member->household->updateMemberCount();
            }
        });
    }

    /**
     * Get the activity log options for this model.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'household_id', 'inhabitant_id', 'relationship_to_head', 
                'status', 'is_primary_residence'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // ==================== RELATIONSHIPS ====================

    /**
     * Get the household that this member belongs to.
     */
    public function household()
    {
        return $this->belongsTo(Household::class);
    }

    /**
     * Get the inhabitant for this household member.
     */
    public function inhabitant()
    {
        return $this->belongsTo(Inhabitant::class);
    }

    /**
     * Get the user who created this record.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated this record.
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the head of household for this member's household.
     */
    public function householdHead()
    {
        return $this->hasOneThrough(
            Inhabitant::class,
            Household::class,
            'id', // Foreign key on households table
            'id', // Foreign key on inhabitants table
            'household_id', // Local key on household_members table
            'head_id' // Local key on households table
        );
    }

    // ==================== COMPUTED ATTRIBUTES ====================

    /**
     * Check if this member is the head of household.
     */
    public function getIsHeadAttribute(): bool
    {
        return $this->relationship_to_head === 'head' || 
               ($this->household && $this->household->head_id === $this->inhabitant_id);
    }

    /**
     * Get the display name for the relationship.
     */
    public function getRelationshipDisplayAttribute(): string
    {
        return match ($this->relationship_to_head) {
            'head' => 'Head of Household',
            'spouse' => 'Spouse',
            'partner' => 'Partner',
            'child' => 'Child',
            'parent' => 'Parent',
            'sibling' => 'Sibling',
            'grandparent' => 'Grandparent',
            'grandchild' => 'Grandchild',
            'aunt_uncle' => 'Aunt/Uncle',
            'nephew_niece' => 'Nephew/Niece',
            'cousin' => 'Cousin',
            'in_law' => 'In-law',
            'stepchild' => 'Stepchild',
            'stepparent' => 'Stepparent',
            'adopted_child' => 'Adopted Child',
            'foster_child' => 'Foster Child',
            'boarder' => 'Boarder',
            'domestic_helper' => 'Domestic Helper',
            'caregiver' => 'Caregiver',
            'other_relative' => 'Other Relative',
            'other_non_relative' => 'Other Non-relative',
            default => 'Unknown',
        };
    }

    /**
     * Get the status display with color coding.
     */
    public function getStatusDisplayAttribute(): array
    {
        return match ($this->status) {
            'active' => ['text' => 'Active', 'color' => 'green'],
            'inactive' => ['text' => 'Inactive', 'color' => 'gray'],
            'temporary' => ['text' => 'Temporary', 'color' => 'yellow'],
            'moved_out' => ['text' => 'Moved Out', 'color' => 'orange'],
            default => ['text' => 'Unknown', 'color' => 'gray'],
        };
    }

    // ==================== SCOPES ====================

    /**
     * Scope to filter by household.
     */
    public function scopeByHousehold($query, $householdId)
    {
        return $query->where('household_id', $householdId);
    }

    /**
     * Scope to filter by inhabitant.
     */
    public function scopeByInhabitant($query, $inhabitantId)
    {
        return $query->where('inhabitant_id', $inhabitantId);
    }

    /**
     * Scope to filter by relationship type.
     */
    public function scopeByRelationship($query, $relationship)
    {
        return $query->where('relationship_to_head', $relationship);
    }

    /**
     * Scope to filter active members.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to filter heads of household.
     */
    public function scopeHeads($query)
    {
        return $query->where('relationship_to_head', 'head');
    }

    /**
     * Scope to filter spouses.
     */
    public function scopeSpouses($query)
    {
        return $query->whereIn('relationship_to_head', ['spouse', 'partner']);
    }

    /**
     * Scope to filter children.
     */
    public function scopeChildren($query)
    {
        return $query->whereIn('relationship_to_head', ['child', 'stepchild', 'adopted_child', 'foster_child']);
    }

    /**
     * Scope to filter by primary residence.
     */
    public function scopePrimaryResidence($query)
    {
        return $query->where('is_primary_residence', true);
    }

    /**
     * Scope to filter current members (not moved out).
     */
    public function scopeCurrent($query)
    {
        return $query->whereIn('status', ['active', 'temporary']);
    }

    // ==================== STATIC METHODS ====================

    /**
     * Get available relationship options.
     */
    public static function getRelationshipOptions(): array
    {
        return [
            // Core family relationships
            'head' => 'Head of Household',
            'spouse' => 'Spouse',
            'partner' => 'Partner',
            'child' => 'Child',
            'parent' => 'Parent',
            'sibling' => 'Sibling',
            
            // Extended family
            'grandparent' => 'Grandparent',
            'grandchild' => 'Grandchild',
            'aunt_uncle' => 'Aunt/Uncle',
            'nephew_niece' => 'Nephew/Niece',
            'cousin' => 'Cousin',
            'in_law' => 'In-law',
            
            // Step/Adopted relationships
            'stepchild' => 'Stepchild',
            'stepparent' => 'Stepparent',
            'adopted_child' => 'Adopted Child',
            'foster_child' => 'Foster Child',
            
            // Non-family relationships
            'boarder' => 'Boarder',
            'domestic_helper' => 'Domestic Helper',
            'caregiver' => 'Caregiver',
            'other_relative' => 'Other Relative',
            'other_non_relative' => 'Other Non-relative',
        ];
    }

    /**
     * Get available status options.
     */
    public static function getStatusOptions(): array
    {
        return [
            'active' => 'Active',
            'inactive' => 'Inactive',
            'temporary' => 'Temporary',
            'moved_out' => 'Moved Out',
        ];
    }

    /**
     * Get family relationship types (blood relations and legal family).
     */
    public static function getFamilyRelationships(): array
    {
        return [
            'head', 'spouse', 'partner', 'child', 'parent', 'sibling',
            'grandparent', 'grandchild', 'aunt_uncle', 'nephew_niece', 
            'cousin', 'in_law', 'stepchild', 'stepparent', 'adopted_child', 'foster_child'
        ];
    }

    /**
     * Get non-family relationship types.
     */
    public static function getNonFamilyRelationships(): array
    {
        return [
            'boarder', 'domestic_helper', 'caregiver', 'other_non_relative'
        ];
    }

    // ==================== HELPER METHODS ====================

    /**
     * Check if this is a family relationship.
     */
    public function isFamilyRelationship(): bool
    {
        return in_array($this->relationship_to_head, static::getFamilyRelationships());
    }

    /**
     * Check if this member can be head of household.
     */
    public function canBeHead(): bool
    {
        if (!$this->inhabitant) {
            return false;
        }

        // Head should be an adult (18+) and active
        return $this->inhabitant->age >= 18 && 
               $this->inhabitant->status === 'active' &&
               $this->status === 'active';
    }

    /**
     * Validate relationship consistency.
     */
    public function validateRelationship(): array
    {
        $errors = [];

        // Check if there's already a head in this household
        if ($this->relationship_to_head === 'head') {
            $existingHead = static::where('household_id', $this->household_id)
                                 ->where('relationship_to_head', 'head')
                                 ->where('id', '!=', $this->id)
                                 ->where('status', 'active')
                                 ->first();
            
            if ($existingHead) {
                $errors[] = 'Household already has a head of household';
            }
        }

        // Check if inhabitant already belongs to this household
        $existingMembership = static::where('household_id', $this->household_id)
                                   ->where('inhabitant_id', $this->inhabitant_id)
                                   ->where('id', '!=', $this->id)
                                   ->where('status', 'active')
                                   ->first();

        if ($existingMembership) {
            $errors[] = 'Inhabitant is already a member of this household';
        }

        // Validate age-appropriate relationships
        if ($this->inhabitant && in_array($this->relationship_to_head, ['child', 'stepchild', 'adopted_child', 'foster_child'])) {
            if ($this->inhabitant->age >= 18 && $this->relationship_to_head === 'child') {
                // This is actually OK - adult children can live with parents
                // But we might want to suggest 'adult_child' relationship type in the future
            }
        }

        return $errors;
    }


    /**
     * Get siblings in the same household.
     */
    public function getSiblings()
    {
        if ($this->relationship_to_head !== 'child') {
            return collect();
        }

        return static::where('household_id', $this->household_id)
                    ->where('id', '!=', $this->id)
                    ->whereIn('relationship_to_head', ['child', 'stepchild', 'adopted_child', 'foster_child'])
                    ->where('status', 'active')
                    ->with('inhabitant')
                    ->get();
    }

    /**
     * Get the primary caregiver (usually head or spouse).
     */
    public function getPrimaryCaregiver()
    {
        return static::where('household_id', $this->household_id)
                    ->whereIn('relationship_to_head', ['head', 'spouse', 'partner'])
                    ->where('status', 'active')
                    ->with('inhabitant')
                    ->first();
    }

    /**
     * Check if this member has dependents.
     */
    public function hasDependents(): bool
    {
        if ($this->relationship_to_head !== 'head' && $this->relationship_to_head !== 'spouse') {
            return false;
        }

        return static::where('household_id', $this->household_id)
                    ->whereIn('relationship_to_head', ['child', 'stepchild', 'adopted_child', 'foster_child'])
                    ->where('status', 'active')
                    ->exists();
    }
}
