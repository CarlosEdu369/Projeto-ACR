<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customer = User::query()->where('email', 'test@example.com')->first();

        if ($customer === null || $customer->orders()->exists()) {
            return;
        }

        if (! Product::query()->where('is_active', true)->where('stock', '>', 0)->exists()) {
            return;
        }

        $customer->orders()->create([
            'status' => OrderStatus::Pending,
            'total' => '0.00',
            'shipping_name' => $customer->name,
            'shipping_email' => $customer->email,
            'shipping_phone' => '910000000',
            'shipping_address' => 'Rua de Exemplo, 1',
            'shipping_postal_code' => '1000-001',
            'shipping_city' => 'Lisboa',
        ]);

        $this->call(OrderItemSeeder::class);
    }
}
