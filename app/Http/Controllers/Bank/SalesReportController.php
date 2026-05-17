<?php

namespace App\Http\Controllers\Bank;

use App\Http\Controllers\Controller;
use App\Models\CitizenOrder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SalesReportController extends Controller
{
    public function index(Request $request): Response
    {
        $bank = $request->user()->bank;
        if (! $bank) {
            abort(403, __('المصرف غير مرتبط بحسابك.'));
        }
        $today = $request->input('date', now()->toDateString());
        $companies = $bank->exchangeCompanies()->get()->keyBy('id');
        $companyIds = $companies->pluck('id');
        $report = CitizenOrder::query()
            ->whereIn('exchange_company_id', $companyIds)
            ->where('status', CitizenOrder::STATUS_COMPLETED)
            ->whereDate('completed_at', $today)
            ->selectRaw('exchange_company_id, COALESCE(SUM(amount_foreign), 0) as amount_foreign, COALESCE(SUM(amount_lyd), 0) as amount_lyd, COUNT(*) as orders_count')
            ->groupBy('exchange_company_id')
            ->get()
            ->map(fn ($row) => [
                'exchange_company_id' => $row->exchange_company_id,
                'exchange_company_name' => $companies->get($row->exchange_company_id)?->name ?? '—',
                'amount_foreign' => (float) $row->amount_foreign,
                'amount_lyd' => (float) $row->amount_lyd,
                'orders_count' => (int) $row->orders_count,
            ]);
        $totals = [
            'amount_foreign' => $report->sum('amount_foreign'),
            'amount_lyd' => $report->sum('amount_lyd'),
            'orders_count' => $report->sum('orders_count'),
        ];
        return Inertia::render('Bank/SalesReport', [
            'bank' => $bank->only(['id', 'name', 'code']),
            'reportDate' => $today,
            'report' => $report->values()->all(),
            'totals' => $totals,
        ]);
    }
}
