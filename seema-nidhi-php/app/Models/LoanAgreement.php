<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanAgreement extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['digitally_signed' => 'boolean', 'signed_at' => 'datetime'];
    public function application(): BelongsTo { return $this->belongsTo(LoanApplication::class, 'loan_application_id'); }
}
