<?php

namespace App\Http\Controllers\Bank;

use App\Http\Controllers\Controller;
use App\Models\CblNotification;
use App\Models\DailyContract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FreezeContractsController extends Controller
{
    public function freeze(Request $request)
    {
        $bank = $request->user()->bank;
        if (! $bank) {
            abort(403, __('المصرف غير مرتبط بحسابك.'));
        }
        $validated = $request->validate([
            'contract_ids' => 'required|array',
            'contract_ids.*' => 'exists:daily_contracts,id',
        ]);
        $companyIds = $bank->exchangeCompanies()->pluck('id');
        $contracts = DailyContract::whereIn('id', $validated['contract_ids'])
            ->whereIn('exchange_company_id', $companyIds)
            ->where('status', DailyContract::STATUS_SUBMITTED)
            ->get();
        if ($contracts->isEmpty()) {
            return back()->withErrors(['contract_ids' => __('لا توجد عقود قابلة للحجز.')]);
        }
        try {
            DB::transaction(function () use ($contracts, $bank) {
                foreach ($contracts as $contract) {
                    $company = $contract->exchangeCompany;
                    $newReserved = (float) $company->reserved_lyd + (float) $contract->amount_lyd;
                    if ($newReserved > (float) $company->balance_lyd) {
                        throw new \DomainException(
                            __('رصيد شركة :name غير كافٍ للحجز.', ['name' => $company->name])
                        );
                    }
                    $contract->update([
                        'status' => DailyContract::STATUS_FROZEN,
                        'frozen_at' => now(),
                        'frozen_by_bank_id' => $bank->id,
                    ]);
                    $company->increment('reserved_lyd', $contract->amount_lyd);
                }
                CblNotification::create([
                    'bank_id' => $bank->id,
                    'type' => 'freeze_batch',
                    'payload' => ['contract_ids' => $contracts->pluck('id')->toArray()],
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);
            });
        } catch (\DomainException $e) {
            return back()->withErrors(['contract_ids' => $e->getMessage()]);
        } catch (\Throwable $e) {
            return back()->withErrors(['contract_ids' => __('حدث خطأ أثناء الحجز. يرجى المحاولة لاحقاً.')]);
        }
        return back()->with('success', __('تم حجز العقود وإشعار المركزي.'));
    }
}
