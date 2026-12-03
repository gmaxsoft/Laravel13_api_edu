<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::query()->insert([
            [
                'name' => 'Telefon',
                'description' => 'Smartfon demo',
                'price' => 1999.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Etui',
                'description' => 'Ochronne etui',
                'price' => 49.90,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ładowarka',
                'description' => 'USB-C 65W',
                'price' => 129.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
