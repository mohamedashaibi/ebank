<?php

namespace App\Http\Controllers\Cbl;

use App\Http\Controllers\Controller;
use App\Http\Transformers\ContractTransformer;
use App\Models\DailyContract;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(
        private ContractTransformer $transformer
    ) {}

    public function index(Request $request): Response
    {
        $frozen = DailyContract::where('status', DailyContract::STATUS_FROZEN)
            ->with(['exchangeCompany', 'frozenByBank'])
            ->orderBy('contract_date')
            ->get();
        $approved = DailyContract::where('status', DailyContract::STATUS_APPROVED)
            ->with('exchangeCompany')
            ->latest('cbl_approved_at')
            ->limit(20)
            ->get();
        return Inertia::render('Cbl/Dashboard', [
            'frozenContracts' => $this->transformer->transformCollection($frozen),
            'approvedContracts' => $this->transformer->transformCollection($approved),
        ]);
    }
}
