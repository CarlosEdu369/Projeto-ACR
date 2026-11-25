<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Mesas', 'Cadeiras', 'Sofás', 'Camas', 'Arrumação', 'Iluminação'] as $name) {
            Category::firstOrCreate(
                ['slug' => str($name)->slug()->toString()],
                ['name' => $name],
            );
        }
    }
}
