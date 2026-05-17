<?php

namespace App\Http\Controllers\Cbl;

use App\Http\Controllers\Controller;
use App\Models\ExchangeRate;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ExchangeRatesController extends Controller
{
    public function index(): Response
    {
        $rates = ExchangeRate::orderByDesc('effective_date')->orderBy('currency')->paginate(20);
        return Inertia::render('Cbl/ExchangeRates/Index', ['rates' => $rates]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'currency' => 'required|string|size:3',
            'rate' => 'required|numeric|min:0.01',
            'effective_date' => 'required|date',
        ]);
        $validated['source'] = 'cbl';
        ExchangeRate::updateOrCreate(
            [
                'currency' => $validated['currency'],
                'effective_date' => $validated['effective_date'],
            ],
            $validated
        );
        return back()->with('success', __('تم حفظ سعر الصرف.'));
    }
}
