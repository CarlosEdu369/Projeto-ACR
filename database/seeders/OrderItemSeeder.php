<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customer = User::query()->where('email', 'test@example.com')->first();
        $order = $customer?->orders()->whereDoesntHave('items')->latest()->first();
        $product = Product::query()->where('is_active', true)->where('stock', '>', 0)->first();

        if ($order === null || $product === null) {
            return;
        }

        DB::transaction(function () use ($order, $product): void {
            $lockedProduct = Product::query()->lockForUpdate()->find($product->id);

            if ($lockedProduct === null || ! $lockedProduct->is_active || $lockedProduct->stock < 1) {
                return;
            }

            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            $unitPrice = (string) $lockedProduct->price;

            $lockedOrder->items()->create([
                'product_id' => $lockedProduct->id,
                'product_name' => $lockedProduct->name,
                'image_url' => $lockedProduct->image_url,
                'unit_price' => $unitPrice,
                'quantity' => 1,
                'line_total' => $unitPrice,
            ]);

            $lockedOrder->update(['total' => $unitPrice]);
            $lockedProduct->decrement('stock');
        });
    }
}
