<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RdInstallment extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['due_date' => 'date', 'paid_at' => 'date'];
    public function account(): BelongsTo { return $this->belongsTo(RdAccount::class, 'rd_account_id'); }
}
