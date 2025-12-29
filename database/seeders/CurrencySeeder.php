<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Currency;

class CurrencySeeder extends Seeder
{
    public function run(): void
    {
        Currency::insert([
            [
                'code' => 'PYG',
                'name' => 'Guaraní',
                'symbol' => '₲',
                'is_base' => true,
            ],
            [
                'code' => 'USD',
                'name' => 'Dólar',
                'symbol' => '$',
                'is_base' => false,
            ],
            [
                'code' => 'BRL',
                'name' => 'Real',
                'symbol' => 'R$',
                'is_base' => false,
            ],
        ]);
    }
}
