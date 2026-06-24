<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmiSchedule extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['due_date' => 'date', 'paid_at' => 'date'];

    public function application(): BelongsTo { return $this->belongsTo(LoanApplication::class, 'loan_application_id'); }
    public function payments(): HasMany      { return $this->hasMany(EmiPayment::class); }

    public function isOverdue(): bool
    {
        return $this->status === 'pending' && $this->due_date->isPast();
    }
}
