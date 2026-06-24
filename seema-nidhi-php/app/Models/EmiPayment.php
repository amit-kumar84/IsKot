<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmiPayment extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['paid_at' => 'datetime'];

    public function schedule(): BelongsTo { return $this->belongsTo(EmiSchedule::class, 'emi_schedule_id'); }
    public function user(): BelongsTo     { return $this->belongsTo(User::class); }
}
