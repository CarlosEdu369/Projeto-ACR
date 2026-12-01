<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class OrderHistoryTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_customer_can_view_their_order_history_and_details(): void
    {
        $customer = User::factory()->create();
        $order = Order::factory()->for($customer)->create([
            'status' => OrderStatus::Pending,
            'total' => '42.50',
            'shipping_address' => 'Rua das Flores, 10',
            'shipping_postal_code' => '1000-001',
            'shipping_city' => 'Lisboa',
        ]);
        OrderItem::factory()->for($order)->create([
            'product_name' => 'Banco de madeira',
            'unit_price' => '42.50',
            'quantity' => 1,
            'line_total' => '42.50',
        ]);

        $historyResponse = $this->actingAs($customer)->get(route('orders.index'));

        $historyResponse->assertOk();
        $historyResponse->assertSeeText('Encomenda #'.$order->id);
        $historyResponse->assertSeeText('42,50 €');

        $detailResponse = $this->get(route('orders.show', $order));

        $detailResponse->assertOk();
        $detailResponse->assertSeeText('Banco de madeira');
        $detailResponse->assertSeeText('Rua das Flores');
    }

    public function test_customer_cannot_view_another_customers_order(): void
    {
        $owner = User::factory()->create();
        $otherCustomer = User::factory()->create();
        $order = Order::factory()->for($owner)->create();

        $response = $this->actingAs($otherCustomer)->get(route('orders.show', $order));

        $response->assertNotFound();
    }

    public function test_order_details_keep_product_snapshot_after_product_is_deleted(): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create(['name' => 'Estante original']);
        $order = Order::factory()->for($customer)->create();
        $item = OrderItem::factory()->for($order)->for($product)->create([
            'product_name' => 'Estante original',
            'image_url' => 'https://example.test/estante.jpg',
        ]);

        $product->delete();

        $this->assertDatabaseHas('order_items', [
            'id' => $item->id,
            'product_id' => null,
            'product_name' => 'Estante original',
        ]);

        $response = $this->actingAs($customer)->get(route('orders.show', $order));

        $response->assertOk();
        $response->assertSeeText('Estante original');
    }
}
