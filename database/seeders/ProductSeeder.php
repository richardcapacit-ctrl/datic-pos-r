<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Company;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::first();
        $category = Category::first();

        Product::insert([
            [
                'company_id' => $company->id,
                'category_id' => $category->id,
                'name' => 'Producto Demo',
                'sku' => 'PROD-001',
                'price_pyg' => 10000,
                'stock' => 100,
                'active' => true,
            ],
            [
                'company_id' => $company->id,
                'category_id' => $category->id,
                'name' => 'Producto Demo 2',
                'sku' => 'PROD-002',
                'price_pyg' => 15000,
                'stock' => 50,
                'active' => true,
            ],
        ]);
    }
}
