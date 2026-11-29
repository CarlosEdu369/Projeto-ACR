<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminCategoryManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_administrator_can_create_category_with_a_unique_slug(): void
    {
        $administrator = $this->createAdministrator();
        Category::factory()->create(['name' => 'Arrumação', 'slug' => 'arrumacao']);

        $response = $this->actingAs($administrator)->post(route('admin.categories.store'), [
            'name' => 'Arrumacao',
            'description' => 'Soluções para organizar a casa.',
        ]);

        $response->assertRedirectToRoute('admin.categories.index');
        $this->assertDatabaseHas('categories', [
            'name' => 'Arrumacao',
            'slug' => 'arrumacao-2',
            'description' => 'Soluções para organizar a casa.',
        ]);
    }

    public function test_administrator_can_update_category(): void
    {
        $administrator = $this->createAdministrator();
        $category = Category::factory()->create([
            'name' => 'Cadeiras',
            'slug' => 'cadeiras',
        ]);

        $response = $this->actingAs($administrator)->put(route('admin.categories.update', $category), [
            'name' => 'Cadeiras de jantar',
            'description' => 'Conforto à mesa.',
        ]);

        $response->assertRedirectToRoute('admin.categories.index');
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Cadeiras de jantar',
            'slug' => 'cadeiras-de-jantar',
            'description' => 'Conforto à mesa.',
        ]);
    }

    public function test_administrator_can_delete_an_empty_category(): void
    {
        $administrator = $this->createAdministrator();
        $category = Category::factory()->create();

        $response = $this->actingAs($administrator)->delete(route('admin.categories.destroy', $category));

        $response->assertRedirectToRoute('admin.categories.index');
        $this->assertModelMissing($category);
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $administrator = $this->createAdministrator();
        $category = Category::factory()->create();
        Product::factory()->for($category)->create();

        $response = $this->actingAs($administrator)->delete(route('admin.categories.destroy', $category));

        $response->assertRedirectToRoute('admin.categories.index');
        $response->assertSessionHas('error', 'Não é possível apagar uma categoria que ainda tem produtos.');
        $this->assertModelExists($category);
    }

    public function test_category_creation_rejects_a_duplicate_name(): void
    {
        $administrator = $this->createAdministrator();
        Category::factory()->create(['name' => 'Camas', 'slug' => 'camas']);

        $response = $this->actingAs($administrator)->post(route('admin.categories.store'), [
            'name' => 'Camas',
            'description' => 'Camas adicionais.',
        ]);

        $response->assertInvalid(['name' => 'já está em utilização']);
        $this->assertDatabaseCount('categories', 1);
    }

    public function test_customer_cannot_open_category_management(): void
    {
        $customer = User::factory()->create();

        $response = $this->actingAs($customer)->get(route('admin.categories.index'));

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
