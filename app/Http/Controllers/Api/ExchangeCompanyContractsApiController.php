<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DailyContract;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ExchangeCompanyContractsApiController extends Controller
{
    /**
     * Create a new contract (النافذة الزمنية 1).
     * On success, contract state is "pending" and system verifies/reserves LYD at the bank.
     */
    public function store(Request $request): JsonResponse
    {
        $company = $request->attributes->get('exchange_company');
        $validated = Validator::make($request->all(), [
            'cash_price' => 'required|numeric|min:0.000001',
            'bank_transfer_price' => 'required|numeric|min:0.000001',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'sometimes|string|size:3',
            'contract_date' => 'sometimes|date',
        ])->validate();

        $currency = $validated['currency'] ?? 'USD';
        $contractDate = isset($validated['contract_date'])
            ? $validated['contract_date']
            : now()->toDateString();
        $amountForeign = (float) $validated['amount'];
        $cashPrice = (float) $validated['cash_price'];
        $bankTransferPrice = (float) $validated['bank_transfer_price'];

        $amountLyd = round($amountForeign * $cashPrice, 2);

        $existingLyd = DailyContract::where('exchange_company_id', $company->id)
            ->where('contract_date', $contractDate)
            ->whereIn('status', [DailyContract::STATUS_DRAFT, DailyContract::STATUS_SUBMITTED, DailyContract::STATUS_FROZEN])
            ->sum('amount_lyd');
        $totalAfter = $existingLyd + $amountLyd;
        if ($totalAfter > $company->balance_lyd) {
            return response()->json([
                'message' => 'Insufficient balance. Total contracts LYD would exceed company balance.',
                'balance_lyd' => (float) $company->balance_lyd,
                'reserved_lyd' => (float) $company->reserved_lyd,
                'would_require_lyd' => $amountLyd,
            ], 422);
        }

        $contract = DailyContract::create([
            'exchange_company_id' => $company->id,
            'contract_date' => $contractDate,
            'currency' => $currency,
            'amount_foreign' => $amountForeign,
            'exchange_rate' => $cashPrice,
            'amount_lyd' => $amountLyd,
            'cash_price' => $cashPrice,
            'bank_transfer_price' => $bankTransferPrice,
            'status' => DailyContract::STATUS_SUBMITTED,
            'submitted_at' => now(),
        ]);

        return response()->json([
            'message' => 'Contract created. State is pending until bank approval.',
            'data' => $this->contractResource($contract),
        ], 201);
    }

    /**
     * List contracts with filters and pagination (filter[state], filter[date], page).
     */
    public function index(Request $request): JsonResponse
    {
        $company = $request->attributes->get('exchange_company');
        $stateFilter = $request->input('filter.state') ?? $request->input('filter[state]');
        $dateFilter = $request->input('filter.date') ?? $request->input('filter[date]');
        $perPage = min((int) ($request->input('per_page') ?? 15), 100);

        $query = DailyContract::where('exchange_company_id', $company->id)
            ->orderByDesc('contract_date')
            ->orderByDesc('created_at');

        if ($stateFilter !== null && $stateFilter !== '') {
            $internalStatus = $this->apiStateToStatus($stateFilter);
            if ($internalStatus !== null) {
                $query->where('status', $internalStatus);
            }
        }
        if ($dateFilter) {
            $query->where('contract_date', $dateFilter);
        }

        $paginator = $query->paginate($perPage)->withQueryString();

        return response()->json([
            'data' => $paginator->getCollection()->map(fn ($c) => $this->contractResource($c)),
            'links' => [
                'first' => $paginator->url(1),
                'last' => $paginator->url($paginator->lastPage()),
                'prev' => $paginator->previousPageUrl(),
                'next' => $paginator->nextPageUrl(),
            ],
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'from' => $paginator->firstItem(),
                'last_page' => $paginator->lastPage(),
                'path' => $paginator->path(),
                'per_page' => $paginator->perPage(),
                'to' => $paginator->lastItem(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    /**
     * Get a single contract by id or uuid.
     */
    public function show(Request $request, string $idOrUuid): JsonResponse
    {
        $company = $request->attributes->get('exchange_company');
        $contract = DailyContract::where('exchange_company_id', $company->id)
            ->where(function ($q) use ($idOrUuid) {
                $q->where('id', $idOrUuid)->orWhere('uuid', $idOrUuid);
            })
            ->firstOrFail();

        return response()->json(['data' => $this->contractResource($contract)]);
    }

    private function contractResource(DailyContract $contract): array
    {
        return [
            'uuid' => $contract->uuid,
            'id' => $contract->id,
            'state' => $contract->stateForApi(),
            'contract_date' => $contract->contract_date->format('Y-m-d'),
            'currency' => $contract->currency,
            'amount' => (float) $contract->amount_foreign,
            'amount_lyd' => (float) $contract->amount_lyd,
            'cash_price' => (float) ($contract->cash_price ?? $contract->exchange_rate),
            'bank_transfer_price' => (float) ($contract->bank_transfer_price ?? $contract->exchange_rate),
            'submitted_at' => $contract->submitted_at?->toIso8601String(),
            'frozen_at' => $contract->frozen_at?->toIso8601String(),
            'cbl_approved_at' => $contract->cbl_approved_at?->toIso8601String(),
            'cbl_rejected_at' => $contract->cbl_rejected_at?->toIso8601String(),
            'rejection_reason' => $contract->rejection_reason,
            'created_at' => $contract->created_at->toIso8601String(),
            'updated_at' => $contract->updated_at->toIso8601String(),
        ];
    }

    private function apiStateToStatus(?string $state): ?string
    {
        return match (strtolower((string) $state)) {
            'pending' => DailyContract::STATUS_SUBMITTED,
            'draft' => DailyContract::STATUS_DRAFT,
            'frozen' => DailyContract::STATUS_FROZEN,
            'approved' => DailyContract::STATUS_APPROVED,
            'rejected' => DailyContract::STATUS_REJECTED,
            default => null,
        };
    }
}
