<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;
use App\Models\Company;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::first();

        Branch::create([
            'company_id' => $company->id,
            'name' => 'Casa Central',
            'code' => '001',
            'address' => 'Sucursal Central',
            'active' => true,
        ]);
    }
}
