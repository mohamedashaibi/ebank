<?php

use App\Http\Controllers\Api\ExchangeCompanyContractsApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware(['auth.exchange_api'])->group(function () {
    Route::get('contracts', [ExchangeCompanyContractsApiController::class, 'index']);
    Route::post('contracts', [ExchangeCompanyContractsApiController::class, 'store']);
    Route::get('contracts/{idOrUuid}', [ExchangeCompanyContractsApiController::class, 'show']);
});
