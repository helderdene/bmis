<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class Inhabitant extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        // Personal & Physical Details
        'first_name',
        'middle_name',
        'last_name',
        'suffix',
        'birth_date',
        'gender',
        'blood_type',
        'height',
        'weight',
        'complexion',
        'civil_status',
        'citizenship',
        'religion',
        'ethnicity',
        'education',
        'occupation',

        // Civic & Voter Information
        'registered_voter',
        'resident_voter',
        'last_voted_year',

        // Identification & Social Services
        'id_type',
        'id_number',
        'is_4ps',
        'is_senior',
        'is_pwd',
        'pwd_type',
        'is_ip',
        'ip_tribe',

        // Contact & Location
        'mobile',
        'email',
        'address',
        'zone',
        'photo_path',

        // System Fields
        'status',
        'registered_at',
        'barangay_id',
        'created_by',
        'updated_by',
        'notes',
        'metadata',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'birth_date' => 'date',
        'height' => 'decimal:2',
        'weight' => 'decimal:2',
        'registered_voter' => 'boolean',
        'resident_voter' => 'boolean',
        'last_voted_year' => 'integer',
        'is_4ps' => 'boolean',
        'is_senior' => 'boolean',
        'is_pwd' => 'boolean',
        'is_ip' => 'boolean',
        'registered_at' => 'datetime',
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'metadata',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'age',
        'calculated_age',
        'is_calculated_senior',
        'is_voter_eligible',
        'age_category',
        'full_name',
        'formatted_mobile',
        'has_valid_photo'
    ];

    /**
     * Boot the model to set up auto-calculations and audit trail.
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-calculate fields when saving
        static::saving(function ($inhabitant) {
            $inhabitant->updateCalculatedFields();
        });

        // Log soft deletes and handle cascading
        static::deleting(function ($inhabitant) {
            if ($inhabitant->isForceDeleting()) {
                // Handle cascading deletions for force delete
                static::handleCascadingDeletion($inhabitant, true);
                
                activity('inhabitant')
                    ->causedBy(Auth::user())
                    ->performedOn($inhabitant)
                    ->withProperties([
                        'action' => 'force_deleted',
                        'inhabitant_name' => $inhabitant->full_name,
                        'inhabitant_id' => $inhabitant->id,
                        'barangay' => $inhabitant->barangay?->name,
                        'deleted_at' => now(),
                        'reason' => 'Permanent deletion'
                    ])
                    ->log('Inhabitant permanently deleted');
            } else {
                // Handle cascading changes for soft delete
                static::handleCascadingDeletion($inhabitant, false);
                
                activity('inhabitant')
                    ->causedBy(Auth::user())
                    ->performedOn($inhabitant)
                    ->withProperties([
                        'action' => 'soft_deleted',
                        'inhabitant_name' => $inhabitant->full_name,
                        'inhabitant_id' => $inhabitant->id,
                        'barangay' => $inhabitant->barangay?->name,
                        'deleted_at' => now(),
                        'reason' => 'Soft deletion - can be restored'
                    ])
                    ->log('Inhabitant moved to trash');
            }
        });

        // Log restores and handle cascading restoration
        static::restored(function ($inhabitant) {
            // Handle cascading restoration
            static::handleCascadingRestoration($inhabitant);
            
            activity('inhabitant')
                ->causedBy(auth()->user())
                ->performedOn($inhabitant)
                ->withProperties([
                    'action' => 'restored',
                    'inhabitant_name' => $inhabitant->full_name,
                    'inhabitant_id' => $inhabitant->id,
                    'barangay' => $inhabitant->barangay?->name,
                    'restored_at' => now(),
                    'restored_from_deleted_at' => $inhabitant->deleted_at
                ])
                ->log('Inhabitant restored from trash');
        });
    }

    /**
     * Update calculated fields based on current data.
     */
    public function updateCalculatedFields(): void
    {
        // Auto-update senior citizen status based on calculated age
        if ($this->birth_date) {
            $this->is_senior = $this->is_calculated_senior;
        }

        // Auto-update voter status based on age if not explicitly set
        if ($this->birth_date && is_null($this->registered_voter)) {
            $this->registered_voter = $this->is_voter_eligible;
        }
    }

    /**
     * Get the activity log options for this model.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'first_name', 'last_name', 'birth_date', 'gender', 'status', 
                'barangay_id', 'address', 'mobile', 'email'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // ==================== RELATIONSHIPS ====================

    /**
     * Get the barangay that this inhabitant belongs to.
     */
    public function barangay()
    {
        return $this->belongsTo(Barangay::class);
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
     * Get the household members for this inhabitant.
     */
    public function householdMembers()
    {
        return $this->hasMany(HouseholdMember::class);
    }

    /**
     * Get the households this inhabitant belongs to.
     */
    public function households()
    {
        return $this->belongsToMany(Household::class, 'household_members')
                    ->withPivot(['relationship_to_head', 'date_joined', 'date_left', 'status', 'is_primary_residence'])
                    ->withTimestamps();
    }

    /**
     * Get the primary household for this inhabitant.
     */
    public function primaryHousehold()
    {
        return $this->belongsToMany(Household::class, 'household_members')
                    ->withPivot(['relationship_to_head', 'date_joined', 'date_left', 'status', 'is_primary_residence'])
                    ->wherePivot('is_primary_residence', true)
                    ->wherePivot('status', 'active')
                    ->withTimestamps();
    }

    /**
     * Get the household where this inhabitant is the head.
     */
    public function headsHousehold()
    {
        return $this->hasOne(Household::class, 'head_id');
    }

    /**
     * Get the deceased record for this inhabitant (if any).
     * TODO: Uncomment when Deceased model is created
     */
    // public function deceased()
    // {
    //     return $this->hasOne(Deceased::class);
    // }

    /**
     * Get the program beneficiary records for this inhabitant.
     */
    public function programBeneficiaries()
    {
        return $this->hasMany(ProgramBeneficiary::class);
    }

    /**
     * Get the programs this inhabitant is enrolled in.
     */
    public function programs()
    {
        return $this->belongsToMany(Program::class, 'program_beneficiaries')
                    ->withPivot([
                        'status', 'registered_date', 'approved_date', 'eligibility_verified',
                        'calculated_benefit_amount', 'priority_score'
                    ])
                    ->withTimestamps();
    }

    /**
     * Get the benefit distributions for this inhabitant.
     */
    public function benefitDistributions()
    {
        return $this->hasMany(BenefitDistribution::class);
    }

    /**
     * Get the official record for this inhabitant (if any).
     * TODO: Uncomment when Official model is created
     */
    // public function official()
    // {
    //     return $this->hasOne(Official::class);
    // }

    // ==================== COMPUTED ATTRIBUTES ====================

    /**
     * Get the full name of the inhabitant.
     */
    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: function () {
                $name = trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
                return $this->suffix ? "{$name} {$this->suffix}" : $name;
            }
        );
    }

    /**
     * Get the calculated age from birth date.
     */
    protected function age(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->birth_date ? Carbon::parse($this->birth_date)->age : null
        );
    }

    /**
     * Get the calculated age (same as age, for consistency).
     */
    protected function calculatedAge(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->age
        );
    }

    /**
     * Check if inhabitant is automatically a senior citizen based on age.
     */
    protected function isCalculatedSenior(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->age !== null && $this->age >= 60
        );
    }

    /**
     * Check if inhabitant is eligible to vote (18+ years old).
     */
    protected function isVoterEligible(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->age !== null && $this->age >= 18
        );
    }

    /**
     * Get the age category for the inhabitant.
     */
    protected function ageCategory(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->age === null) return 'Unknown';
                
                if ($this->age < 1) return 'Infant';
                if ($this->age <= 5) return 'Toddler';
                if ($this->age <= 12) return 'Child';
                if ($this->age <= 17) return 'Teen';
                if ($this->age <= 35) return 'Young Adult';
                if ($this->age <= 59) return 'Adult';
                return 'Senior Citizen';
            }
        );
    }

    /**
     * Get formatted mobile number.
     */
    protected function formattedMobile(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->mobile) return null;
                
                // Format as +63 XXX XXX XXXX
                $mobile = preg_replace('/\D/', '', $this->mobile);
                if (strlen($mobile) === 11 && substr($mobile, 0, 1) === '0') {
                    $mobile = '63' . substr($mobile, 1);
                }
                if (strlen($mobile) === 12 && substr($mobile, 0, 2) === '63') {
                    return '+63 ' . substr($mobile, 2, 3) . ' ' . substr($mobile, 5, 3) . ' ' . substr($mobile, 8, 4);
                }
                return $this->mobile;
            }
        );
    }

    /**
     * Check if the resident has a valid photo file that exists.
     */
    protected function hasValidPhoto(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->photo_path) {
                    return false;
                }
                
                return \Illuminate\Support\Facades\Storage::disk('photos')->exists($this->photo_path);
            }
        );
    }

    /**
     * Get the display status with color coding.
     */
    protected function statusDisplay(): Attribute
    {
        return Attribute::make(
            get: function () {
                return match ($this->status) {
                    'active' => ['text' => 'Active', 'color' => 'green'],
                    'inactive' => ['text' => 'Inactive', 'color' => 'gray'],
                    'deceased' => ['text' => 'Deceased', 'color' => 'red'],
                    'moved' => ['text' => 'Moved Out', 'color' => 'orange'],
                    default => ['text' => 'Unknown', 'color' => 'gray'],
                };
            }
        );
    }

    // ==================== SCOPES ====================

    /**
     * Scope to filter by barangay.
     */
    public function scopeByBarangay($query, $barangayId)
    {
        return $query->where('barangay_id', $barangayId);
    }

    /**
     * Scope to filter by status.
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to filter active inhabitants.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to filter by age range.
     */
    public function scopeByAgeRange($query, $minAge = null, $maxAge = null)
    {
        if ($minAge) {
            $query->whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) >= ?', [$minAge]);
        }
        if ($maxAge) {
            $query->whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) <= ?', [$maxAge]);
        }
        return $query;
    }

    /**
     * Scope to filter senior citizens.
     */
    public function scopeSeniorCitizens($query)
    {
        return $query->whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) >= 60');
    }

    /**
     * Scope to filter registered voters.
     */
    public function scopeRegisteredVoters($query)
    {
        return $query->where('registered_voter', true);
    }

    /**
     * Scope to filter 4Ps beneficiaries.
     */
    public function scope4PsBeneficiaries($query)
    {
        return $query->where('is_4ps', true);
    }

    /**
     * Scope to filter PWDs.
     */
    public function scopePwd($query)
    {
        return $query->where('is_pwd', true);
    }

    /**
     * Scope to search by name.
     */
    public function scopeSearchByName($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%")
              ->orWhere('middle_name', 'like', "%{$search}%")
              ->orWhereRaw("CONCAT(first_name, ' ', last_name) like ?", ["%{$search}%"])
              ->orWhereRaw("CONCAT(first_name, ' ', middle_name, ' ', last_name) like ?", ["%{$search}%"]);
        });
    }

    /**
     * Scope to filter by gender.
     */
    public function scopeByGender($query, $gender)
    {
        return $query->where('gender', $gender);
    }

    /**
     * Scope to filter by zone.
     */
    public function scopeByZone($query, $zone)
    {
        return $query->where('zone', $zone);
    }

    /**
     * Scope to filter by ethnicity.
     */
    public function scopeByEthnicity($query, $ethnicity)
    {
        return $query->where('ethnicity', $ethnicity);
    }

    /**
     * Scope to filter by religion.
     */
    public function scopeByReligion($query, $religion)
    {
        return $query->where('religion', $religion);
    }

    /**
     * Scope to filter by civil status.
     */
    public function scopeByCivilStatus($query, $civilStatus)
    {
        return $query->where('civil_status', $civilStatus);
    }

    /**
     * Scope to filter by voter status.
     */
    public function scopeByVoterStatus($query, $isVoter)
    {
        if ($isVoter === 'registered') {
            return $query->where('is_voter', true);
        } elseif ($isVoter === 'not_registered') {
            return $query->where('is_voter', false);
        }
        return $query;
    }

    /**
     * Scope to filter by educational attainment.
     */
    public function scopeByEducation($query, $education)
    {
        return $query->where('educational_attainment', $education);
    }

    /**
     * Scope to filter by occupation.
     */
    public function scopeByOccupation($query, $occupation)
    {
        return $query->where('occupation', 'like', "%{$occupation}%");
    }

    /**
     * Scope to filter by birth year range.
     */
    public function scopeByBirthYearRange($query, $minYear = null, $maxYear = null)
    {
        if ($minYear) {
            $query->whereYear('birth_date', '>=', $minYear);
        }
        if ($maxYear) {
            $query->whereYear('birth_date', '<=', $maxYear);
        }
        return $query;
    }

    /**
     * Scope for advanced search across multiple fields.
     */
    public function scopeAdvancedSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%")
              ->orWhere('middle_name', 'like', "%{$search}%")
              ->orWhere('nickname', 'like', "%{$search}%")
              ->orWhere('inhabitant_id', 'like', "%{$search}%")
              ->orWhere('id_number', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('address', 'like', "%{$search}%");
        });
    }

    // ==================== STATIC METHODS ====================

    /**
     * Get available gender options.
     */
    public static function getGenderOptions(): array
    {
        return [
            'male' => 'Male',
            'female' => 'Female',
            'other' => 'Other',
        ];
    }

    /**
     * Get available blood type options.
     */
    public static function getBloodTypeOptions(): array
    {
        return [
            'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', 'Unknown'
        ];
    }

    /**
     * Get available complexion options.
     */
    public static function getComplexionOptions(): array
    {
        return [
            'fair' => 'Fair',
            'medium' => 'Medium',
            'dark' => 'Dark',
            'very_dark' => 'Very Dark',
        ];
    }

    /**
     * Get available civil status options.
     */
    public static function getCivilStatusOptions(): array
    {
        return [
            'single' => 'Single',
            'married' => 'Married',
            'widowed' => 'Widowed',
            'separated' => 'Separated',
            'divorced' => 'Divorced',
            'annulled' => 'Annulled',
        ];
    }

    /**
     * Get available ID type options.
     */
    public static function getIdTypeOptions(): array
    {
        return [
            'philsys' => 'PhilSys ID',
            'voters_id' => 'Voter\'s ID',
            'sss' => 'SSS ID',
            'tin' => 'TIN',
            'umid' => 'UMID',
            'passport' => 'Passport',
            'drivers_license' => 'Driver\'s License',
            'postal_id' => 'Postal ID',
            'senior_citizen_id' => 'Senior Citizen ID',
            'pwd_id' => 'PWD ID',
            'other' => 'Other',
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
            'deceased' => 'Deceased',
            'moved' => 'Moved Out',
        ];
    }

    /**
     * Get available ethnicity options.
     */
    public static function getEthnicityOptions(): array
    {
        return [
            'filipino' => 'Filipino',
            'tagalog' => 'Tagalog',
            'cebuano' => 'Cebuano',
            'ilocano' => 'Ilocano',
            'hiligaynon' => 'Hiligaynon',
            'bicolano' => 'Bicolano',
            'waray' => 'Waray',
            'kapampangan' => 'Kapampangan',
            'pangasinense' => 'Pangasinense',
            'maranao' => 'Maranao',
            'maguindanao' => 'Maguindanao',
            'tausug' => 'Tausug',
            'chinese' => 'Chinese',
            'american' => 'American',
            'spanish' => 'Spanish',
            'japanese' => 'Japanese',
            'korean' => 'Korean',
            'indian' => 'Indian',
            'other' => 'Other',
        ];
    }

    /**
     * Get available religion options.
     */
    public static function getReligionOptions(): array
    {
        return [
            'roman_catholic' => 'Roman Catholic',
            'islam' => 'Islam',
            'iglesia_ni_cristo' => 'Iglesia ni Cristo',
            'seventh_day_adventist' => 'Seventh-day Adventist',
            'aglipayan' => 'Aglipayan',
            'baptist' => 'Baptist',
            'methodist' => 'Methodist',
            'presbyterian' => 'Presbyterian',
            'lutheran' => 'Lutheran',
            'pentecostal' => 'Pentecostal',
            'jehovahs_witness' => 'Jehovah\'s Witness',
            'buddhism' => 'Buddhism',
            'hinduism' => 'Hinduism',
            'judaism' => 'Judaism',
            'other_christian' => 'Other Christian',
            'other' => 'Other',
            'none' => 'None/No Religion',
        ];
    }

    /**
     * Get available educational attainment options.
     */
    public static function getEducationOptions(): array
    {
        return [
            'no_schooling' => 'No Schooling',
            'elementary_undergraduate' => 'Elementary Undergraduate',
            'elementary_graduate' => 'Elementary Graduate',
            'high_school_undergraduate' => 'High School Undergraduate',
            'high_school_graduate' => 'High School Graduate',
            'vocational' => 'Vocational/Technical',
            'college_undergraduate' => 'College Undergraduate',
            'college_graduate' => 'College Graduate',
            'post_graduate' => 'Post Graduate',
        ];
    }

    /**
     * Get available voter status options.
     */
    public static function getVoterStatusOptions(): array
    {
        return [
            'registered' => 'Registered Voter',
            'not_registered' => 'Not Registered',
            'not_eligible' => 'Not Eligible (Under 18)',
        ];
    }

    // ==================== HELPER METHODS ====================

    /**
     * Update senior citizen status based on age.
     */
    public function updateSeniorStatus(): void
    {
        $this->update(['is_senior' => $this->is_auto_senior]);
    }

    /**
     * Get zones for this inhabitant's barangay.
     */
    public function getAvailableZones(): array
    {
        // This can be enhanced to return actual zones for the barangay
        return range(1, 10); // Default zones 1-10
    }

    /**
     * Check if inhabitant can vote in the current barangay.
     */
    public function canVoteInBarangay(): bool
    {
        return $this->registered_voter && $this->resident_voter;
    }

    /**
     * Generate a unique inhabitant number.
     */
    public static function generateInhabitantNumber($barangayId): string
    {
        $barangay = Barangay::find($barangayId);
        $year = date('Y');
        $count = static::where('barangay_id', $barangayId)
                      ->whereYear('created_at', $year)
                      ->count() + 1;
        
        return sprintf('%s-%s-%04d', 
            $barangay->code ?? 'UNK', 
            $year, 
            $count
        );
    }

    /**
     * Handle cascading operations when an inhabitant is deleted.
     */
    protected static function handleCascadingDeletion($inhabitant, bool $isForceDelete): void
    {
        try {
            // Handle household memberships
            $householdMembers = $inhabitant->householdMembers()->get();
            
            foreach ($householdMembers as $member) {
                $household = $member->household;
                
                if ($isForceDelete) {
                    // Permanently remove from household
                    $member->forceDelete();
                } else {
                    // Mark as inactive but keep record
                    $member->update([
                        'status' => 'inactive',
                        'date_left' => now(),
                        'left_reason' => 'inhabitant_deleted'
                    ]);
                }
                
                // If this inhabitant was the head of household, clear the head
                if ($household && $household->head_id === $inhabitant->id) {
                    $household->update(['head_id' => null]);
                    
                    // Log head removal
                    activity('household')
                        ->causedBy(Auth::user())
                        ->performedOn($household)
                        ->withProperties([
                            'action' => 'head_removed',
                            'reason' => 'Head inhabitant deleted',
                            'former_head' => $inhabitant->full_name,
                            'household_number' => $household->household_number
                        ])
                        ->log('Household head removed due to inhabitant deletion');
                }
                
                // Update household member count
                if ($household) {
                    $household->updateMemberCount();
                }
            }

            // Handle program beneficiaries
            if ($isForceDelete) {
                // Remove all program associations
                $inhabitant->programBeneficiaries()->forceDelete();
            } else {
                // Mark as inactive
                $inhabitant->programBeneficiaries()->update([
                    'status' => 'inactive',
                    'ended_date' => now(),
                    'end_reason' => 'inhabitant_deleted'
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Error in cascading deletion for inhabitant', [
                'inhabitant_id' => $inhabitant->id,
                'is_force_delete' => $isForceDelete,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Handle cascading operations when an inhabitant is restored.
     */
    protected static function handleCascadingRestoration($inhabitant): void
    {
        try {
            // Reactivate household memberships that were marked inactive due to deletion
            $inhabitant->householdMembers()
                ->where('status', 'inactive')
                ->where('left_reason', 'inhabitant_deleted')
                ->update([
                    'status' => 'active',
                    'date_left' => null,
                    'left_reason' => null
                ]);

            // Update household member counts
            $households = $inhabitant->households()->get();
            foreach ($households as $household) {
                $household->updateMemberCount();
            }

            // Reactivate program beneficiaries that were marked inactive due to deletion
            $inhabitant->programBeneficiaries()
                ->where('status', 'inactive')
                ->where('end_reason', 'inhabitant_deleted')
                ->update([
                    'status' => 'approved', // Restore to approved status
                    'ended_date' => null,
                    'end_reason' => null
                ]);

        } catch (\Exception $e) {
            Log::error('Error in cascading restoration for inhabitant', [
                'inhabitant_id' => $inhabitant->id,
                'error' => $e->getMessage()
            ]);
        }
    }
}
