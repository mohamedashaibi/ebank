<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExchangeCompany extends Model
{
    use HasFactory;

    protected $fillable = [
        'bank_id', 'name', 'cbl_key', 'iban',
        'balance_lyd', 'reserved_lyd', 'is_active', 'static_ip',
    ];

    protected function casts(): array
    {
        return [
            'balance_lyd' => 'decimal:2',
            'reserved_lyd' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }

    public function apiKeys(): HasMany
    {
        return $this->hasMany(ExchangeCompanyApiKey::class, 'exchange_company_id');
    }

    public function dailyContracts(): HasMany
    {
        return $this->hasMany(DailyContract::class, 'exchange_company_id');
    }

    public function citizenOrders(): HasMany
    {
        return $this->hasMany(CitizenOrder::class, 'exchange_company_id');
    }

    public function availableBalanceLyd(): float
    {
        return (float) $this->balance_lyd - (float) $this->reserved_lyd;
    }
}
