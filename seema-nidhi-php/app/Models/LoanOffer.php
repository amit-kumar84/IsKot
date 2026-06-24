<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanOffer extends Model
{
    protected $guarded = ['id'];
    protected $casts = [
        'start_date'   => 'date',
        'end_date'     => 'date',
        'offered_at'   => 'datetime',
        'responded_at' => 'datetime',
    ];
    public function application(): BelongsTo { return $this->belongsTo(LoanApplication::class, 'loan_application_id'); }
}
