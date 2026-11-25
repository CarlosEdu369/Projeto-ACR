<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoryIds = Category::query()->pluck('id');

        Product::factory()
            ->count(18)
            ->sequence(fn (Sequence $sequence): array => [
                'category_id' => $categoryIds->random(),
            ])
            ->create();
    }
}
