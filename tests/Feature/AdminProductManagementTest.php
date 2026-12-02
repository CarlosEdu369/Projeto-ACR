<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_administrator_can_create_product_with_a_unique_slug(): void
    {
        $administrator = $this->createAdministrator();
        $category = Category::factory()->create();
        Product::factory()->for($category)->create([
            'name' => 'Mesa de centro',
            'slug' => 'mesa-de-centro',
        ]);

        $response = $this->actingAs($administrator)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Mesa de centro',
            'description' => 'Carvalho maciço',
            'price' => '249.90',
            'stock' => 4,
            'image_url' => 'https://example.com/mesa.jpg',
            'is_active' => '1',
            'is_featured' => '1',
        ]);

        $response->assertRedirectToRoute('admin.products.index');
        $this->assertDatabaseHas('products', [
            'name' => 'Mesa de centro',
            'slug' => 'mesa-de-centro-2',
            'category_id' => $category->id,
            'is_active' => true,
            'is_featured' => true,
        ]);
        $this->assertSame('249.90', Product::query()->where('slug', 'mesa-de-centro-2')->value('price'));
    }

    public function test_administrator_can_update_product_and_uncheck_flags(): void
    {
        $administrator = $this->createAdministrator();
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'name' => 'Cadeira antiga',
            'slug' => 'cadeira-antiga',
            'is_active' => true,
            'is_featured' => true,
        ]);

        $response = $this->actingAs($administrator)->put(route('admin.products.update', $product), [
            'category_id' => $category->id,
            'name' => 'Cadeira nova',
            'description' => 'Descrição atualizada',
            'price' => '119.00',
            'stock' => 8,
            'image_url' => '',
            'is_active' => '0',
            'is_featured' => '0',
        ]);

        $response->assertRedirectToRoute('admin.products.index');
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Cadeira nova',
            'slug' => 'cadeira-nova',
            'stock' => 8,
            'is_active' => false,
            'is_featured' => false,
        ]);
    }

    public function test_administrator_can_delete_product(): void
    {
        $administrator = $this->createAdministrator();
        $product = Product::factory()->create();

        $response = $this->actingAs($administrator)->delete(route('admin.products.destroy', $product));

        $response->assertRedirectToRoute('admin.products.index');
        $this->assertModelMissing($product);
    }

    public function test_product_creation_rejects_invalid_category_and_price(): void
    {
        $administrator = $this->createAdministrator();

        $response = $this->actingAs($administrator)->post(route('admin.products.store'), [
            'category_id' => 999,
            'name' => 'Produto inválido',
            'price' => -1,
            'stock' => 0,
        ]);

        $response->assertInvalid([
            'category_id' => 'categoria é inválido',
            'price' => 'pelo menos 0',
        ]);
        $this->assertDatabaseMissing('products', ['name' => 'Produto inválido']);
    }

    public function test_administrator_can_upload_a_product_image(): void
    {
        Storage::fake('public');
        $administrator = $this->createAdministrator();
        $category = Category::factory()->create();
        $image = UploadedFile::fake()->createWithContent(
            'mesa.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC'),
        );

        $response = $this->actingAs($administrator)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Mesa com imagem',
            'price' => '99.00',
            'stock' => 3,
            'image' => $image,
        ]);

        $response->assertRedirectToRoute('admin.products.index');
        $product = Product::query()->where('name', 'Mesa com imagem')->firstOrFail();

        $this->assertNotNull($product->image_path);
        $this->assertStringContainsString('/storage/'.$product->image_path, $product->image_url);
        Storage::disk('public')->assertExists($product->image_path);
    }

    public function test_deleting_a_product_keeps_an_image_used_by_order_history(): void
    {
        Storage::fake('public');
        $administrator = $this->createAdministrator();
        $product = Product::factory()->create([
            'image_path' => 'products/mesa.png',
            'image_url' => null,
        ]);
        Storage::disk('public')->put('products/mesa.png', 'image-content');
        $order = Order::factory()->create();
        OrderItem::factory()->for($order)->create(['image_url' => $product->image_url]);

        $response = $this->actingAs($administrator)->delete(route('admin.products.destroy', $product));

        $response->assertRedirectToRoute('admin.products.index');
        Storage::disk('public')->assertExists('products/mesa.png');
    }

    public function test_guest_is_redirected_from_product_management(): void
    {
        $response = $this->get(route('admin.products.index'));

        $response->assertRedirectToRoute('login');
    }

    public function test_customer_is_forbidden_from_product_management(): void
    {
        $customer = User::factory()->create();

        $response = $this->actingAs($customer)->get(route('admin.products.index'));

        $response->assertForbidden();
    }

    private function createAdministrator(): User
    {
        $administrator = User::factory()->create();
        $administrator->role = UserRole::Administrator;
        $administrator->save();

        return $administrator;
    }
}
