<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Bank\DashboardController as BankDashboard;
use App\Http\Controllers\Bank\FreezeContractsController;
use App\Http\Controllers\Bank\SalesReportController;
use App\Http\Controllers\Cbl\ContractApprovalController;
use App\Http\Controllers\Cbl\DashboardController as CblDashboard;
use App\Http\Controllers\Cbl\ExchangeRatesController;
use App\Http\Controllers\Cbl\SalesReportController as CblSalesReport;
use App\Http\Controllers\Citizen\BrowseController;
use App\Http\Controllers\Citizen\DashboardController as CitizenDashboard;
use App\Http\Controllers\Citizen\OrderController;
use App\Http\Controllers\ExchangeCompany\ApiKeysController;
use App\Http\Controllers\ExchangeCompany\CitizenOrdersController;
use App\Http\Controllers\ExchangeCompany\DashboardController as ExchangeDashboard;
use App\Http\Controllers\ExchangeCompany\DailyContractsController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
});

Route::post('logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();
        return match ($user->role) {
            'cbl_admin' => redirect()->route('cbl.dashboard'),
            'bank' => redirect()->route('bank.dashboard'),
            'exchange_company' => redirect()->route('exchange.dashboard'),
            default => redirect()->route('citizen.dashboard'),
        };
    })->name('dashboard');

    Route::prefix('cbl')->name('cbl.')->middleware('role:cbl_admin')->group(function () {
        Route::get('dashboard', [CblDashboard::class, 'index'])->name('dashboard');
        Route::get('sales-report', [CblSalesReport::class, 'index'])->name('sales-report');
        Route::post('contracts/{contract}/approve', [ContractApprovalController::class, 'approve'])->name('contracts.approve');
        Route::post('contracts/reject', [ContractApprovalController::class, 'reject'])->name('contracts.reject');
        Route::post('contracts/approve-batch', [ContractApprovalController::class, 'approveBatch'])->name('contracts.approve-batch');
        Route::get('rates', [ExchangeRatesController::class, 'index'])->name('rates.index');
        Route::post('rates', [ExchangeRatesController::class, 'store'])->name('rates.store');
    });

    Route::prefix('bank')->name('bank.')->middleware('role:bank')->group(function () {
        Route::get('dashboard', [BankDashboard::class, 'index'])->name('dashboard');
        Route::get('sales-report', [SalesReportController::class, 'index'])->name('sales-report');
        Route::post('freeze', [FreezeContractsController::class, 'freeze'])->name('freeze');
    });

    Route::prefix('exchange')->name('exchange.')->middleware('role:exchange_company')->group(function () {
        Route::get('dashboard', [ExchangeDashboard::class, 'index'])->name('dashboard');
        Route::get('contracts', [DailyContractsController::class, 'index'])->name('contracts.index');
        Route::get('contracts/create', [DailyContractsController::class, 'create'])->name('contracts.create');
        Route::post('contracts', [DailyContractsController::class, 'store'])->name('contracts.store');
        Route::post('contracts/{contract}/submit', [DailyContractsController::class, 'submit'])->name('contracts.submit');
        Route::get('orders', [CitizenOrdersController::class, 'index'])->name('orders.index');
        Route::post('orders/{order}/complete', [CitizenOrdersController::class, 'complete'])->name('orders.complete');
        Route::post('orders/{order}/reject', [CitizenOrdersController::class, 'reject'])->name('orders.reject');
        Route::get('api-keys', [ApiKeysController::class, 'index'])->name('api-keys.index');
        Route::post('api-keys', [ApiKeysController::class, 'store'])->name('api-keys.store');
        Route::delete('api-keys/{apiKey}', [ApiKeysController::class, 'destroy'])->name('api-keys.destroy');
    });

    Route::prefix('citizen')->name('citizen.')->middleware('role:citizen')->group(function () {
        Route::get('dashboard', [CitizenDashboard::class, 'index'])->name('dashboard');
        Route::get('browse', [BrowseController::class, 'index'])->name('browse');
        Route::post('orders', [OrderController::class, 'store'])->name('orders.store');
    });
});
