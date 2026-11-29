<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ProductCatalogTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_catalog_only_shows_active_products(): void
    {
        $category = Category::factory()->create();
        $activeProduct = Product::factory()->for($category)->create([
            'name' => 'Mesa visível',
            'slug' => 'mesa-visivel',
            'is_active' => true,
            'is_featured' => false,
        ]);
        Product::factory()->for($category)->create([
            'name' => 'Produto oculto',
            'slug' => 'produto-oculto',
            'is_active' => false,
            'is_featured' => false,
        ]);

        $response = $this->get(route('products.index'));

        $response->assertOk();
        $response->assertSeeText($activeProduct->name);
        $response->assertDontSeeText('Produto oculto');
    }

    public function test_catalog_search_and_category_filter_limit_the_results(): void
    {
        $chairs = Category::factory()->create(['name' => 'Cadeiras', 'slug' => 'cadeiras']);
        $tables = Category::factory()->create(['name' => 'Mesas', 'slug' => 'mesas']);

        Product::factory()->for($chairs)->create([
            'name' => 'Cadeira Carvalho',
            'slug' => 'cadeira-carvalho',
            'description' => 'Madeira natural',
            'is_featured' => false,
        ]);
        Product::factory()->for($chairs)->create([
            'name' => 'Cadeira Azul',
            'slug' => 'cadeira-azul',
            'description' => 'Tecido azul',
            'is_featured' => false,
        ]);
        Product::factory()->for($tables)->create([
            'name' => 'Mesa Carvalho',
            'slug' => 'mesa-carvalho',
            'description' => 'Mesa de madeira natural',
            'is_featured' => false,
        ]);

        $response = $this->get(route('products.index', [
            'search' => 'Carvalho',
            'category' => 'cadeiras',
        ]));

        $response->assertOk();
        $response->assertSeeText('Cadeira Carvalho');
        $response->assertDontSeeText('Cadeira Azul');
        $response->assertDontSeeText('Mesa Carvalho');
    }

    public function test_catalog_orders_matching_products_by_price(): void
    {
        $category = Category::factory()->create();
        Product::factory()->for($category)->create([
            'name' => 'Cadeira Premium',
            'slug' => 'cadeira-premium',
            'price' => 500,
            'is_featured' => false,
        ]);
        Product::factory()->for($category)->create([
            'name' => 'Cadeira Básica',
            'slug' => 'cadeira-basica',
            'price' => 100,
            'is_featured' => false,
        ]);

        $response = $this->get(route('products.index', ['sort' => 'price_asc']));

        $response->assertOk();
        $response->assertSeeTextInOrder(['Cadeira Básica', 'Cadeira Premium']);
    }

    public function test_inactive_product_detail_returns_not_found(): void
    {
        $product = Product::factory()->create([
            'slug' => 'produto-inativo',
            'is_active' => false,
        ]);

        $this->get(route('products.show', $product))->assertNotFound();
    }

    public function test_active_product_detail_displays_product_and_category(): void
    {
        $category = Category::factory()->create(['name' => 'Iluminação']);
        $product = Product::factory()->for($category)->create([
            'name' => 'Candeeiro de mesa',
            'slug' => 'candeeiro-de-mesa',
            'description' => 'Luz suave para leitura.',
            'is_active' => true,
        ]);

        $response = $this->get(route('products.show', $product));

        $response->assertOk();
        $response->assertSeeText('Candeeiro de mesa');
        $response->assertSeeText('Iluminação');
        $response->assertSeeText('Luz suave para leitura.');
    }

    public function test_catalog_escapes_untrusted_product_text(): void
    {
        Product::factory()->create([
            'name' => '<script>alert(1)</script>',
            'slug' => 'produto-xss',
            'description' => '<script>alert(2)</script>',
            'is_featured' => false,
        ]);

        $response = $this->get(route('products.index'));

        $response->assertOk();
        $response->assertSee('&lt;script&gt;', false);
        $response->assertDontSee('<script>alert(1)</script>', false);
    }
}
