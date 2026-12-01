<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_customer_checkout_creates_order_snapshots_and_decrements_stock(): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create([
            'name' => 'Candeeiro de leitura',
            'slug' => 'candeeiro-leitura',
            'price' => '18.75',
            'stock' => 4,
        ]);
        $this->actingAs($customer)->post(route('cart.store', $product), ['quantity' => 2]);

        $response = $this->post(route('checkout.store'), [
            'shipping_name' => 'Rita Silva',
            'shipping_email' => 'rita@example.com',
            'shipping_phone' => '912345678',
            'shipping_address' => 'Rua das Flores, 10',
            'shipping_postal_code' => '1000-001',
            'shipping_city' => 'Lisboa',
            'user_id' => 999,
            'status' => 'paid',
            'total' => '0.01',
        ]);

        $order = Order::query()->firstOrFail();
        $response->assertRedirectToRoute('orders.show', $order);
        $response->assertSessionMissing('cart');
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'user_id' => $customer->id,
            'status' => OrderStatus::Pending->value,
            'total' => '37.50',
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => 'Candeeiro de leitura',
            'unit_price' => '18.75',
            'quantity' => 2,
            'line_total' => '37.50',
        ]);
        $this->assertSame(2, $product->fresh()->stock);
    }

    public function test_checkout_rolls_back_if_stock_changes_after_cart_addition(): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create(['stock' => 3]);
        $this->actingAs($customer)->post(route('cart.store', $product), ['quantity' => 3]);
        $product->update(['stock' => 1]);

        $response = $this->from(route('checkout.create'))->post(route('checkout.store'), [
            'shipping_name' => 'Rita Silva',
            'shipping_email' => 'rita@example.com',
            'shipping_phone' => '912345678',
            'shipping_address' => 'Rua das Flores, 10',
            'shipping_postal_code' => '1000-001',
            'shipping_city' => 'Lisboa',
        ]);

        $response->assertRedirectBackWithErrors(['cart']);
        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(1, $product->fresh()->stock);
        $response->assertSessionHas('cart', [$product->id => 3]);
    }

    public function test_checkout_rejects_missing_delivery_details(): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create();
        $this->actingAs($customer)->post(route('cart.store', $product), ['quantity' => 1]);

        $response = $this->post(route('checkout.store'), [
            'shipping_name' => 'Rita Silva',
            'shipping_email' => 'rita@example.com',
            'shipping_phone' => '912345678',
            'shipping_address' => 'Rua das Flores, 10',
            'shipping_postal_code' => '1000-001',
        ]);

        $response->assertInvalid(['shipping_city' => 'campo localidade é obrigatório']);
        $this->assertDatabaseCount('orders', 0);
        $response->assertSessionHas('cart', [$product->id => 1]);
    }

    public function test_checkout_explains_that_delivery_costs_are_confirmed_by_the_store(): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create(['price' => '25.00', 'stock' => 2]);
        $this->actingAs($customer)->post(route('cart.store', $product), ['quantity' => 1]);

        $response = $this->get(route('checkout.create'));

        $response->assertOk();
        $response->assertSeeText('Subtotal dos produtos');
        $response->assertSeeText('os custos e a data de entrega');
    }

    public function test_guest_must_log_in_before_checkout(): void
    {
        $response = $this->get(route('checkout.create'));

        $response->assertRedirectToRoute('login');
    }

    public function test_administrator_cannot_checkout_as_a_customer(): void
    {
        $administrator = User::factory()->create();
        $administrator->role = UserRole::Administrator;
        $administrator->save();

        $response = $this->actingAs($administrator)->get(route('checkout.create'));

        $response->assertForbidden();
    }
}
