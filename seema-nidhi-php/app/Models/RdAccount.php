<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RdAccount extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['start_date' => 'date', 'maturity_date' => 'date'];
    public function user(): BelongsTo         { return $this->belongsTo(User::class); }
    public function installments(): HasMany   { return $this->hasMany(RdInstallment::class); }
}
