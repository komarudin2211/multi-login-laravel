<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Administrator',
            'password' => 'password',
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        User::updateOrCreate(['email' => 'user@example.com'], [
            'name' => 'User Biasa',
            'password' => 'password',
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        $catalog = [
            'Elektronik' => [['Laptop', 8500000], ['Smartphone', 4200000], ['Headphone', 750000]],
            'Fashion' => [['Kemeja', 185000], ['Sepatu', 420000], ['Jaket', 350000]],
            'Makanan' => [['Kopi Kemasan', 45000], ['Snack Box', 60000], ['Roti', 28000]],
            'Peralatan' => [['Obeng Set', 120000], ['Bor Listrik', 650000], ['Gergaji', 210000]],
        ];

        foreach ($catalog as $category => $products) {
            foreach ($products as [$name, $price]) {
                Product::firstOrCreate(['name' => $name], [
                    'category' => $category,
                    'price' => $price,
                ]);
            }
        }

        if (Sale::count() > 0) {
            return;
        }

        $year = (int) now()->format('Y');
        mt_srand(2026);

        foreach (range(1, 12) as $month) {
            foreach ($catalog as $category => $products) {
                foreach (range(1, mt_rand(3, 6)) as $i) {
                    [$product, $price] = $products[array_rand($products)];

                    Sale::create([
                        'category' => $category,
                        'product' => $product,
                        'quantity' => mt_rand(1, 10),
                        'price' => $price,
                        'sold_at' => Carbon::create($year, $month, mt_rand(1, 28)),
                    ]);
                }
            }
        }
    }
}
