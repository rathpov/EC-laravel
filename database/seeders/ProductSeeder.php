<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Floral Maxi Dress',
            'price' => 39.99,
            'old_price' => 49.99,
            'discount_tag' => '-20%',
            'image' => 'https://via.placeholder.com/300',
            'category' => 'Women',
            'rating' => 4.8,
            'reviews_count' => 124,
        ]);

        Product::create([
            'name' => 'Basic White Top',
            'price' => 22.99,
            'old_price' => null,
            'discount_tag' => null,
            'image' => 'https://via.placeholder.com/300',
            'category' => 'Women',
            'rating' => 4.7,
            'reviews_count' => 96,
        ]);

        Product::create([
            'name' => 'Tailored Blazer',
            'price' => 79.99,
            'old_price' => null,
            'discount_tag' => null,
            'image' => 'https://via.placeholder.com/300',
            'category' => 'Women',
            'rating' => 4.9,
            'reviews_count' => 76,
        ]);

        Product::create([
            'name' => 'Wide Leg Pants',
            'price' => 44.99,
            'old_price' => null,
            'discount_tag' => null,
            'image' => 'https://via.placeholder.com/300',
            'category' => 'Women',
            'rating' => 4.6,
            'reviews_count' => 62,
        ]);
    }
}