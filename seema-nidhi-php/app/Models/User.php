<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'customer_id','mobile_number','email','password','mpin_hash','name','role',
        'status','device_id','last_login_at','failed_login_attempts','profile_completion','credit_score',
    ];

    protected $hidden = ['password','mpin_hash','remember_token'];

    protected $casts = [
        'last_login_at' => 'datetime',
    ];

    /* ---------- Relationships ---------- */
    public function profile(): HasOne          { return $this->hasOne(UserProfile::class); }
    public function loans(): HasMany           { return $this->hasMany(LoanApplication::class); }
    public function fds(): HasMany             { return $this->hasMany(FdAccount::class); }
    public function rds(): HasMany             { return $this->hasMany(RdAccount::class); }
    public function savingsAccounts(): HasMany { return $this->hasMany(SavingsAccount::class); }
    public function transactions(): HasMany    { return $this->hasMany(Transaction::class); }
    public function notifications(): HasMany   { return $this->hasMany(Notification::class); }

    /* ---------- Helpers ---------- */
    public function isAdmin(): bool    { return in_array($this->role, ['admin','manager']); }
    public function isStaff(): bool    { return in_array($this->role, ['admin','manager','officer','auditor','recovery']); }
    public function isCustomer(): bool { return $this->role === 'customer'; }

    public function totalSavings(): float
    {
        return (float) $this->savingsAccounts()->where('status','active')->sum('balance');
    }

    public function activeLoanAmount(): float
    {
        return (float) $this->loans()
            ->whereIn('status', ['active','disbursed','agreement_signed'])
            ->join('loan_offers', 'loan_offers.loan_application_id', '=', 'loan_applications.id')
            ->sum('loan_offers.approved_amount');
    }
}
