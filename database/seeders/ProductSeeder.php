<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['Bantet', 'Makaroni Bantet', 'Original (Gurih)'],
            ['Bantet', 'Makaroni Bantet', 'Pedas'],
            ['Bantet', 'Makaroni Bantet', 'Extra Pedas'],

            ['Cikruh', 'Makaroni Cikruh', 'Asin Gurih'],
            ['Cikruh', 'Makaroni Cikruh', 'Pedas'],
            ['Cikruh', 'Makaroni Cikruh', 'Extra Pedas'],

            ['Spiral', 'Makaroni Spiral', 'Asin Gurih'],
            ['Spiral', 'Makaroni Spiral', 'Pedas'],
            ['Spiral', 'Makaroni Spiral', 'Extra Pedas'],
            ['Spiral', 'Makaroni Spiral', 'Jagung Bakar'],
            ['Spiral', 'Makaroni Spiral', 'BBQ'],
            ['Spiral', 'Makaroni Spiral', 'Rumput Laut'],
        ];

        foreach ($products as $product) {
            $extraPrice = $product[2] === 'Extra Pedas' ? 2000 : 0;

            Product::updateOrCreate(
                [
                    'category' => $product[0],
                    'variant' => $product[2],
                ],
                [
                    'name' => $product[1],
                    'price' => 15000 + $extraPrice,
                    'stock' => 0,
                    'sold' => 0,
                ]
            );
        }
    }
}