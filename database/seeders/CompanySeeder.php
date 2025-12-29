<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        Company::create([
            'name' => 'Empresa Demo',
            'business_name' => 'Empresa Demo S.A.',
            'ruc' => '80000000-1',
            'email' => 'demo@empresa.com',
            'phone' => '0981000000',
            'fe_enabled' => false,
            'base_currency' => 'PYG',
        ]);
    }
}

