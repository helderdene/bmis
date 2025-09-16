<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class ProgramBeneficiary extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'program_id',
        'inhabitant_id',
        'barangay_id',
        'status',
        'registered_date',
        'registration_notes',
        'eligibility_verified',
        'eligibility_checklist',
        'submitted_documents',
        'eligibility_notes',
        'approved_date',
        'approved_by',
        'approval_notes',
        'rejected_date',
        'rejected_by',
        'rejection_reason',
        'calculated_benefit_amount',
        'benefit_details',
        'priority_score',
        'priority_justification',
        'registered_by',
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
        'registered_date' => 'date',
        'approved_date' => 'date',
        'rejected_date' => 'date',
        'eligibility_verified' => 'boolean',
        'eligibility_checklist' => 'array',
        'submitted_documents' => 'array',
        'benefit_details' => 'array',
        'calculated_benefit_amount' => 'decimal:2',
        'priority_score' => 'integer',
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
                'status', 'registered_date', 'approved_date', 'rejected_date',
                'eligibility_verified', 'calculated_benefit_amount', 'priority_score'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // ==================== RELATIONSHIPS ====================

    /**
     * Get the program this beneficiary is enrolled in.
     */
    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    /**
     * Get the inhabitant who is the beneficiary.
     */
    public function inhabitant()
    {
        return $this->belongsTo(Inhabitant::class);
    }

    /**
     * Get the barangay this beneficiary belongs to.
     */
    public function barangay()
    {
        return $this->belongsTo(Barangay::class);
    }

    /**
     * Get the user who registered this beneficiary.
     */
    public function registeredBy()
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    /**
     * Get the user who approved this beneficiary.
     */
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get the user who rejected this beneficiary.
     */
    public function rejectedBy()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    /**
     * Get the user who last updated this beneficiary.
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the benefit distributions for this beneficiary.
     */
    public function distributions()
    {
        return $this->hasMany(BenefitDistribution::class);
    }

    // ==================== SCOPES ====================

    /**
     * Scope a query to only include beneficiaries by status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include approved beneficiaries.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope a query to only include pending beneficiaries.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'registered');
    }

    /**
     * Scope a query to only include verified beneficiaries.
     */
    public function scopeVerified($query)
    {
        return $query->where('eligibility_verified', true);
    }

    /**
     * Scope a query to filter by barangay.
     */
    public function scopeForBarangay($query, $barangayId)
    {
        return $query->where('barangay_id', $barangayId);
    }

    /**
     * Scope a query to order by priority score.
     */
    public function scopeByPriority($query, $direction = 'desc')
    {
        return $query->orderBy('priority_score', $direction);
    }

    // ==================== ACCESSORS & MUTATORS ====================

    /**
     * Get the beneficiary's status badge color.
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'registered' => 'yellow',
            'approved' => 'green',
            'rejected' => 'red',
            'suspended' => 'orange',
            'completed' => 'blue',
            default => 'gray'
        };
    }

    /**
     * Get the status color for Tailwind CSS classes.
     */
    public function getStatusTailwindColorAttribute(): string
    {
        return match($this->status) {
            'completed' => 'bg-green-100 text-green-800',
            'approved' => 'bg-blue-100 text-blue-800',
            'rejected' => 'bg-red-100 text-red-800',
            'suspended' => 'bg-yellow-100 text-yellow-800',
            'registered' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    /**
     * Get the beneficiary's status display name.
     */
    public function getStatusDisplayAttribute()
    {
        return match($this->status) {
            'registered' => 'Registered',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'suspended' => 'Suspended',
            'completed' => 'Completed',
            default => $this->status
        };
    }

    /**
     * Check if the beneficiary is eligible for distribution.
     */
    public function getIsEligibleForDistributionAttribute()
    {
        return $this->status === 'approved' && $this->eligibility_verified;
    }

    /**
     * Get the total amount distributed to this beneficiary.
     */
    public function getTotalDistributedAmountAttribute()
    {
        return $this->distributions()
                    ->where('status', 'completed')
                    ->sum('distributed_amount');
    }

    /**
     * Get the number of completed distributions.
     */
    public function getCompletedDistributionsCountAttribute()
    {
        return $this->distributions()
                    ->where('status', 'completed')
                    ->count();
    }

    /**
     * Check if beneficiary has pending distributions.
     */
    public function getHasPendingDistributionsAttribute()
    {
        return $this->distributions()
                    ->whereIn('status', ['scheduled', 'distributed', 'received'])
                    ->exists();
    }

    // ==================== METHODS ====================

    /**
     * Approve the beneficiary.
     */
    public function approve(User $approver, ?string $notes = null): bool
    {
        $this->update([
            'status' => 'approved',
            'approved_date' => now(),
            'approved_by' => $approver->id,
            'approval_notes' => $notes,
            'eligibility_verified' => true,
            'updated_by' => $approver->id,
        ]);

        return true;
    }

    /**
     * Reject the beneficiary.
     */
    public function reject(User $rejector, string $reason): bool
    {
        $this->update([
            'status' => 'rejected',
            'rejected_date' => now(),
            'rejected_by' => $rejector->id,
            'rejection_reason' => $reason,
            'updated_by' => $rejector->id,
        ]);

        return true;
    }

    /**
     * Verify eligibility.
     */
    public function verifyEligibility(User $verifier, array $checklist = [], ?string $notes = null): bool
    {
        $this->update([
            'eligibility_verified' => true,
            'eligibility_checklist' => $checklist,
            'eligibility_notes' => $notes,
            'updated_by' => $verifier->id,
        ]);

        return true;
    }

    /**
     * Calculate priority score based on inhabitant data.
     */
    public function calculatePriorityScore(): int
    {
        $score = 0;
        $inhabitant = $this->inhabitant;

        if (!$inhabitant) {
            return $score;
        }

        // Base scoring factors
        if ($inhabitant->is_senior) $score += 15;
        if ($inhabitant->is_pwd) $score += 15;
        if ($inhabitant->is_4ps) $score += 10;
        if ($inhabitant->is_ip) $score += 10;

        // Age-based scoring
        $age = $inhabitant->age;
        if ($age >= 80) $score += 20;
        elseif ($age >= 70) $score += 15;
        elseif ($age >= 60) $score += 10;
        elseif ($age <= 5) $score += 15; // Very young children

        // Civil status considerations
        if (in_array($inhabitant->civil_status, ['widowed', 'separated'])) {
            $score += 5;
        }

        // Program-specific scoring
        if ($this->program && $this->program->metadata) {
            $programScoring = $this->program->metadata['priority_scoring'] ?? [];
            
            foreach ($programScoring as $criteria => $points) {
                if (isset($inhabitant->$criteria) && $inhabitant->$criteria) {
                    $score += $points;
                }
            }
        }

        return $score;
    }

    /**
     * Update priority score.
     */
    public function updatePriorityScore(?string $justification = null): void
    {
        $this->update([
            'priority_score' => $this->calculatePriorityScore(),
            'priority_justification' => $justification,
        ]);
    }

    /**
     * Check if all required documents are submitted.
     */
    public function hasAllRequiredDocuments(): bool
    {
        if (!$this->program || !$this->program->required_documents) {
            return true; // No documents required
        }

        $required = $this->program->required_documents;
        $submitted = $this->submitted_documents ?? [];

        foreach ($required as $document) {
            if (!in_array($document, $submitted)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get missing required documents.
     */
    public function getMissingDocuments(): array
    {
        if (!$this->program || !$this->program->required_documents) {
            return [];
        }

        $required = $this->program->required_documents;
        $submitted = $this->submitted_documents ?? [];

        return array_diff($required, $submitted);
    }

    /**
     * Mark document as submitted.
     */
    public function submitDocument(string $document): void
    {
        $submitted = $this->submitted_documents ?? [];
        
        if (!in_array($document, $submitted)) {
            $submitted[] = $document;
            $this->update(['submitted_documents' => $submitted]);
        }
    }

    /**
     * Check if beneficiary can receive distribution.
     */
    public function canReceiveDistribution(): bool
    {
        return $this->status === 'approved' 
            && $this->eligibility_verified 
            && $this->hasAllRequiredDocuments();
    }

    /**
     * Get the detailed status considering distribution progress.
     */
    public function getDetailedStatusAttribute(): string
    {
        // Base status
        $baseStatus = $this->status;
        
        if ($baseStatus === 'approved') {
            $completedDistributions = $this->distributions()->where('status', 'completed')->count();
            $pendingDistributions = $this->distributions()->whereIn('status', ['scheduled', 'distributed', 'received'])->count();
            
            if ($completedDistributions > 0 && $pendingDistributions === 0) {
                return 'Benefits Completed';
            } elseif ($pendingDistributions > 0) {
                return 'Distribution In Progress';
            } else {
                return 'Approved - Awaiting Distribution';
            }
        }
        
        return ucfirst($baseStatus);
    }

}
