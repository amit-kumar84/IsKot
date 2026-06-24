<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LoanApplication extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'applicant_snapshot'    => 'array',
        'workflow_history'      => 'array',
        'field_geo'             => 'array',
        'submitted_at'          => 'datetime',
        'approved_at'           => 'datetime',
        'disbursed_at'          => 'datetime',
        'field_verified_at'     => 'datetime',
        'video_kyc_verified_at' => 'datetime',
    ];

    /* ---------- Relations ---------- */
    public function user(): BelongsTo       { return $this->belongsTo(User::class); }
    public function assignedTo(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to'); }
    public function documents(): HasMany    { return $this->hasMany(LoanDocument::class); }
    public function references(): HasMany   { return $this->hasMany(LoanReference::class); }
    public function offer(): HasOne         { return $this->hasOne(LoanOffer::class)->latestOfMany(); }
    public function agreement(): HasOne     { return $this->hasOne(LoanAgreement::class); }
    public function emiSchedule(): HasMany  { return $this->hasMany(EmiSchedule::class); }

    /* ---------- Workflow helpers ---------- */
    public function transitionTo(string $status, ?int $byUserId = null, ?string $note = null): void
    {
        $history = $this->workflow_history ?? [];
        $history[] = [
            'from'   => $this->status,
            'to'     => $status,
            'at'     => now()->toIso8601String(),
            'by'     => $byUserId,
            'note'   => $note,
        ];
        $this->update([
            'status'           => $status,
            'workflow_history' => $history,
        ]);
    }

    public function statusBadgeClass(): string
    {
        return match (true) {
            in_array($this->status, ['draft','submitted'])                       => 'badge-info',
            in_array($this->status, ['kyc_verification','credit_verification','field_verification','video_kyc']) => 'badge-warning',
            in_array($this->status, ['approved','offer_generated','offer_accepted','agreement_signed','disbursed','active']) => 'badge-success',
            in_array($this->status, ['rejected','offer_rejected'])               => 'badge-danger',
            default                                                              => 'badge-neutral',
        };
    }

    public function statusLabel(): string
    {
        return ucwords(str_replace('_', ' ', $this->status));
    }
}
