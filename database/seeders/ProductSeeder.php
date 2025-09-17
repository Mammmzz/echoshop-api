<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Reusable Water Bottle',
                'description' => 'Eco-friendly stainless steel water bottle. BPA-free and dishwasher safe. Perfect for daily hydration while reducing plastic waste.',
                'price' => 25.99,
                'stock' => 50,
            ],
            [
                'name' => 'Bamboo Toothbrush Set',
                'description' => 'Set of 4 biodegradable bamboo toothbrushes with soft bristles. Natural and sustainable alternative to plastic toothbrushes.',
                'price' => 12.99,
                'stock' => 100,
            ],
            [
                'name' => 'Organic Cotton Tote Bag',
                'description' => 'Durable and stylish organic cotton shopping bag. Machine washable and perfect for grocery shopping or daily use.',
                'price' => 8.99,
                'stock' => 75,
            ],
            [
                'name' => 'Solar Power Bank',
                'description' => '10,000mAh solar power bank with dual USB ports. Weather-resistant and perfect for outdoor adventures.',
                'price' => 39.99,
                'stock' => 30,
            ],
            [
                'name' => 'Beeswax Food Wraps',
                'description' => 'Set of 3 reusable beeswax wraps in different sizes. Natural alternative to plastic wrap for food storage.',
                'price' => 16.99,
                'stock' => 60,
            ],
            [
                'name' => 'LED Solar Garden Lights',
                'description' => 'Pack of 6 solar-powered LED garden lights. Automatically turns on at dusk and provides up to 8 hours of illumination.',
                'price' => 29.99,
                'stock' => 40,
            ],
            [
                'name' => 'Recycled Paper Notebooks',
                'description' => 'Set of 3 A5 notebooks made from 100% recycled paper. Perfect for journaling, note-taking, or sketching.',
                'price' => 14.99,
                'stock' => 80,
            ],
            [
                'name' => 'Biodegradable Phone Case',
                'description' => 'Eco-friendly phone case made from plant-based materials. Fully biodegradable and compostable protection for your device.',
                'price' => 22.99,
                'stock' => 45,
            ],
            [
                'name' => 'Stainless Steel Lunch Box',
                'description' => 'Leak-proof stainless steel lunch container with compartments. BPA-free and perfect for meal prep and storage.',
                'price' => 34.99,
                'stock' => 35,
            ],
            [
                'name' => 'Organic Herb Starter Kit',
                'description' => 'Complete kit for growing organic herbs at home. Includes seeds for basil, parsley, cilantro, and biodegradable pots.',
                'price' => 18.99,
                'stock' => 25,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
