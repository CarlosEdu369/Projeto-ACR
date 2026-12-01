<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_can_add_a_product_and_see_the_cart_total(): void
    {
        $product = Product::factory()->create([
            'name' => 'Mesa pequena',
            'slug' => 'mesa-pequena',
            'price' => '22.50',
            'stock' => 5,
        ]);

        $addResponse = $this->post(route('cart.store', $product), ['quantity' => 2]);

        $addResponse->assertRedirectToRoute('cart.index');
        $addResponse->assertSessionHas('cart', [$product->id => 2]);

        $cartResponse = $this->get(route('cart.index'));

        $cartResponse->assertOk();
        $cartResponse->assertSeeText('Mesa pequena');
        $cartResponse->assertSeeText('45,00 €');
    }

    public function test_cart_rejects_a_quantity_above_available_stock(): void
    {
        $product = Product::factory()->create([
            'slug' => 'mesa-stock-curto',
            'stock' => 2,
        ]);

        $response = $this->from(route('products.show', $product))
            ->post(route('cart.store', $product), ['quantity' => 3]);

        $response->assertRedirectBackWithErrors(['quantity']);
        $response->assertSessionMissing('cart');
    }

    public function test_cart_quantity_can_be_updated(): void
    {
        $product = Product::factory()->create(['stock' => 6]);
        $this->post(route('cart.store', $product), ['quantity' => 1]);

        $response = $this->put(route('cart.update', $product), ['quantity' => 4]);

        $response->assertRedirectToRoute('cart.index');
        $response->assertSessionHas('cart', [$product->id => 4]);
    }

    public function test_cart_line_can_be_removed_and_the_cart_cleared(): void
    {
        $firstProduct = Product::factory()->create(['stock' => 5]);
        $secondProduct = Product::factory()->create(['stock' => 5]);
        $this->post(route('cart.store', $firstProduct), ['quantity' => 1]);
        $this->post(route('cart.store', $secondProduct), ['quantity' => 2]);

        $removeResponse = $this->delete(route('cart.destroy', $firstProduct));

        $removeResponse->assertRedirectToRoute('cart.index');
        $removeResponse->assertSessionHas('cart', [$secondProduct->id => 2]);

        $clearResponse = $this->delete(route('cart.clear'));

        $clearResponse->assertRedirectToRoute('cart.index');
        $clearResponse->assertSessionMissing('cart');
    }
}
