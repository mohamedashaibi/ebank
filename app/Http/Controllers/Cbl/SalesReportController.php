<?php

namespace App\Http\Controllers\Cbl;

use App\Http\Controllers\Controller;
use App\Models\CitizenOrder;
use App\Models\ExchangeCompany;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SalesReportController extends Controller
{
    public function index(Request $request): Response
    {
        $date = $request->input('date', now()->toDateString());
        $rows = CitizenOrder::query()
            ->where('status', CitizenOrder::STATUS_COMPLETED)
            ->whereDate('completed_at', $date)
            ->selectRaw('exchange_company_id, COALESCE(SUM(amount_foreign), 0) as amount_foreign, COALESCE(SUM(amount_lyd), 0) as amount_lyd, COUNT(*) as orders_count')
            ->groupBy('exchange_company_id')
            ->get();
        $companyIds = $rows->pluck('exchange_company_id')->unique()->filter();
        $companies = ExchangeCompany::with('bank:id,name,code')
            ->whereIn('id', $companyIds)
            ->get()
            ->keyBy('id');
        $report = $rows->map(fn ($row) => [
            'exchange_company_id' => $row->exchange_company_id,
            'exchange_company_name' => $companies->get($row->exchange_company_id)?->name ?? '—',
            'bank_name' => $companies->get($row->exchange_company_id)?->bank?->name ?? '—',
            'amount_foreign' => (float) $row->amount_foreign,
            'amount_lyd' => (float) $row->amount_lyd,
            'orders_count' => (int) $row->orders_count,
        ])->values()->all();
        $totals = [
            'amount_foreign' => collect($report)->sum('amount_foreign'),
            'amount_lyd' => collect($report)->sum('amount_lyd'),
            'orders_count' => collect($report)->sum('orders_count'),
        ];
        return Inertia::render('Cbl/SalesReport', [
            'reportDate' => $date,
            'report' => $report,
            'totals' => $totals,
        ]);
    }
}
