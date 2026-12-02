<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (Category::query()->get() as $category) {
            $activeProductsCount = Product::query()
                ->where('category_id', $category->id)
                ->where('is_active', true)
                ->count();
            $productsToCreate = max(0, 4 - $activeProductsCount);

            if ($productsToCreate === 0) {
                continue;
            }

            Product::factory()
                ->count($productsToCreate)
                ->create([
                    'category_id' => $category->id,
                    'stock' => 10,
                ]);
        }
    }
}
