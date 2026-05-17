<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role',
        'bank_id', 'exchange_company_id', 'national_id', 'phone',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public const ROLE_CBL_ADMIN = 'cbl_admin';
    public const ROLE_BANK = 'bank';
    public const ROLE_EXCHANGE_COMPANY = 'exchange_company';
    public const ROLE_CITIZEN = 'citizen';

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }

    public function exchangeCompany()
    {
        return $this->belongsTo(ExchangeCompany::class);
    }

    public function citizenOrders()
    {
        return $this->hasMany(CitizenOrder::class);
    }

    public function isCblAdmin(): bool
    {
        return $this->role === self::ROLE_CBL_ADMIN;
    }

    public function isBank(): bool
    {
        return $this->role === self::ROLE_BANK;
    }

    public function isExchangeCompany(): bool
    {
        return $this->role === self::ROLE_EXCHANGE_COMPANY;
    }

    public function isCitizen(): bool
    {
        return $this->role === self::ROLE_CITIZEN;
    }
}
