<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Transaction;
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

    public function test_homepage_product_showcase_renders_the_four_product_images_and_descriptions(): void
    {
        $response = $this->get(route('products.index'));
        $content = $response->assertOk()->getContent();

        $products = [
            [
                'name' => 'Tahu Kuning',
                'image' => 'tahu-kuning.jpeg',
                'description' => 'Tahu kuning siap masak dengan campuran kunyit dan garam yang menghasilkan rasa nikmat. Cocok untuk camilan sore Anda.',
            ],
            [
                'name' => 'Tahu Putih',
                'image' => 'tahu-putih.jpeg',
                'description' => 'Tahu putih orisinal tanpa campuran apa pun yang melengkapi masakan rumahan Anda menjadi lebih bervariasi.',
            ],
            [
                'name' => 'Ampas Tahu',
                'image' => 'ampas-tahu.jpeg',
                'description' => 'Ampas tahu yang sehat dan tepat dijadikan berbagai jenis pakan ternak.',
            ],
            [
                'name' => 'Susu Kedelai',
                'image' => 'susu-kedelai.jpeg',
                'description' => 'Susu kedelai orisinal siap minum bagi Anda yang menyukai rasa netral. Tingkat kemanisannya dapat diatur dengan menambahkan gula sesuai selera.',
            ],
        ];

        $this->assertSame(4, substr_count($content, 'class="hero-product-card"'));

        foreach ($products as $product) {
            $this->assertStringContainsString(
                'assets-admin/img/products/'.$product['image'],
                $content,
            );
            $this->assertStringContainsString('data-name="'.$product['name'].'"', $content);
            $this->assertStringContainsString('data-description="'.$product['description'].'"', $content);
            $this->assertFileExists(public_path('assets-admin/img/products/'.$product['image']));
        }

        $this->assertStringContainsString('id="showcase-description"', $content);
        $this->assertStringContainsString(
            'showcaseName.textContent = selectedOption.dataset.name;',
            $content,
        );
        $this->assertStringContainsString(
            'showcaseDescription.textContent = selectedOption.dataset.description;',
            $content,
        );
    }

    public function test_homepage_displays_tahuyr_benefits_before_the_product_catalog(): void
    {
        $content = $this->get(route('products.index'))
            ->assertOk()
            ->getContent();

        $benefitsPosition = strpos($content, 'id="brand-benefits-title"');
        $productsPosition = strpos($content, 'id="menu-unggulan"');

        $this->assertNotFalse($benefitsPosition);
        $this->assertNotFalse($productsPosition);
        $this->assertLessThan($productsPosition, $benefitsPosition);
        $this->assertStringContainsString('class="brand-benefits-panel"', $content);
        $this->assertSame(3, substr_count($content, 'class="brand-benefit"'));

        foreach ([
            'Tahu<span>YR</span>',
            'Sumber Protein',
            'Mudah diolah untuk menu harian',
            'Praktis',
            'Bisa diminum langsung hangat atau dingin',
            'Hemat',
            'Harga lebih murah dibanding bahan pakan sumber protein konvensional',
        ] as $text) {
            $this->assertStringContainsString($text, $content);
        }
    }

    public function test_homepage_shows_an_interactive_map_and_google_maps_link_without_chat_or_questions(): void
    {
        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('title="Peta interaktif lokasi TahuYR"', false)
            ->assertSee('https://maps.google.com/maps?q=Jl.+Anak+Bangsa', false)
            ->assertSee('loading="eager"', false)
            ->assertSee('Lihat di Google Maps')
            ->assertDontSee('Chat WhatsApp')
            ->assertDontSee('Masih ada pertanyaan?');
    }

    public function test_favorites_page_is_removed(): void
    {
        $this->get('/favorite')->assertNotFound();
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
            ->assertSee('Beli langsung')
            ->assertSee('id="brand-benefits-title"', false)
            ->assertSee('Sumber Protein')
            ->assertSee('Mudah diolah untuk menu harian')
            ->assertDontSee('+ Tambah ke keranjang')
            ->assertDontSee('Chat')
            ->assertDontSee('Favorite')
            ->assertDontSee('Hubungi kami');
    }

    public function test_customer_navigation_hides_category_product_and_favorites_menus(): void
    {
        $customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
        ]);
        $product = Product::factory()->create();

        $this->actingAs($customer)
            ->get(route('products.index'))
            ->assertSee('Beranda')
            ->assertSee('Produk TahuYR')
            ->assertDontSee('Jelajahi kategori')
            ->assertDontSee('Jelajahi produk')
            ->assertDontSee('Favorite')
            ->assertDontSee('Kategori</a>', false);

        $this->get(route('products.show', $product))
            ->assertDontSee('Favorite')
            ->assertDontSee('Kategori</a>', false);
    }

    public function test_shared_footer_uses_tahuyr_details_and_four_database_products(): void
    {
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $products = collect(['Tahu Kuning', 'Tahu Putih', 'Susu Kedelai', 'Ampas Tahu'])
            ->map(fn (string $name): Product => Product::factory()->create(['name' => $name]));
        Product::factory()->create(['name' => 'Produk Tambahan']);

        $response = $this->actingAs($administrator)->get(route('products.index'));
        $response->assertOk()
            ->assertDontSee(route('login.index'), false)
            ->assertDontSee('Nadhira Napoleon');

        $content = $response->getContent();
        $footerStart = strpos($content, '<footer class="tahu-footer">');
        $this->assertNotFalse($footerStart);
        $footerEnd = strpos($content, '</footer>', $footerStart);
        $this->assertNotFalse($footerEnd);
        $footer = substr($content, $footerStart, $footerEnd - $footerStart);

        $this->assertStringContainsString('TahuYR menghadirkan tahu segar dan berkualitas', $footer);
        $this->assertStringContainsString('Jl. Anak Bangsa, Kelurahan Sialang Sakti, Tenayan Raya, Kota Pekanbaru, Riau 28131', $footer);
        $this->assertStringContainsString('085364064019', $footer);
        $this->assertStringContainsString('tahuYR@gmail.com', $footer);
        $this->assertStringContainsString('Setiap hari, 06:00 - 17:00', $footer);
        $this->assertStringNotContainsString('Masuk akun', $footer);
        $this->assertStringNotContainsString('Favorite', $footer);
        $this->assertStringNotContainsString('Produk Tambahan', $footer);

        foreach ($products as $product) {
            $this->assertStringContainsString(
                '<a href="'.route('products.show', $product).'">'.$product->name.'</a>',
                $footer,
            );
        }

        $footerMenuStart = strpos($footer, '<nav class="tahu-footer-links" aria-label="Menu footer">');
        $this->assertNotFalse($footerMenuStart);
        $footerMenuEnd = strpos($footer, '</nav>', $footerMenuStart);
        $this->assertNotFalse($footerMenuEnd);
        $footerMenu = substr($footer, $footerMenuStart, $footerMenuEnd - $footerMenuStart);
        $this->assertStringContainsString('Beranda', $footerMenu);
        $this->assertStringContainsString('Produk', $footerMenu);
        $this->assertStringContainsString(
            '<a href="'.route('products.index').'">Beranda</a>',
            $footerMenu,
        );
        $this->assertStringContainsString(
            '<a href="'.route('products.index').'#menu-unggulan">Produk</a>',
            $footerMenu,
        );
        $this->assertSame(2, substr_count($footerMenu, '<a '));
    }

    public function test_customer_sees_the_cart_link_in_the_footer_menu(): void
    {
        $customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->actingAs($customer)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('<a href="'.route('cart.index').'">Keranjang</a>', false);
    }

    public function test_shared_header_and_footer_render_on_public_and_customer_pages(): void
    {
        $customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
        ]);
        $product = Product::factory()->create();
        $transaction = Transaction::factory()->for($customer)->for($product)->create();

        foreach ([
            route('products.index'),
            route('products.show', $product),
            route('login.index'),
            route('login.create'),
        ] as $url) {
            $this->assertSharedSiteLayout($url);
        }

        $this->actingAs($customer);

        foreach ([
            route('transactions.checkout', [$product, 'quantity' => 1]),
            route('transactions.mine'),
            route('transactions.show', $transaction),
            route('profile.edit'),
        ] as $url) {
            $this->assertSharedSiteLayout($url);
        }
    }

    public function test_administrator_navigation_does_not_expose_product_creation(): void
    {
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $product = Product::factory()->create();

        $this->actingAs($administrator)
            ->get(route('products.index'))
            ->assertDontSee(route('admin.products.create'), false);

        $this->get(route('products.show', $product))
            ->assertDontSee(route('admin.products.create'), false);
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

    private function assertSharedSiteLayout(string $url): void
    {
        $this->get($url)
            ->assertOk()
            ->assertSee('class="tahu-header"', false)
            ->assertSee('class="tahu-footer"', false);
    }
}
