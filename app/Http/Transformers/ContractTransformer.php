<?php

namespace App\Http\Transformers;

use App\Models\DailyContract;
use Illuminate\Support\Collection;

class ContractTransformer
{
    public function transform(DailyContract $contract): array
    {
        $contractDate = $contract->contract_date;
        $contractDateStr = $contractDate ? (\is_object($contractDate) && method_exists($contractDate, 'format') ? $contractDate->format('Y-m-d') : (string) $contractDate) : '';

        $exchangeCompany = $contract->relationLoaded('exchangeCompany') && $contract->exchangeCompany
            ? ['id' => $contract->exchangeCompany->id, 'name' => $contract->exchangeCompany->name]
            : null;
        $frozenByBank = $contract->relationLoaded('frozenByBank') && $contract->frozenByBank
            ? ['id' => $contract->frozenByBank->id, 'name' => $contract->frozenByBank->name]
            : null;

        return [
            'id' => $contract->id,
            'uuid' => $contract->uuid,
            'state' => $contract->stateForApi(),
            'contract_date' => $contractDateStr,
            'currency' => $contract->currency,
            'amount_foreign' => (float) $contract->amount_foreign,
            'amount_lyd' => (float) $contract->amount_lyd,
            'exchange_rate' => (float) $contract->exchange_rate,
            'cash_price' => $contract->cash_price ? (float) $contract->cash_price : (float) $contract->exchange_rate,
            'bank_transfer_price' => $contract->bank_transfer_price ? (float) $contract->bank_transfer_price : (float) $contract->exchange_rate,
            'status' => $contract->status,
            'submitted_at' => $contract->submitted_at?->toIso8601String(),
            'frozen_at' => $contract->frozen_at?->toIso8601String(),
            'cbl_approved_at' => $contract->cbl_approved_at?->toIso8601String(),
            'cbl_rejected_at' => $contract->cbl_rejected_at?->toIso8601String(),
            'rejection_reason' => $contract->rejection_reason,
            'exchange_company' => $exchangeCompany,
            'frozen_by_bank' => $frozenByBank,
        ];
    }

    /**
     * @param  Collection<int, DailyContract>|array  $contracts
     * @return array<int, array<string, mixed>>
     */
    public function transformCollection(Collection|array $contracts): array
    {
        $collection = $contracts instanceof Collection ? $contracts : collect($contracts);
        return $collection->map(fn (DailyContract $c) => $this->transform($c))->values()->all();
    }
}
