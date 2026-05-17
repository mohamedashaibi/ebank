<?php

namespace App\Services\Cbl;

use App\Models\DailyContract;

class CblContractService
{
    public function approve(DailyContract $contract): DailyContract
    {
        if ($contract->status !== DailyContract::STATUS_FROZEN) {
            throw new \DomainException(__('العقد غير مجمد أو تمت معالجته.'));
        }
        $contract->update([
            'status' => DailyContract::STATUS_APPROVED,
            'cbl_approved_at' => now(),
        ]);
        return $contract->fresh();
    }

    public function reject(int $contractId, string $reason): DailyContract
    {
        $contract = DailyContract::findOrFail($contractId);
        if ($contract->status !== DailyContract::STATUS_FROZEN) {
            throw new \DomainException(__('العقد غير مجمد.'));
        }
        $company = $contract->exchangeCompany;
        $contract->update([
            'status' => DailyContract::STATUS_REJECTED,
            'cbl_rejected_at' => now(),
            'rejection_reason' => $reason,
        ]);
        $company->decrement('reserved_lyd', $contract->amount_lyd);
        return $contract->fresh();
    }

    /**
     * @param  array<int>  $contractIds
     * @return int Number of contracts approved
     */
    public function approveBatch(array $contractIds): int
    {
        return (int) DailyContract::whereIn('id', $contractIds)
            ->where('status', DailyContract::STATUS_FROZEN)
            ->update([
                'status' => DailyContract::STATUS_APPROVED,
                'cbl_approved_at' => now(),
            ]);
    }
}
