<?php

namespace App\Http\Controllers\Citizen;

use App\Http\Controllers\Controller;
use App\Models\CitizenOrder;
use App\Models\DailyContract;
use App\Models\ExchangeCompany;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'exchange_company_id' => 'required|exists:exchange_companies,id',
            'amount_foreign' => 'required|numeric|min:0.01',
            'currency' => 'sometimes|string|in:USD,EUR',
            'service_type' => 'required|in:cash,fast_transfer,card_load',
            'national_id' => 'required|string|max:32',
            'phone' => 'required|string|max:24',
        ]);
        $company = ExchangeCompany::findOrFail($validated['exchange_company_id']);
        $currency = $validated['currency'] ?? BrowseController::DEFAULT_PURCHASE_CURRENCY;
        $today = now()->toDateString();
        $targetDate = DailyContract::where('exchange_company_id', $company->id)
            ->where('currency', $currency)
            ->whereIn('status', [DailyContract::STATUS_SUBMITTED, DailyContract::STATUS_FROZEN])
            ->whereDate('contract_date', '<=', $today)
            ->orderByDesc('contract_date')
            ->value('contract_date');
        $targetDateStr = $targetDate ? (\is_object($targetDate) ? $targetDate->format('Y-m-d') : (string) $targetDate) : null;
        if (! $targetDateStr) {
            return back()->withErrors(['exchange_company_id' => __('لا يوجد عقد متاح لشراء :currency من هذه الشركة.', ['currency' => $currency])]);
        }
        $contract = DailyContract::where('exchange_company_id', $company->id)
            ->whereDate('contract_date', $targetDateStr)
            ->where('currency', $currency)
            ->whereIn('status', [DailyContract::STATUS_SUBMITTED, DailyContract::STATUS_FROZEN])
            ->orderBy('exchange_rate')
            ->first();
        if (! $contract) {
            return back()->withErrors(['exchange_company_id' => __('لا يوجد عقد متاح لشراء :currency من هذه الشركة.', ['currency' => $currency])]);
        }
        $amountLyd = round($validated['amount_foreign'] * (float) $contract->exchange_rate, 2);
        CitizenOrder::create([
            'user_id' => $request->user()->id,
            'exchange_company_id' => $company->id,
            'daily_contract_id' => $contract->id,
            'currency' => $contract->currency,
            'amount_foreign' => $validated['amount_foreign'],
            'amount_lyd' => $amountLyd,
            'exchange_rate' => $contract->exchange_rate,
            'service_type' => $validated['service_type'],
            'national_id' => $validated['national_id'],
            'phone' => $validated['phone'],
            'status' => CitizenOrder::STATUS_PENDING,
        ]);
        return redirect()->route('citizen.dashboard')->with('success', __('تم تسجيل طلبك.'));
    }
}
