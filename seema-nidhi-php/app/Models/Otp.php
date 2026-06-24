<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Otp extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $casts   = ['expires_at' => 'datetime', 'verified' => 'boolean'];

    public function isExpired(): bool { return now()->greaterThan($this->expires_at); }
}
