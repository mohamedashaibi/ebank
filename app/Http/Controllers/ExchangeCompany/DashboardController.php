<?php

namespace App\Http\Controllers\ExchangeCompany;

use App\Http\Controllers\Controller;
use App\Models\CitizenOrder;
use App\Models\DailyContract;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $company = $request->user()->exchangeCompany;
        if (! $company) {
            return Inertia::render('Error', ['message' => 'Exchange company not linked.']);
        }
        $today = now()->toDateString();
        $contractsToday = DailyContract::where('exchange_company_id', $company->id)
            ->where('contract_date', $today)
            ->orderByDesc('created_at')
            ->get();
        $totalLydToday = $contractsToday->sum('amount_lyd');
        $pendingOrdersCount = CitizenOrder::where('exchange_company_id', $company->id)
            ->where('status', CitizenOrder::STATUS_PENDING)
            ->count();
        $salesTodayRow = CitizenOrder::where('exchange_company_id', $company->id)
            ->where('status', CitizenOrder::STATUS_COMPLETED)
            ->whereDate('completed_at', $today)
            ->selectRaw('COALESCE(SUM(amount_foreign), 0) as amount_foreign, COALESCE(SUM(amount_lyd), 0) as amount_lyd, COUNT(*) as orders_count')
            ->first();
        $salesToday = [
            'amount_foreign' => (float) ($salesTodayRow?->amount_foreign ?? 0),
            'amount_lyd' => (float) ($salesTodayRow?->amount_lyd ?? 0),
            'orders_count' => (int) ($salesTodayRow?->orders_count ?? 0),
        ];
        return Inertia::render('Exchange/Dashboard', [
            'company' => $company->only(['id', 'name', 'balance_lyd', 'reserved_lyd', 'iban']),
            'contractsToday' => $contractsToday,
            'totalLydToday' => $totalLydToday,
            'availableBalanceLyd' => $company->availableBalanceLyd(),
            'pendingOrdersCount' => $pendingOrdersCount,
            'salesToday' => $salesToday,
        ]);
    }
}
