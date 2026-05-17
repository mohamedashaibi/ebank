<?php

namespace App\Http\Controllers\Citizen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $orders = $request->user()->citizenOrders()->with('exchangeCompany')->latest()->limit(10)->get();
        return Inertia::render('Citizen/Dashboard', ['orders' => $orders]);
    }
}
