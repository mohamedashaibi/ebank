<?php

namespace App\Http\Controllers\ExchangeCompany;

use App\Http\Controllers\Controller;
use App\Models\CitizenOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CitizenOrdersController extends Controller
{
    public function index(Request $request): Response
    {
        $company = $request->user()->exchangeCompany;
        if (! $company) {
            abort(403, __('شركة الصرافة غير مرتبطة بحسابك.'));
        }
        $statusFilter = $request->input('status', 'pending');
        $orders = CitizenOrder::where('exchange_company_id', $company->id)
            ->with('user:id,name,phone')
            ->when($statusFilter && $statusFilter !== 'all', fn ($q) => $q->where('status', $statusFilter))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();
        $counts = [
            'pending' => CitizenOrder::where('exchange_company_id', $company->id)->where('status', CitizenOrder::STATUS_PENDING)->count(),
            'completed' => CitizenOrder::where('exchange_company_id', $company->id)->where('status', CitizenOrder::STATUS_COMPLETED)->count(),
            'rejected' => CitizenOrder::where('exchange_company_id', $company->id)->where('status', CitizenOrder::STATUS_REJECTED)->count(),
        ];
        return Inertia::render('Exchange/Orders/Index', [
            'orders' => $orders,
            'counts' => $counts,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function complete(Request $request, CitizenOrder $order): RedirectResponse
    {
        if ($order->exchange_company_id !== $request->user()->exchangeCompany?->id) {
            abort(403);
        }
        if ($order->status !== CitizenOrder::STATUS_PENDING) {
            return back()->withErrors(['order' => __('الطلب غير قيد الانتظار.')]);
        }
        $order->update([
            'status' => CitizenOrder::STATUS_COMPLETED,
            'completed_at' => now(),
        ]);
        return back()->with('success', __('تم تنفيذ الطلب (تم تسليم العميل).'));
    }

    public function reject(Request $request, CitizenOrder $order): RedirectResponse
    {
        if ($order->exchange_company_id !== $request->user()->exchangeCompany?->id) {
            abort(403);
        }
        if ($order->status !== CitizenOrder::STATUS_PENDING) {
            return back()->withErrors(['order' => __('الطلب غير قيد الانتظار.')]);
        }
        $order->update(['status' => CitizenOrder::STATUS_REJECTED]);
        return back()->with('success', __('تم رفض الطلب.'));
    }
}
