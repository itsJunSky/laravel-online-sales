<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ShippingService;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $elektronik = Category::firstOrCreate(
            ['slug' => Str::slug('Elektronik')],
            ['name' => 'Elektronik']
        );

        $aksesoris = Category::firstOrCreate(
            ['slug' => Str::slug('Aksesoris')],
            ['name' => 'Aksesoris']
        );

        Category::firstOrCreate(
            ['slug' => Str::slug('Peralatan Rumah')],
            ['name' => 'Peralatan Rumah']
        );

        $services = [
            ['courier' => 'JNE', 'service' => 'REG', 'eta' => '2-4 hari', 'cost' => 18000],
            ['courier' => 'J&T', 'service' => 'EZ', 'eta' => '2-4 hari', 'cost' => 17000],
            ['courier' => 'SiCepat', 'service' => 'REG', 'eta' => '2-3 hari', 'cost' => 16000],
        ];

        foreach ($services as $service) {
            ShippingService::firstOrCreate(
                ['courier' => $service['courier'], 'service' => $service['service']],
                $service + ['is_active' => true]
            );
        }

        User::firstOrCreate(
            ['email' => 'guest@gmail.com'],
            [
                'name' => 'Guest Customer',
                'password' => '12345678',
                'role' => 'customer',
            ]
        );

        $products = [
            [
                'category_id' => $elektronik->id,
                'sku' => 'SKU-001',
                'name' => 'Keyboard Mechanical',
                'slug' => 'keyboard-mechanical',
                'description' => 'Keyboard mechanical untuk kebutuhan kerja dan gaming.',
                'price' => 350000,
                'stock' => 15,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => $aksesoris->id,
                'sku' => 'SKU-002',
                'name' => 'Mouse Wireless',
                'slug' => 'mouse-wireless',
                'description' => 'Mouse wireless ergonomis siap pakai.',
                'price' => 150000,
                'stock' => 20,
                'image' => null,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['sku' => $product['sku']],
                $product
            );
        }
    }
}