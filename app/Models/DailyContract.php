<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class DailyContract extends Model
{
    use HasFactory;

    protected $fillable = [
        'exchange_company_id', 'contract_date', 'currency',
        'amount_foreign', 'exchange_rate', 'amount_lyd',
        'cash_price', 'bank_transfer_price',
        'status', 'submitted_at', 'frozen_at', 'frozen_by_bank_id',
        'cbl_approved_at', 'cbl_rejected_at', 'rejection_reason',
    ];

    protected static function booted(): void
    {
        static::creating(function (DailyContract $contract) {
            if (empty($contract->uuid)) {
                $contract->uuid = (string) Str::uuid();
            }
        });
    }

    protected function casts(): array
    {
        return [
            'contract_date' => 'date',
            'amount_foreign' => 'decimal:2',
            'exchange_rate' => 'decimal:6',
            'amount_lyd' => 'decimal:2',
            'cash_price' => 'decimal:6',
            'bank_transfer_price' => 'decimal:6',
            'submitted_at' => 'datetime',
            'frozen_at' => 'datetime',
            'cbl_approved_at' => 'datetime',
            'cbl_rejected_at' => 'datetime',
        ];
    }

    /**
     * State as exposed to CBL API: pending (waiting bank), frozen, approved, rejected.
     */
    public function stateForApi(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT => 'draft',
            self::STATUS_SUBMITTED => 'pending',
            self::STATUS_FROZEN => 'frozen',
            self::STATUS_APPROVED => 'approved',
            self::STATUS_REJECTED => 'rejected',
            default => $this->status,
        };
    }

    public const STATUS_DRAFT = 'draft';
    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_FROZEN = 'frozen';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public function exchangeCompany(): BelongsTo
    {
        return $this->belongsTo(ExchangeCompany::class);
    }

    public function frozenByBank(): BelongsTo
    {
        return $this->belongsTo(Bank::class, 'frozen_by_bank_id');
    }

    public function citizenOrders(): HasMany
    {
        return $this->hasMany(CitizenOrder::class, 'daily_contract_id');
    }

    public function isFrozen(): bool
    {
        return $this->status === self::STATUS_FROZEN;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }
}
