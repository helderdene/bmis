<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Carbon\Carbon;

class Program extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'type',
        'status',
        'scope',
        'eligibility_criteria',
        'required_documents',
        'benefit_type',
        'benefit_amount',
        'benefit_description',
        'distribution_schedule',
        'start_date',
        'end_date',
        'registration_deadline',
        'max_beneficiaries',
        'total_budget',
        'allocated_budget',
        'implementing_agency',
        'funding_source',
        'program_code',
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
        'eligibility_criteria' => 'array',
        'required_documents' => 'array',
        'distribution_schedule' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
        'registration_deadline' => 'date',
        'max_beneficiaries' => 'integer',
        'benefit_amount' => 'decimal:2',
        'total_budget' => 'decimal:2',
        'allocated_budget' => 'decimal:2',
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the activity log options for this model.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'name', 'status', 'type', 'scope', 'start_date', 'end_date',
                'benefit_amount', 'total_budget', 'max_beneficiaries'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // ==================== RELATIONSHIPS ====================

    /**
     * Get the user who created this program.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated this program.
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the beneficiaries registered to this program.
     */
    public function beneficiaries()
    {
        return $this->hasMany(ProgramBeneficiary::class);
    }

    /**
     * Get the benefit distributions for this program.
     */
    public function distributions()
    {
        return $this->hasMany(BenefitDistribution::class);
    }

    /**
     * Get the inhabitants enrolled in this program.
     */
    public function inhabitants()
    {
        return $this->belongsToMany(Inhabitant::class, 'program_beneficiaries')
                    ->withPivot([
                        'status', 'registered_date', 'approved_date', 'eligibility_verified',
                        'calculated_benefit_amount', 'priority_score'
                    ])
                    ->withTimestamps();
    }

    // ==================== SCOPES ====================

    /**
     * Scope a query to only include active programs.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include programs accepting registrations.
     */
    public function scopeAcceptingRegistrations($query)
    {
        return $query->where('status', 'active')
                    ->where(function ($q) {
                        $q->whereNull('registration_deadline')
                          ->orWhere('registration_deadline', '>=', Carbon::today());
                    });
    }

    /**
     * Scope a query to only include programs by type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to only include programs by scope.
     */
    public function scopeOfScope($query, $scope)
    {
        return $query->where('scope', $scope);
    }

    // ==================== ACCESSORS & MUTATORS ====================

    /**
     * Get the program's status badge color.
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'active' => 'green',
            'inactive' => 'gray',
            'completed' => 'blue',
            'suspended' => 'red',
            default => 'gray'
        };
    }

    /**
     * Get the program's type display name.
     */
    public function getTypeDisplayAttribute()
    {
        return match($this->type) {
            'cash_assistance' => 'Cash Assistance',
            'food_assistance' => 'Food Assistance',
            'medical_assistance' => 'Medical Assistance',
            'educational_assistance' => 'Educational Assistance',
            'livelihood' => 'Livelihood Program',
            'infrastructure' => 'Infrastructure',
            'disaster_relief' => 'Disaster Relief',
            'senior_citizen' => 'Senior Citizen Program',
            'pwd_assistance' => 'PWD Assistance',
            'housing' => 'Housing Program',
            'other' => 'Other',
            default => $this->type
        };
    }

    /**
     * Check if program is currently accepting registrations.
     */
    public function getIsAcceptingRegistrationsAttribute()
    {
        if ($this->status !== 'active') {
            return false;
        }

        if ($this->registration_deadline && $this->registration_deadline->isPast()) {
            return false;
        }

        if ($this->max_beneficiaries && $this->beneficiaries()->count() >= $this->max_beneficiaries) {
            return false;
        }

        return true;
    }

    /**
     * Get the number of registered beneficiaries.
     */
    public function getBeneficiaryCountAttribute()
    {
        return $this->beneficiaries()->count();
    }

    /**
     * Get the number of approved beneficiaries.
     */
    public function getApprovedBeneficiaryCountAttribute()
    {
        return $this->beneficiaries()->where('status', 'approved')->count();
    }

    /**
     * Get the remaining budget.
     */
    public function getRemainingBudgetAttribute()
    {
        if (!$this->total_budget) {
            return null;
        }

        return $this->total_budget - ($this->allocated_budget ?? 0);
    }

    /**
     * Get the budget utilization percentage.
     */
    public function getBudgetUtilizationAttribute()
    {
        if (!$this->total_budget || $this->total_budget == 0) {
            return 0;
        }

        return round((($this->allocated_budget ?? 0) / $this->total_budget) * 100, 2);
    }

    // ==================== METHODS ====================

    /**
     * Check if an inhabitant is eligible for this program.
     */
    public function isInhabitantEligible(Inhabitant $inhabitant): bool
    {
        if (!$this->eligibility_criteria) {
            return true; // No criteria defined, all eligible
        }

        $criteria = $this->eligibility_criteria;

        // Check age requirements
        if (isset($criteria['min_age']) && $inhabitant->age < $criteria['min_age']) {
            return false;
        }

        if (isset($criteria['max_age']) && $inhabitant->age > $criteria['max_age']) {
            return false;
        }

        // Check gender requirements
        if (isset($criteria['gender']) && $inhabitant->gender !== $criteria['gender']) {
            return false;
        }

        // Check civil status requirements
        if (isset($criteria['civil_status']) && !in_array($inhabitant->civil_status, (array)$criteria['civil_status'])) {
            return false;
        }

        // Check 4Ps membership
        if (isset($criteria['is_4ps']) && $inhabitant->is_4ps !== $criteria['is_4ps']) {
            return false;
        }

        // Check senior citizen status
        if (isset($criteria['is_senior']) && $inhabitant->is_senior !== $criteria['is_senior']) {
            return false;
        }

        // Check PWD status
        if (isset($criteria['is_pwd']) && $inhabitant->is_pwd !== $criteria['is_pwd']) {
            return false;
        }

        // Check indigenous person status
        if (isset($criteria['is_ip']) && $inhabitant->is_ip !== $criteria['is_ip']) {
            return false;
        }

        // Check voter registration
        if (isset($criteria['registered_voter']) && $inhabitant->registered_voter !== $criteria['registered_voter']) {
            return false;
        }

        return true;
    }

    /**
     * Calculate benefit amount for a specific inhabitant.
     */
    public function calculateBenefitAmount(Inhabitant $inhabitant): ?float
    {
        if (!$this->benefit_amount) {
            return null;
        }

        // Base amount
        $amount = $this->benefit_amount;

        // Apply any multipliers based on eligibility criteria
        if ($this->metadata && isset($this->metadata['benefit_multipliers'])) {
            $multipliers = $this->metadata['benefit_multipliers'];

            if (isset($multipliers['senior_citizen']) && $inhabitant->is_senior) {
                $amount *= $multipliers['senior_citizen'];
            }

            if (isset($multipliers['pwd']) && $inhabitant->is_pwd) {
                $amount *= $multipliers['pwd'];
            }

            if (isset($multipliers['4ps']) && $inhabitant->is_4ps) {
                $amount *= $multipliers['4ps'];
            }
        }

        return round($amount, 2);
    }

    /**
     * Check if program has reached maximum beneficiaries.
     */
    public function hasReachedMaxBeneficiaries(): bool
    {
        if (!$this->max_beneficiaries) {
            return false;
        }

        return $this->beneficiaries()->count() >= $this->max_beneficiaries;
    }

    /**
     * Check if program has sufficient budget for new beneficiaries.
     */
    public function hasSufficientBudget(?float $amount = null): bool
    {
        if (!$this->total_budget) {
            return true; // No budget limit
        }

        $amount = $amount ?? $this->benefit_amount ?? 0;
        return $this->remaining_budget >= $amount;
    }

    /**
     * Recalculate and update the allocated budget based on current distributions.
     */
    public function recalculateAllocatedBudget(): void
    {
        $totalAllocated = $this->distributions()
            ->whereNotIn('status', ['cancelled'])
            ->sum('distributed_amount');

        $this->update(['allocated_budget' => $totalAllocated ?? 0]);
    }

    /**
     * Get the total distributed amount (completed distributions only).
     */
    public function getTotalDistributedAmountAttribute(): float
    {
        return $this->distributions()
            ->whereIn('status', ['distributed', 'received', 'verified', 'completed'])
            ->sum('distributed_amount') ?? 0;
    }

    /**
     * Get the total scheduled amount (scheduled distributions only).
     */
    public function getTotalScheduledAmountAttribute(): float
    {
        return $this->distributions()
            ->where('status', 'scheduled')
            ->sum('distributed_amount') ?? 0;
    }

    /**
     * Get budget status information.
     */
    public function getBudgetStatusAttribute(): array
    {
        return [
            'total_budget' => $this->total_budget ?? 0,
            'allocated_budget' => $this->allocated_budget ?? 0,
            'remaining_budget' => $this->remaining_budget ?? ($this->total_budget ?? 0),
            'total_distributed' => $this->total_distributed_amount,
            'total_scheduled' => $this->total_scheduled_amount,
            'utilization_percentage' => $this->budget_utilization,
            'is_over_budget' => $this->total_budget ? ($this->allocated_budget > $this->total_budget) : false,
            'is_budget_warning' => $this->total_budget ? ($this->budget_utilization >= 80) : false,
        ];
    }

    /**
     * Check if the program is over budget.
     */
    public function getIsOverBudgetAttribute(): bool
    {
        if (!$this->total_budget) {
            return false;
        }

        return ($this->allocated_budget ?? 0) > $this->total_budget;
    }

    /**
     * Check if the program has a budget warning (>= 80% utilized).
     */
    public function getHasBudgetWarningAttribute(): bool
    {
        return $this->budget_utilization >= 80;
    }
}
