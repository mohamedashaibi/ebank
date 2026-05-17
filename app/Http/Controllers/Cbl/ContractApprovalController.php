<?php

namespace App\Http\Controllers\Cbl;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cbl\ApproveBatchContractsRequest;
use App\Http\Requests\Cbl\RejectContractRequest;
use App\Models\DailyContract;
use App\Services\Cbl\CblContractService;
use Illuminate\Http\RedirectResponse;

class ContractApprovalController extends Controller
{
    public function __construct(
        private CblContractService $cblContractService
    ) {}

    public function approve(DailyContract $contract): RedirectResponse
    {
        try {
            $this->cblContractService->approve($contract);
            return back()->with('success', __('تمت الموافقة على العقد.'));
        } catch (\DomainException $e) {
            return back()->withErrors(['contract' => $e->getMessage()]);
        }
    }

    public function reject(RejectContractRequest $request): RedirectResponse
    {
        try {
            $this->cblContractService->reject(
                $request->validated('contract_id'),
                $request->validated('reason')
            );
            return back()->with('success', __('تم رفض العقد.'));
        } catch (\DomainException $e) {
            return back()->withErrors(['contract' => $e->getMessage()]);
        }
    }

    public function approveBatch(ApproveBatchContractsRequest $request): RedirectResponse
    {
        $count = $this->cblContractService->approveBatch($request->validated('contract_ids'));
        return back()->with('success', __('تمت الموافقة على :count عقد.', ['count' => $count]));
    }
}
