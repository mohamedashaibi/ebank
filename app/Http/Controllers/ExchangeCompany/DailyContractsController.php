<?php

namespace App\Http\Controllers\ExchangeCompany;

use App\Http\Controllers\Controller;
use App\Models\DailyContract;
use App\Models\ExchangeRate;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DailyContractsController extends Controller
{
    public function index(Request $request): Response
    {
        $company = $request->user()->exchangeCompany;
        if (! $company) {
            abort(403, __('شركة الصرافة غير مرتبطة بحسابك.'));
        }
        $contracts = DailyContract::where('exchange_company_id', $company->id)
            ->orderByDesc('contract_date')
            ->orderByDesc('created_at')
            ->paginate(15);
        return Inertia::render('Exchange/Contracts/Index', ['contracts' => $contracts]);
    }

    public function create(Request $request): Response
    {
        $company = $request->user()->exchangeCompany;
        if (! $company) {
            abort(403, __('شركة الصرافة غير مرتبطة بحسابك.'));
        }
        $todayRate = ExchangeRate::where('currency', 'USD')
            ->where('effective_date', '<=', now()->toDateString())
            ->orderByDesc('effective_date')
            ->first();
        return Inertia::render('Exchange/Contracts/Create', [
            'company' => $company->only(['id', 'balance_lyd', 'reserved_lyd']),
            'defaultRate' => $todayRate?->rate ?? 0,
            'availableLyd' => $company->availableBalanceLyd(),
        ]);
    }

    public function store(Request $request)
    {
        $company = $request->user()->exchangeCompany;
        if (! $company) {
            abort(403, __('شركة الصرافة غير مرتبطة بحسابك.'));
        }
        $validated = $request->validate([
            'contract_date' => 'required|date',
            'currency' => 'required|string|size:3',
            'amount_foreign' => 'required|numeric|min:0.01',
            'exchange_rate' => 'required|numeric|min:0.01',
        ]);
        $amountLyd = round($validated['amount_foreign'] * $validated['exchange_rate'], 2);
        $validated['amount_lyd'] = $amountLyd;
        $validated['exchange_company_id'] = $company->id;

        $existingLyd = DailyContract::where('exchange_company_id', $company->id)
            ->where('contract_date', $validated['contract_date'])
            ->whereIn('status', ['draft', 'submitted', 'frozen'])
            ->sum('amount_lyd');
        $totalAfter = $existingLyd + $amountLyd;
        if ($totalAfter > (float) $company->balance_lyd) {
            return back()->withErrors([
                'amount_foreign' => __('مجموع العقود بالدينار يتجاوز الرصيد المتاح. الرصيد: :balance، المحجوز بعد هذا العقد: :after', [
                    'balance' => number_format((float) $company->balance_lyd, 2),
                    'after' => number_format($totalAfter, 2),
                ]),
            ]);
        }

        DailyContract::create(array_merge($validated, ['status' => DailyContract::STATUS_DRAFT]));
        return redirect()->route('exchange.contracts.index')->with('success', __('تم إنشاء العقد.'));
    }

    public function submit(Request $request, DailyContract $contract)
    {
        if ($contract->exchange_company_id !== $request->user()->exchangeCompany?->id) {
            abort(403);
        }
        if ($contract->status !== DailyContract::STATUS_DRAFT) {
            return back()->withErrors(['contract' => __('العقد غير قابل للتقديم.')]);
        }
        $contract->update([
            'status' => DailyContract::STATUS_SUBMITTED,
            'submitted_at' => now(),
        ]);
        return back()->with('success', __('تم تقديم العقد للمصرف.'));
    }
}
