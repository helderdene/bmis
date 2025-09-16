<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Barangay extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'code',
        'district',
        'legislative_district',
        'zone',
        'latitude',
        'longitude',
        'boundaries',
        'area_hectares',
        'city',
        'province',
        'region',
        'zip_code',
        'barangay_hall_address',
        'contact_number',
        'email',
        'population',
        'households',
        'voters',
        'is_active',
        'notes',
        'metadata',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'legislative_district' => 'integer',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'area_hectares' => 'decimal:4',
        'population' => 'integer',
        'households' => 'integer',
        'voters' => 'integer',
        'is_active' => 'boolean',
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
     * Get the activity log options for this model.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'code', 'district', 'is_active'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * Get the full name of the barangay with district.
     */
    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: fn () => "Barangay {$this->name}, District {$this->district}"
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
     * Get the administrative district number.
     */
    protected function districtNumber(): Attribute
    {
        return Attribute::make(
            get: fn () => (int) filter_var($this->district, FILTER_SANITIZE_NUMBER_INT)
        );
    }

    /**
     * Scope to filter by district.
     */
    public function scopeByDistrict($query, $district)
    {
        return $query->where('district', $district);
    }

    /**
     * Scope to filter by active status.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter by city.
     */
    public function scopeByCity($query, $city = 'Manila')
    {
        return $query->where('city', $city);
    }

    /**
     * Scope to search by name.
     */
    public function scopeSearchByName($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%");
    }

    /**
     * Get inhabitants for this barangay.
     */
    public function inhabitants()
    {
        return $this->hasMany(Inhabitant::class);
    }

    /**
     * Get households for this barangay.
     */
    public function households()
    {
        return $this->hasMany(Household::class);
    }

    /**
     * Get officials for this barangay.
     */
    public function officials()
    {
        return $this->hasMany(Official::class);
    }

    /**
     * Get users assigned to this barangay.
     */
    public function users()
    {
        return $this->hasMany(User::class);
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
     * Get all Manila administrative districts.
     */
    public static function getManilaDistricts(): array
    {
        return [
            '1st District',
            '2nd District',
            '3rd District',
            '4th District',
            '5th District',
            '6th District',
            '7th District',
            '8th District',
            '9th District',
            '10th District',
            '11th District',
            '12th District',
            '13th District',
            '14th District',
            '15th District',
            '16th District',
        ];
    }

    /**
     * Update population statistics.
     */
    public function updatePopulationStats(?int $population = null, ?int $households = null, ?int $voters = null)
    {
        $this->update([
            'population' => $population ?? $this->population,
            'households' => $households ?? $this->households,
            'voters' => $voters ?? $this->voters,
        ]);
    }

    /**
     * Format for display in dropdowns and forms.
     */
    public function getDisplayNameAttribute(): string
    {
        return "{$this->name} (District {$this->district})";
    }
}
