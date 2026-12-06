<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_index_renders_only_products_saved_in_the_database(): void
    {
        $product = Product::factory()->create([
            'name' => 'Tahu Istimewa',
            'stock' => 17,
            'price' => 25000,
        ]);

        $response = $this->get(route('products.index'));

        $response->assertOk()
            ->assertSee('Tahu Istimewa')
            ->assertSee('17 unit tersedia')
            ->assertSee('Rp25.000')
            ->assertSee(route('products.show', $product), false)
            ->assertDontSee('Tahu Putih Segar')
            ->assertDontSee('Tahu Kuning Segar');
    }

    public function test_product_index_shows_an_empty_state_when_the_database_has_no_products(): void
    {
        $response = $this->get(route('products.index'));

        $response->assertOk()
            ->assertSee('Belum ada produk')
            ->assertDontSee('Tahu Putih Segar')
            ->assertDontSee('Tahu Kuning Segar');
    }

    public function test_favorites_page_lists_database_products_and_an_empty_state(): void
    {
        $product = Product::factory()->create([
            'name' => 'Tahu Favorit',
            'price' => 15000,
        ]);

        $response = $this->get(route('favorites.index'));

        $response->assertOk()
            ->assertSee('Favorite Saya')
            ->assertSee('Belum ada produk favorit')
            ->assertSee('Jelajahi produk')
            ->assertSee('Tahu Favorit')
            ->assertSee((string) $product->id)
            ->assertSee('tahu-yr-favorites');
    }

    public function test_product_detail_shows_database_price_stock_and_quantity_selector(): void
    {
        $product = Product::factory()->create([
            'name' => 'Tahu Detail',
            'stock' => 8,
            'price' => 32000,
        ]);

        $response = $this->get(route('products.show', $product));

        $response->assertOk()
            ->assertSee('Tahu Detail')
            ->assertSee('Rp32.000')
            ->assertSee('8 unit')
            ->assertSee('id="product-quantity"', false)
            ->assertSee('max="8"', false)
            ->assertSeeInOrder(['Beli langsung', '+ Tambah ke keranjang', 'Chat', 'Favorite'])
            ->assertSee('aria-pressed="false"', false)
            ->assertDontSee('Hubungi kami')
            ->assertSee('disabled', false);
    }

    public function test_administrator_navigation_links_to_product_creation_without_favorites_menu(): void
    {
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $product = Product::factory()->create();

        $this->actingAs($administrator)
            ->get(route('products.index'))
            ->assertDontSee(route('admin.products.create'), false)
            ->assertDontSee(route('favorites.index'), false);

        $this->get(route('products.show', $product))
            ->assertDontSee(route('admin.products.create'), false)
            ->assertDontSee(route('favorites.index'), false);

        $this->get(route('favorites.index'))
            ->assertDontSee(route('admin.products.create'), false)
            ->assertDontSee(route('favorites.index'), false);
    }

    public function test_quantity_input_is_disabled_when_product_has_no_stock(): void
    {
        $product = Product::factory()->create([
            'stock' => 0,
        ]);

        $response = $this->get(route('products.show', $product));

        $response->assertOk()
            ->assertSee('max="0"', false)
            ->assertSee('id="product-quantity"', false)
            ->assertSee('inputmode="numeric" disabled>', false);
    }

    public function test_unknown_product_detail_returns_not_found(): void
    {
        $response = $this->get(route('products.show', 999999));

        $response->assertNotFound();
    }
}
