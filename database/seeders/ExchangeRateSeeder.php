<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExchangeRate;
use App\Models\Company;
use Carbon\Carbon;

class ExchangeRateSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::first();
        $today = Carbon::today();

        ExchangeRate::insert([
            [
                'company_id' => $company->id,
                'currency_code' => 'USD',
                'rate' => 7400,
                'date' => $today,
            ],
            [
                'company_id' => $company->id,
                'currency_code' => 'BRL',
                'rate' => 1500,
                'date' => $today,
            ],
        ]);
    }
}
