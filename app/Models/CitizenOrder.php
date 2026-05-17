<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CitizenOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'exchange_company_id', 'daily_contract_id',
        'currency', 'amount_foreign', 'amount_lyd', 'exchange_rate',
        'service_type', 'national_id', 'phone', 'status', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'amount_foreign' => 'decimal:2',
            'amount_lyd' => 'decimal:2',
            'exchange_rate' => 'decimal:6',
            'completed_at' => 'datetime',
        ];
    }

    public const SERVICE_CASH = 'cash';
    public const SERVICE_FAST_TRANSFER = 'fast_transfer';
    public const SERVICE_CARD_LOAD = 'card_load';

    public const STATUS_PENDING = 'pending';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_REJECTED = 'rejected';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function exchangeCompany(): BelongsTo
    {
        return $this->belongsTo(ExchangeCompany::class);
    }

    public function dailyContract(): BelongsTo
    {
        return $this->belongsTo(DailyContract::class);
    }
}
