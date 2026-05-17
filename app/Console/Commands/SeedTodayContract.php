<?php

namespace App\Console\Commands;

use App\Models\DailyContract;
use App\Models\ExchangeCompany;
use Illuminate\Console\Command;

class SeedTodayContract extends Command
{
    protected $signature = 'fcms:seed-today-contract';

    protected $description = 'إنشاء عقد يومي تجريبي (USD) لليوم الحالي لشركة صرافة واحدة على الأقل حتى تظهر في صفحة شراء USD';

    public function handle(): int
    {
        $today = now()->toDateString();
        $companies = ExchangeCompany::where('is_active', true)->get();
        if ($companies->isEmpty()) {
            $this->warn('لا توجد شركات صرافة. شغّل: php artisan db:seed');

            return self::FAILURE;
        }
        $created = 0;
        foreach ($companies as $company) {
            if (DailyContract::where('exchange_company_id', $company->id)->where('contract_date', $today)->where('currency', 'USD')->exists()) {
                continue;
            }
            $rate = 5.25;
            $amountForeign = 50_000;
            DailyContract::create([
                'exchange_company_id' => $company->id,
                'contract_date' => $today,
                'currency' => 'USD',
                'amount_foreign' => $amountForeign,
                'exchange_rate' => $rate,
                'amount_lyd' => round($amountForeign * $rate, 2),
                'cash_price' => $rate,
                'bank_transfer_price' => 5.30,
                'status' => DailyContract::STATUS_SUBMITTED,
                'submitted_at' => now(),
            ]);
            $created++;
            $this->info("تم إنشاء عقد USD لليوم ({$today}) لشركة: {$company->name}");
        }
        if ($created === 0) {
            $this->info('جميع شركات الصرافة لديها بالفعل عقد USD لليوم.');
        }

        return self::SUCCESS;
    }
}
