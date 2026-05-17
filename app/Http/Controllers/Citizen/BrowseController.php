<?php

namespace App\Http\Controllers\Citizen;

use App\Models\DailyContract;
use App\Models\ExchangeCompany;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BrowseController extends Controller
{
    /** Default currency citizens buy from exchange companies (USD). */
    public const DEFAULT_PURCHASE_CURRENCY = 'USD';

    public function index(Request $request): Response
    {
        $currency = $request->input('currency', self::DEFAULT_PURCHASE_CURRENCY);
        $today = now()->toDateString();

        $targetDate = DailyContract::query()
            ->where('currency', $currency)
            ->whereIn('status', [DailyContract::STATUS_SUBMITTED, DailyContract::STATUS_FROZEN])
            ->whereDate('contract_date', '<=', $today)
            ->orderByDesc('contract_date')
            ->value('contract_date');
        $targetDateStr = $targetDate ? (\is_object($targetDate) ? $targetDate->format('Y-m-d') : (string) $targetDate) : $today;

        $query = ExchangeCompany::where('is_active', true)
            ->whereHas('dailyContracts', function ($q) use ($targetDateStr, $currency) {
                $q->whereDate('contract_date', $targetDateStr)
                    ->where('currency', $currency)
                    ->whereIn('status', [DailyContract::STATUS_SUBMITTED, DailyContract::STATUS_FROZEN]);
            })
            ->with(['dailyContracts' => function ($q) use ($targetDateStr, $currency) {
                $q->whereDate('contract_date', $targetDateStr)
                    ->where('currency', $currency)
                    ->whereIn('status', [DailyContract::STATUS_SUBMITTED, DailyContract::STATUS_FROZEN]);
            }]);
        $companies = $query->get()->map(function ($c) use ($currency) {
            $contracts = $c->dailyContracts;
            $bestRate = $contracts->min('exchange_rate');
            $contract = $contracts->firstWhere('exchange_rate', $bestRate);
            return [
                'id' => $c->id,
                'name' => $c->name,
                'exchange_rate' => (float) $bestRate,
                'currency' => $contract?->currency ?? $currency,
            ];
        })->sortBy('exchange_rate')->values();

        return Inertia::render('Citizen/Browse', [
            'companies' => $companies,
            'currency' => $currency,
            'contractDate' => $targetDateStr,
            'serviceTypes' => [
                ['value' => 'cash', 'label' => __('نقداً')],
                ['value' => 'fast_transfer', 'label' => __('حوالات سريعة')],
                ['value' => 'card_load', 'label' => __('شحن بطاقات')],
            ],
        ]);
    }
}
