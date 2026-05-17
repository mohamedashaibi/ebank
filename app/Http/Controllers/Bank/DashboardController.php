<?php

namespace App\Http\Controllers\Bank;

use App\Http\Controllers\Controller;
use App\Models\DailyContract;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $bank = $request->user()->bank;
        if (! $bank) {
            return Inertia::render('Error', ['message' => 'Bank not linked.']);
        }
        $companyIds = $bank->exchangeCompanies()->pluck('id');
        $submitted = DailyContract::whereIn('exchange_company_id', $companyIds)
            ->where('status', DailyContract::STATUS_SUBMITTED)
            ->with('exchangeCompany')
            ->orderBy('contract_date')
            ->get();
        $frozen = DailyContract::whereIn('exchange_company_id', $companyIds)
            ->where('status', DailyContract::STATUS_FROZEN)
            ->with('exchangeCompany')
            ->orderBy('contract_date')
            ->get();
        return Inertia::render('Bank/Dashboard', [
            'bank' => $bank->only(['id', 'name', 'code']),
            'submittedContracts' => $submitted,
            'frozenContracts' => $frozen,
        ]);
    }
}
