<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_product_management(): void
    {
        $response = $this->get(route('admin.products.index'));

        $response->assertRedirect(route('login.index'));
    }

    public function test_customer_cannot_manage_products(): void
    {
        $customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
        ]);

        $response = $this->actingAs($customer)->get(route('admin.products.index'));

        $response->assertForbidden();
    }

    public function test_administrator_can_view_the_product_list_and_form(): void
    {
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);

        $response = $this->actingAs($administrator)
            ->get(route('admin.products.index'))
            ->assertOk();

        $response->assertSee('Kelola produk')
            ->assertSee(route('admin.products.create'), false)
            ->assertSee('Belum ada produk');
        $this->assertSame(1, substr_count($response->getContent(), route('admin.products.create')));

        $this->get(route('admin.products.create'))
            ->assertOk()
            ->assertSee('name="photo"', false)
            ->assertSee('name="stock"', false)
            ->assertSee('name="limited_stock_threshold"', false)
            ->assertSee('name="price"', false);
    }

    public function test_administrator_can_create_a_product_with_a_public_photo(): void
    {
        Storage::fake('public');
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);

        $response = $this->actingAs($administrator)->post(route('admin.products.store'), [
            'name' => 'Tahu Baru',
            'stock' => 28,
            'limited_stock_threshold' => 8,
            'price' => 22000,
            'photo' => UploadedFile::fake()->image('tahu-baru.png'),
            'image_path' => 'untrusted/path.jpg',
        ]);

        $response->assertRedirect(route('admin.products.index'));
        $product = Product::query()->where('name', 'Tahu Baru')->firstOrFail();
        $this->assertModelExists($product);
        $this->assertSame(28, $product->stock);
        $this->assertSame(8, $product->limited_stock_threshold);
        $this->assertSame(22000, $product->price);
        $this->assertStringStartsWith('products/', $product->image_path);
        $this->assertNotSame('untrusted/path.jpg', $product->image_path);
        Storage::disk('public')->assertExists($product->image_path);
    }

    public function test_invalid_product_values_and_non_image_upload_are_rejected(): void
    {
        Storage::fake('public');
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);

        $response = $this->actingAs($administrator)->post(route('admin.products.store'), [
            'name' => '',
            'stock' => -1,
            'limited_stock_threshold' => 0,
            'price' => 'not-a-price',
            'photo' => UploadedFile::fake()->create('payload.txt', 10, 'text/plain'),
        ]);

        $response->assertSessionHasErrors([
            'name' => __('validation.required', ['attribute' => 'name']),
            'stock' => __('validation.min.numeric', ['attribute' => 'stock', 'min' => 0]),
            'limited_stock_threshold' => __('validation.min.numeric', ['attribute' => 'limited stock threshold', 'min' => 1]),
            'price' => __('validation.integer', ['attribute' => 'price']),
            'photo' => __('validation.image', ['attribute' => 'photo']),
        ]);
        $this->assertDatabaseCount('products', 0);
        Storage::disk('public')->assertDirectoryEmpty('products');
    }

    public function test_oversized_product_photo_is_rejected(): void
    {
        Storage::fake('public');
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);

        $response = $this->actingAs($administrator)->post(route('admin.products.store'), [
            'name' => 'Tahu Kebesaran',
            'stock' => 3,
            'limited_stock_threshold' => 10,
            'price' => 10000,
            'photo' => UploadedFile::fake()->image('besar.jpg')->size(2049),
        ]);

        $response->assertSessionHasErrors([
            'photo' => __('validation.max.file', ['attribute' => 'photo', 'max' => 2048]),
        ]);
        $this->assertDatabaseCount('products', 0);
    }

    public function test_administrator_can_update_product_data_and_replace_its_photo(): void
    {
        Storage::fake('public');
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $oldPhotoPath = UploadedFile::fake()
            ->image('lama.jpg')
            ->storePublicly('products', 'public');
        $product = Product::factory()->create([
            'name' => 'Tahu Lama',
            'stock' => 4,
            'limited_stock_threshold' => 10,
            'price' => 9000,
            'image_path' => $oldPhotoPath,
        ]);

        $this->actingAs($administrator)
            ->put(route('admin.products.update', $product), [
                'name' => 'Tahu Diperbarui',
                'stock' => 12,
                'limited_stock_threshold' => 10,
                'price' => 18000,
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertSame($oldPhotoPath, $product->fresh()->image_path);
        Storage::disk('public')->assertExists($oldPhotoPath);

        $this->put(route('admin.products.update', $product), [
            'name' => 'Tahu Diperbarui',
            'stock' => 12,
            'limited_stock_threshold' => 10,
            'price' => 18000,
            'photo' => UploadedFile::fake()->image('baru.jpg'),
        ])->assertRedirect(route('admin.products.index'));

        $updatedProduct = $product->fresh();
        $this->assertSame('Tahu Diperbarui', $updatedProduct->name);
        $this->assertSame(12, $updatedProduct->stock);
        $this->assertSame(18000, $updatedProduct->price);
        $this->assertNotSame($oldPhotoPath, $updatedProduct->image_path);
        Storage::disk('public')->assertMissing($oldPhotoPath);
        Storage::disk('public')->assertExists($updatedProduct->image_path);
    }

    public function test_administrator_can_delete_a_product_and_its_photo(): void
    {
        Storage::fake('public');
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $imagePath = UploadedFile::fake()
            ->image('hapus.jpg')
            ->storePublicly('products', 'public');
        $product = Product::factory()->create([
            'image_path' => $imagePath,
        ]);

        $response = $this->actingAs($administrator)->delete(route('admin.products.destroy', $product));

        $response->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_product_names_are_escaped_in_the_public_catalog(): void
    {
        Product::factory()->create([
            'name' => '<script>alert(1)</script>',
        ]);

        $response = $this->get(route('products.index'));

        $response->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
