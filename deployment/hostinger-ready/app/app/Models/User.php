<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, HasRoles, SoftDeletes, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'first_name',
        'last_name',
        'middle_name',
        'position',
        'department',
        'phone',
        'barangay_code',
        'is_active',
        'last_login_at',
        'must_change_password',
        'password_changed_at',
        'two_factor_enabled',
        'approved_at',
        'approved_by',
        'notes',
        'preferences',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
            'password_changed_at' => 'datetime',
            'approved_at' => 'datetime',
            'is_active' => 'boolean',
            'must_change_password' => 'boolean',
            'two_factor_enabled' => 'boolean',
            'deleted_at' => 'datetime',
            'preferences' => 'array',
        ];
    }

    /**
     * Get the activity log options for this model.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'name', 'email', 'position', 'department', 'barangay_code',
                'is_active', 'roles', 'last_login_at'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "User account {$eventName}")
            ->useLogName('user_management');
    }

    /**
     * Get the barangay that this user is assigned to.
     */
    public function barangay(): BelongsTo
    {
        return $this->belongsTo(Barangay::class, 'barangay_code', 'code');
    }

    /**
     * Get the user who approved this account.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get the user's barangay ID.
     */
    public function getBarangayIdAttribute(): ?int
    {
        return $this->barangay?->id;
    }

    /**
     * Get the user's full name.
     */
    public function getFullNameAttribute(): string
    {
        $parts = array_filter([$this->first_name, $this->middle_name, $this->last_name]);
        return implode(' ', $parts) ?: $this->name;
    }

    /**
     * Get the user's display name for the interface.
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->full_name ?: $this->name;
    }

    /**
     * Check if the user needs to change their password.
     */
    public function needsPasswordChange(): bool
    {
        if ($this->must_change_password) {
            return true;
        }

        // Check if password is older than configured expiry
        $expiryDays = config('security.passwords.expiry_days', 90);
        if ($this->password_changed_at && $this->password_changed_at->addDays($expiryDays)->isPast()) {
            return true;
        }

        return false;
    }

    /**
     * Check if the user can access a specific barangay.
     */
    public function canAccessBarangay(string $barangayCode): bool
    {
        // Super admin can access all barangays
        if ($this->hasRole('super_admin')) {
            return true;
        }

        // Admin can access multiple barangays (implement logic as needed)
        if ($this->hasRole('admin')) {
            // For now, admin can access all, but this can be restricted
            return true;
        }

        // Regular users can only access their assigned barangay
        return $this->barangay_code === $barangayCode;
    }

    /**
     * Get the user's accessible barangay codes.
     */
    public function getAccessibleBarangayCodes(): array
    {
        try {
            if ($this->hasRole(['super_admin', 'admin'])) {
                // Return all barangay codes for admins
                return \App\Models\Barangay::pluck('code')->toArray();
            }
        } catch (\Exception $e) {
            // If role check fails, continue to regular user logic
        }

        // Regular users can only access their assigned barangay
        return $this->barangay_code ? [$this->barangay_code] : [];
    }

    /**
     * Check if the user is a government official.
     */
    public function isGovernmentOfficial(): bool
    {
        return $this->hasAnyRole(['super_admin', 'admin', 'approver']);
    }

    /**
     * Update last login timestamp.
     */
    public function updateLastLogin(): void
    {
        $this->update(['last_login_at' => now()]);
    }

    /**
     * Mark password as changed.
     */
    public function markPasswordAsChanged(): void
    {
        $this->update([
            'password_changed_at' => now(),
            'must_change_password' => false,
        ]);
    }

    /**
     * Approve this user account.
     */
    public function approve(User $approver): void
    {
        $this->update([
            'approved_at' => now(),
            'approved_by' => $approver->id,
            'is_active' => true,
        ]);
    }

    /**
     * Scope to filter by barangay.
     */
    public function scopeForBarangay($query, string $barangayCode)
    {
        return $query->where('barangay_code', $barangayCode);
    }

    /**
     * Scope to filter active users only.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter pending approval users.
     */
    public function scopePendingApproval($query)
    {
        return $query->whereNull('approved_at')->where('is_active', false);
    }

    /**
     * Scope to filter users needing password change.
     */
    public function scopeNeedsPasswordChange($query)
    {
        $expiryDays = config('security.passwords.expiry_days', 90);
        $expiryDate = now()->subDays($expiryDays);

        return $query->where(function ($q) use ($expiryDate) {
            $q->where('must_change_password', true)
              ->orWhere('password_changed_at', '<', $expiryDate)
              ->orWhereNull('password_changed_at');
        });
    }
}
