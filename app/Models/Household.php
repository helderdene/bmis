<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Support\Facades\Auth;

class Household extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        // Core Household Info
        'household_id',
        'head_id',
        'address',
        'zone',
        'member_count',

        // Household Classification
        'household_type',
        'household_unit',

        // Socioeconomic & Utilities
        'income_bracket',
        'housing_tenure',
        'water_source',
        'sanitation_type',
        'electricity_source',

        // Geographic Coordinates
        'latitude',
        'longitude',
        'location_accuracy',
        'map_notes',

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
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'member_count' => 'integer',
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
     * Boot the model to set up auto-calculations and audit trail.
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-update member count when household is saved
        static::saved(function ($household) {
            // Delay the update to avoid infinite recursion
            static::withoutEvents(function () use ($household) {
                $household->updateMemberCount();
            });
        });

        // Log soft deletes
        static::deleting(function ($household) {
            if ($household->isForceDeleting()) {
                activity('household')
                    ->causedBy(Auth::user())
                    ->performedOn($household)
                    ->withProperties([
                        'action' => 'force_deleted',
                        'household_number' => $household->household_number,
                        'household_id' => $household->id,
                        'head_name' => $household->head?->full_name,
                        'address' => $household->address,
                        'barangay' => $household->barangay?->name,
                        'member_count' => $household->member_count,
                        'deleted_at' => now(),
                        'reason' => 'Permanent deletion'
                    ])
                    ->log('Household permanently deleted');
            } else {
                activity('household')
                    ->causedBy(Auth::user())
                    ->performedOn($household)
                    ->withProperties([
                        'action' => 'soft_deleted',
                        'household_number' => $household->household_number,
                        'household_id' => $household->id,
                        'head_name' => $household->head?->full_name,
                        'address' => $household->address,
                        'barangay' => $household->barangay?->name,
                        'member_count' => $household->member_count,
                        'deleted_at' => now(),
                        'reason' => 'Soft deletion - can be restored'
                    ])
                    ->log('Household moved to trash');
            }
        });

        // Log restores
        static::restored(function ($household) {
            activity('household')
                ->causedBy(auth()->user())
                ->performedOn($household)
                ->withProperties([
                    'action' => 'restored',
                    'household_number' => $household->household_number,
                    'household_id' => $household->id,
                    'head_name' => $household->head?->full_name,
                    'address' => $household->address,
                    'barangay' => $household->barangay?->name,
                    'restored_at' => now(),
                    'restored_from_deleted_at' => $household->deleted_at
                ])
                ->log('Household restored from trash');
        });
    }

    /**
     * Get the activity log options for this model.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'household_id', 'head_id', 'address', 'zone', 'member_count',
                'household_type', 'barangay_id', 'status'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // ==================== RELATIONSHIPS ====================

    /**
     * Get the barangay that this household belongs to.
     */
    public function barangay()
    {
        return $this->belongsTo(Barangay::class);
    }

    /**
     * Get the head of household.
     */
    public function head()
    {
        return $this->belongsTo(Inhabitant::class, 'head_id');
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
     * Get the household members for this household.
     */
    public function householdMembers()
    {
        return $this->hasMany(HouseholdMember::class);
    }

    /**
     * Get the inhabitants that belong to this household.
     */
    public function members()
    {
        return $this->belongsToMany(Inhabitant::class, 'household_members')
                    ->withPivot(['relationship_to_head', 'date_joined', 'date_left', 'status', 'is_primary_residence'])
                    ->withTimestamps();
    }

    /**
     * Get the active members of this household.
     */
    public function activeMembers()
    {
        return $this->belongsToMany(Inhabitant::class, 'household_members')
                    ->withPivot(['relationship_to_head', 'date_joined', 'date_left', 'status', 'is_primary_residence'])
                    ->wherePivot('status', 'active')
                    ->whereNotIn('inhabitants.status', ['deceased', 'inactive'])
                    ->withTimestamps();
    }

    /**
     * Get children in this household.
     */
    public function children()
    {
        return $this->belongsToMany(Inhabitant::class, 'household_members')
                    ->withPivot(['relationship_to_head', 'date_joined', 'date_left', 'status', 'is_primary_residence'])
                    ->wherePivotIn('relationship_to_head', ['child', 'stepchild', 'adopted_child', 'foster_child'])
                    ->wherePivot('status', 'active')
                    ->where('inhabitants.status', 'active')
                    ->withTimestamps();
    }

    /**
     * Get adults in this household (18+).
     */
    public function adults()
    {
        return $this->belongsToMany(Inhabitant::class, 'household_members')
                    ->withPivot(['relationship_to_head', 'date_joined', 'date_left', 'status', 'is_primary_residence'])
                    ->wherePivot('status', 'active')
                    ->where('inhabitants.status', 'active')
                    ->whereRaw('TIMESTAMPDIFF(YEAR, inhabitants.birth_date, CURDATE()) >= 18')
                    ->withTimestamps();
    }

    /**
     * Get spouse/partner of the head of household.
     */
    public function spouse()
    {
        return $this->belongsToMany(Inhabitant::class, 'household_members')
                    ->withPivot(['relationship_to_head', 'date_joined', 'date_left', 'status', 'is_primary_residence'])
                    ->wherePivotIn('relationship_to_head', ['spouse', 'partner'])
                    ->wherePivot('status', 'active')
                    ->where('inhabitants.status', 'active')
                    ->withTimestamps()
                    ->first();
    }

    // ==================== COMPUTED ATTRIBUTES ====================

    /**
     * Get the full address with zone.
     */
    protected function fullAddress(): Attribute
    {
        return Attribute::make(
            get: function () {
                $address = $this->address;
                if ($this->zone) {
                    $address .= ", Zone {$this->zone}";
                }
                if ($this->barangay) {
                    $address .= ", Barangay {$this->barangay->name}";
                }
                return $address;
            }
        );
    }

    /**
     * Get the formatted coordinates.
     */
    protected function coordinates(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->latitude && $this->longitude 
                ? "{$this->latitude}, {$this->longitude}" 
                : null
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
                    'abandoned' => ['text' => 'Abandoned', 'color' => 'red'],
                    'relocated' => ['text' => 'Relocated', 'color' => 'orange'],
                    default => ['text' => 'Unknown', 'color' => 'gray'],
                };
            }
        );
    }

    /**
     * Get the formatted income bracket display.
     */
    protected function incomeBracketDisplay(): Attribute
    {
        return Attribute::make(
            get: function () {
                return match ($this->income_bracket) {
                    'low' => 'Low (< ₱10,000)',
                    'medium' => 'Medium (₱10,000 - ₱50,000)',
                    'high' => 'High (> ₱50,000)',
                    default => 'Not specified',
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
     * Scope to filter active households.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to filter by zone.
     */
    public function scopeByZone($query, $zone)
    {
        return $query->where('zone', $zone);
    }

    /**
     * Scope to filter by household type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('household_type', $type);
    }

    /**
     * Scope to filter by income bracket.
     */
    public function scopeByIncome($query, $bracket)
    {
        return $query->where('income_bracket', $bracket);
    }

    /**
     * Scope to filter by housing tenure.
     */
    public function scopeByTenure($query, $tenure)
    {
        return $query->where('housing_tenure', $tenure);
    }

    /**
     * Scope to filter households with coordinates.
     */
    public function scopeWithCoordinates($query)
    {
        return $query->whereNotNull('latitude')->whereNotNull('longitude');
    }

    /**
     * Scope to search by address.
     */
    public function scopeSearchByAddress($query, $search)
    {
        return $query->where('address', 'like', "%{$search}%");
    }

    /**
     * Scope to filter by member count range.
     */
    public function scopeByMemberCountRange($query, $min = null, $max = null)
    {
        if ($min) {
            $query->where('member_count', '>=', $min);
        }
        if ($max) {
            $query->where('member_count', '<=', $max);
        }
        return $query;
    }

    // ==================== STATIC METHODS ====================

    /**
     * Get available household type options.
     */
    public static function getHouseholdTypeOptions(): array
    {
        return [
            'nuclear' => 'Nuclear',
            'single_parent' => 'Single Parent',
            'extended' => 'Extended',
            'childless' => 'Childless',
            'grandparent_led' => 'Grandparent-led',
            'stepfamily' => 'Stepfamily',
            'other' => 'Other',
        ];
    }

    /**
     * Get available household unit type options.
     */
    public static function getHouseholdUnitOptions(): array
    {
        return [
            'single_family_house' => 'Single-family House',
            'townhouse' => 'Townhouse',
            'condominium' => 'Condominium',
            'duplex' => 'Duplex',
            'mobile_home' => 'Mobile Home',
            'informal_dwelling' => 'Informal Dwelling',
            'apartment' => 'Apartment',
            'boarding_house' => 'Boarding House',
            'other' => 'Other',
        ];
    }

    /**
     * Get available income bracket options.
     */
    public static function getIncomeBracketOptions(): array
    {
        return [
            'low' => 'Low (< ₱10,000)',
            'medium' => 'Medium (₱10,000 - ₱50,000)',
            'high' => 'High (> ₱50,000)',
        ];
    }

    /**
     * Get available housing tenure options.
     */
    public static function getHousingTenureOptions(): array
    {
        return [
            'owned' => 'Owned',
            'rented' => 'Rented',
            'rent_free' => 'Rent-free',
            'informal_settler' => 'Informal Settler',
            'caretaker' => 'Caretaker',
        ];
    }

    /**
     * Get available water source options.
     */
    public static function getWaterSourceOptions(): array
    {
        return [
            'faucet' => 'Faucet (Piped)',
            'deep_well' => 'Deep Well',
            'shallow_well' => 'Shallow Well',
            'public_standpipe' => 'Public Standpipe',
            'spring' => 'Spring',
            'rainwater' => 'Rainwater',
            'water_vendor' => 'Water Vendor',
            'other' => 'Other',
        ];
    }

    /**
     * Get available sanitation type options.
     */
    public static function getSanitationTypeOptions(): array
    {
        return [
            'water_sealed' => 'Water-sealed',
            'pit_latrine' => 'Pit Latrine',
            'open_pit' => 'Open Pit',
            'pour_flush' => 'Pour Flush',
            'composting' => 'Composting Toilet',
            'none' => 'None',
            'shared' => 'Shared Facility',
        ];
    }

    /**
     * Get available electricity source options.
     */
    public static function getElectricitySourceOptions(): array
    {
        return [
            'grid' => 'Electric Grid',
            'solar' => 'Solar Panel',
            'generator' => 'Generator',
            'battery' => 'Battery',
            'candle_kerosene' => 'Candle/Kerosene',
            'none' => 'None',
        ];
    }

    /**
     * Get available location accuracy options.
     */
    public static function getLocationAccuracyOptions(): array
    {
        return [
            'manual' => 'Manual Entry',
            'gps_device' => 'GPS Device',
            'google_maps' => 'Google Maps Pin',
            'geocoded' => 'Geocoded Address',
            'approximate' => 'Approximate',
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
            'abandoned' => 'Abandoned',
            'relocated' => 'Relocated',
        ];
    }

    // ==================== HELPER METHODS ====================

    /**
     * Generate a unique household ID.
     */
    public static function generateHouseholdId($barangayId): string
    {
        $barangay = Barangay::find($barangayId);
        $year = date('Y');
        $count = static::where('barangay_id', $barangayId)
                      ->whereYear('created_at', $year)
                      ->count() + 1;
        
        return sprintf('HH-%s-%s-%04d', 
            $barangay->code ?? 'MNL', 
            $year, 
            $count
        );
    }

    /**
     * Update member count based on actual household members.
     */
    public function updateMemberCount(): void
    {
        $activeCount = $this->householdMembers()
                           ->whereIn('status', ['active', 'temporary'])
                           ->count();
        
        $this->update(['member_count' => $activeCount]);
    }

    /**
     * Check if coordinates are within Manila bounds.
     */
    public function isWithinManilaBounds(): bool
    {
        if (!$this->latitude || !$this->longitude) {
            return false;
        }

        // Manila bounds: 14.3°–14.8°N, 120.8°–121.1°E
        return ($this->latitude >= 14.3 && $this->latitude <= 14.8) &&
               ($this->longitude >= 120.8 && $this->longitude <= 121.1);
    }

    /**
     * Calculate distance to another household in kilometers.
     */
    public function distanceTo(Household $other): ?float
    {
        if (!$this->latitude || !$this->longitude || !$other->latitude || !$other->longitude) {
            return null;
        }

        $earthRadius = 6371; // km

        $lat1Rad = deg2rad($this->latitude);
        $lat2Rad = deg2rad($other->latitude);
        $deltaLatRad = deg2rad($other->latitude - $this->latitude);
        $deltaLngRad = deg2rad($other->longitude - $this->longitude);

        $a = sin($deltaLatRad / 2) * sin($deltaLatRad / 2) +
             cos($lat1Rad) * cos($lat2Rad) *
             sin($deltaLngRad / 2) * sin($deltaLngRad / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * Get households within a certain radius (in km).
     */
    public function nearbyHouseholds(float $radiusKm = 1.0)
    {
        if (!$this->latitude || !$this->longitude) {
            return collect();
        }

        // Simple bounding box calculation (approximate)
        $degreeDistance = $radiusKm / 111; // Rough conversion: 1 degree ≈ 111 km

        return static::where('id', '!=', $this->id)
            ->whereBetween('latitude', [
                $this->latitude - $degreeDistance,
                $this->latitude + $degreeDistance
            ])
            ->whereBetween('longitude', [
                $this->longitude - $degreeDistance,
                $this->longitude + $degreeDistance
            ])
            ->get()
            ->filter(function ($household) use ($radiusKm) {
                return $this->distanceTo($household) <= $radiusKm;
            });
    }

    /**
     * Validate head of household assignment.
     */
    public function validateHeadOfHousehold(): bool
    {
        if (!$this->head_id) {
            return false;
        }

        // Check if head belongs to this household's barangay
        $head = $this->head;
        return $head && $head->barangay_id === $this->barangay_id && $head->status === 'active';
    }

    /**
     * Get zones for this household's barangay.
     */
    public function getAvailableZones(): array
    {
        // This can be enhanced to return actual zones for the barangay
        return range(1, 10); // Default zones 1-10
    }
}
