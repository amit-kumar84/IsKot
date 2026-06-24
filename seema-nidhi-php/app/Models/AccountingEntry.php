<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountingEntry extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['entry_date' => 'date'];
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
}
