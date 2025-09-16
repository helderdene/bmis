<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class BenefitDistribution extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'program_beneficiary_id',
        'program_id',
        'inhabitant_id',
        'barangay_id',
        'distribution_batch',
        'scheduled_date',
        'distributed_date',
        'status',
        'distributed_amount',
        'benefit_description',
        'distributed_items',
        'distribution_method',
        'distribution_reference',
        'distribution_location',
        'received_confirmed',
        'received_date',
        'received_time',
        'receiver_name',
        'receiver_relationship',
        'receiver_id_type',
        'receiver_id_number',
        'receiving_notes',
        'verified',
        'verified_date',
        'verified_by',
        'verification_notes',
        'verification_evidence',
        'quality_check_passed',
        'quality_check_notes',
        'quality_checked_by',
        'quality_check_date',
        'has_issues',
        'issues_reported',
        'resolution_notes',
        'resolved_date',
        'distributed_by',
        'recorded_by',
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
        'scheduled_date' => 'date',
        'distributed_date' => 'date',
        'received_date' => 'date',
        'received_time' => 'datetime',
        'verified_date' => 'date',
        'quality_check_date' => 'date',
        'resolved_date' => 'date',
        'distributed_amount' => 'decimal:2',
        'distributed_items' => 'array',
        'verification_evidence' => 'array',
        'issues_reported' => 'array',
        'received_confirmed' => 'boolean',
        'verified' => 'boolean',
        'quality_check_passed' => 'boolean',
        'has_issues' => 'boolean',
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
                'status', 'scheduled_date', 'distributed_date', 'received_date',
                'distributed_amount', 'received_confirmed', 'verified', 'has_issues'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // ==================== RELATIONSHIPS ====================

    /**
     * Get the program beneficiary this distribution belongs to.
     */
    public function programBeneficiary()
    {
        return $this->belongsTo(ProgramBeneficiary::class);
    }

    /**
     * Get the program this distribution belongs to.
     */
    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    /**
     * Get the inhabitant receiving the benefit.
     */
    public function inhabitant()
    {
        return $this->belongsTo(Inhabitant::class);
    }

    /**
     * Get the barangay this distribution belongs to.
     */
    public function barangay()
    {
        return $this->belongsTo(Barangay::class);
    }

    /**
     * Get the user who distributed the benefit.
     */
    public function distributedBy()
    {
        return $this->belongsTo(User::class, 'distributed_by');
    }

    /**
     * Get the user who recorded the distribution.
     */
    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    /**
     * Get the user who verified the distribution.
     */
    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Get the user who performed quality check.
     */
    public function qualityCheckedBy()
    {
        return $this->belongsTo(User::class, 'quality_checked_by');
    }

    /**
     * Get the user who last updated this distribution.
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // ==================== SCOPES ====================

    /**
     * Scope a query to only include distributions by status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include completed distributions.
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope a query to only include verified distributions.
     */
    public function scopeVerified($query)
    {
        return $query->where('verified', true);
    }

    /**
     * Scope a query to only include distributions with issues.
     */
    public function scopeWithIssues($query)
    {
        return $query->where('has_issues', true);
    }

    /**
     * Scope a query to filter by distribution batch.
     */
    public function scopeForBatch($query, $batch)
    {
        return $query->where('distribution_batch', $batch);
    }

    /**
     * Scope a query to filter by barangay.
     */
    public function scopeForBarangay($query, $barangayId)
    {
        return $query->where('barangay_id', $barangayId);
    }

    /**
     * Scope a query to filter by date range.
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('distributed_date', [$startDate, $endDate]);
    }

    // ==================== ACCESSORS & MUTATORS ====================

    /**
     * Get the distribution's status badge color.
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'scheduled' => 'blue',
            'distributed' => 'yellow',
            'received' => 'orange',
            'verified' => 'purple',
            'completed' => 'green',
            'cancelled' => 'red',
            default => 'gray'
        };
    }

    /**
     * Get the distribution's status display name.
     */
    public function getStatusDisplayAttribute()
    {
        return match($this->status) {
            'scheduled' => 'Scheduled',
            'distributed' => 'Distributed',
            'received' => 'Received',
            'verified' => 'Verified',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            default => $this->status
        };
    }

    /**
     * Get the distribution method display name.
     */
    public function getDistributionMethodDisplayAttribute()
    {
        return match($this->distribution_method) {
            'cash' => 'Cash',
            'check' => 'Check',
            'bank_transfer' => 'Bank Transfer',
            'mobile_wallet' => 'Mobile Wallet',
            'goods' => 'Goods/Items',
            'voucher' => 'Voucher',
            'service' => 'Service',
            'other' => 'Other',
            default => $this->distribution_method
        };
    }

    /**
     * Check if distribution is overdue.
     */
    public function getIsOverdueAttribute()
    {
        if (!$this->scheduled_date || $this->status === 'completed' || $this->status === 'cancelled') {
            return false;
        }

        return $this->scheduled_date->isPast();
    }

    /**
     * Get days since distribution.
     */
    public function getDaysSinceDistributionAttribute()
    {
        if (!$this->distributed_date) {
            return null;
        }

        return $this->distributed_date->diffInDays(now());
    }

    /**
     * Check if distribution needs verification.
     */
    public function getNeedsVerificationAttribute()
    {
        return $this->received_confirmed && !$this->verified;
    }

    // ==================== METHODS ====================

    /**
     * Mark distribution as distributed.
     */
    public function markDistributed(User $user, array $data = []): bool
    {
        $updateData = array_merge([
            'status' => 'distributed',
            'distributed_date' => now(),
            'distributed_by' => $user->id,
            'updated_by' => $user->id,
        ], $data);

        return $this->update($updateData);
    }

    /**
     * Mark distribution as received.
     */
    public function markReceived(User $user, array $data = []): bool
    {
        $updateData = array_merge([
            'status' => 'received',
            'received_confirmed' => true,
            'received_date' => now(),
            'received_time' => now(),
            'updated_by' => $user->id,
        ], $data);

        return $this->update($updateData);
    }

    /**
     * Verify the distribution.
     */
    public function verify(User $verifier, array $data = []): bool
    {
        $updateData = array_merge([
            'status' => 'verified',
            'verified' => true,
            'verified_date' => now(),
            'verified_by' => $verifier->id,
            'updated_by' => $verifier->id,
        ], $data);

        return $this->update($updateData);
    }

    /**
     * Complete the distribution.
     */
    public function complete(User $user, ?string $notes = null): bool
    {
        return $this->update([
            'status' => 'completed',
            'updated_by' => $user->id,
            'notes' => $notes,
        ]);
    }

    /**
     * Cancel the distribution.
     */
    public function cancel(User $user, string $reason): bool
    {
        return $this->update([
            'status' => 'cancelled',
            'updated_by' => $user->id,
            'notes' => $reason,
        ]);
    }

    /**
     * Perform quality check.
     */
    public function performQualityCheck(User $checker, bool $passed, ?string $notes = null): bool
    {
        return $this->update([
            'quality_check_passed' => $passed,
            'quality_check_date' => now(),
            'quality_checked_by' => $checker->id,
            'quality_check_notes' => $notes,
            'updated_by' => $checker->id,
        ]);
    }

    /**
     * Report issues with the distribution.
     */
    public function reportIssues(User $reporter, array $issues, ?string $notes = null): bool
    {
        return $this->update([
            'has_issues' => true,
            'issues_reported' => $issues,
            'notes' => $notes,
            'updated_by' => $reporter->id,
        ]);
    }

    /**
     * Resolve reported issues.
     */
    public function resolveIssues(User $resolver, ?string $resolutionNotes = null): bool
    {
        return $this->update([
            'has_issues' => false,
            'resolved_date' => now(),
            'resolution_notes' => $resolutionNotes,
            'updated_by' => $resolver->id,
        ]);
    }

    /**
     * Check if distribution can be verified.
     */
    public function canBeVerified(): bool
    {
        return $this->received_confirmed && !$this->verified && $this->status === 'received';
    }

    /**
     * Check if distribution can be completed.
     */
    public function canBeCompleted(): bool
    {
        return $this->verified && !$this->has_issues && $this->status === 'verified';
    }

    /**
     * Get verification status.
     */
    public function getVerificationStatus(): string
    {
        if (!$this->received_confirmed) {
            return 'not_received';
        }

        if (!$this->verified) {
            return 'pending_verification';
        }

        if ($this->has_issues) {
            return 'has_issues';
        }

        if ($this->status === 'completed') {
            return 'completed';
        }

        return 'verified';
    }

    /**
     * Generate distribution reference number.
     */
    public static function generateReferenceNumber(): string
    {
        $prefix = 'DIST';
        $date = now()->format('Ymd');
        $random = str_pad(mt_rand(0, 9999), 4, '0', STR_PAD_LEFT);
        
        return "{$prefix}-{$date}-{$random}";
    }

    /**
     * Create distribution batch identifier.
     */
    public static function generateBatchId(?string $programCode = null): string
    {
        $prefix = $programCode ?? 'BATCH';
        $date = now()->format('Ymd');
        $time = now()->format('His');
        
        return "{$prefix}-{$date}-{$time}";
    }
}
