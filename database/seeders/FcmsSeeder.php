<?php

namespace Database\Seeders;

use App\Models\Bank;
use App\Models\DailyContract;
use App\Models\ExchangeCompany;
use App\Models\ExchangeRate;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FcmsSeeder extends Seeder
{
    public function run(): void
    {
        $bank = Bank::create([
            'name' => 'مصرف تجاري نموذجي',
            'code' => 'BANK01',
            'cbl_key' => 'cbl_bank_01',
            'is_active' => true,
        ]);

        $company = ExchangeCompany::create([
            'bank_id' => $bank->id,
            'name' => 'شركة الرصافة للصرافة',
            'cbl_key' => 'cbl_rusafa_01',
            'iban' => 'LY0000000000000001',
            'balance_lyd' => 1000000,
            'reserved_lyd' => 0,
            'is_active' => true,
        ]);

        ExchangeRate::create([
            'currency' => 'USD',
            'rate' => 5.25,
            'effective_date' => now()->toDateString(),
            'source' => 'cbl',
        ]);

        $today = now()->toDateString();
        $rate = 5.25;
        $amountForeign = 50_000;
        if (! DailyContract::where('exchange_company_id', $company->id)->where('contract_date', $today)->where('currency', 'USD')->exists()) {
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
        }

        User::create([
            'name' => 'مدير المركزي',
            'email' => 'cbl@fcms.local',
            'password' => Hash::make('password'),
            'role' => User::ROLE_CBL_ADMIN,
        ]);

        User::create([
            'name' => 'مدير المصرف',
            'email' => 'bank@fcms.local',
            'password' => Hash::make('password'),
            'role' => User::ROLE_BANK,
            'bank_id' => $bank->id,
        ]);

        User::create([
            'name' => 'مدير شركة الصرافة',
            'email' => 'rusafa@fcms.local', // exchange@fcms.local
            'password' => Hash::make('password'),
            'role' => User::ROLE_EXCHANGE_COMPANY,
            'exchange_company_id' => $company->id,
        ]);

        User::create([
            'name' => 'مواطن',
            'email' => 'citizen@fcms.local',
            'password' => Hash::make('password'),
            'role' => User::ROLE_CITIZEN,
            'national_id' => '123456789012',
            'phone' => '+218912345678',
        ]);
    }
}
