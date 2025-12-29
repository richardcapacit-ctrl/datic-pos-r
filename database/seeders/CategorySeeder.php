<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Company;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::first();

        Category::insert([
            [
                'company_id' => $company->id,
                'name' => 'General',
                'active' => true,
            ],
            [
                'company_id' => $company->id,
                'name' => 'Bebidas',
                'active' => true,
            ],
        ]);
    }
}
