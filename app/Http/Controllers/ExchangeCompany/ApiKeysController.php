<?php

namespace App\Http\Controllers\ExchangeCompany;

use App\Http\Controllers\Controller;
use App\Models\ExchangeCompanyApiKey;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ApiKeysController extends Controller
{
    public function index(Request $request): Response
    {
        $company = $request->user()->exchangeCompany;
        if (! $company) {
            abort(403, __('شركة الصرافة غير مرتبطة بحسابك.'));
        }
        $keys = ExchangeCompanyApiKey::where('exchange_company_id', $company->id)
            ->get()
            ->map(fn ($k) => [
                'id' => $k->id,
                'name' => $k->name,
                'key_preview' => substr($k->key, 0, 12).'...',
                'last_used_at' => $k->last_used_at?->toIso8601String(),
            ]);
        return Inertia::render('Exchange/ApiKeys/Index', ['apiKeys' => $keys]);
    }

    public function store(Request $request)
    {
        $company = $request->user()->exchangeCompany;
        if (! $company) {
            abort(403, __('شركة الصرافة غير مرتبطة بحسابك.'));
        }
        $request->validate(['name' => 'nullable|string|max:64']);
        $key = ExchangeCompanyApiKey::create([
            'exchange_company_id' => $company->id,
            'name' => $request->input('name', 'API Key'),
            'key' => ExchangeCompanyApiKey::generateKey(),
        ]);
        return back()->with([
            'success' => __('تم إنشاء المفتاح. احفظه الآن فهو لن يظهر مرة أخرى.'),
            'new_key_value' => $key->key,
        ]);
    }

    public function destroy(Request $request, ExchangeCompanyApiKey $apiKey)
    {
        if ($apiKey->exchange_company_id !== $request->user()->exchangeCompany?->id) {
            abort(403);
        }
        $apiKey->delete();
        return back()->with('success', __('تم حذف المفتاح.'));
    }
}
