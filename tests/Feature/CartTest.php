<?php

namespace Tests\Feature;

use App\Models\CustomerAddress;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_adding_a_product_redirects_to_the_product_section_and_shows_confirmation(): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create(['name' => 'Tahu Kuning']);

        $this->actingAs($customer)
            ->post(route('cart.store', $product), ['quantity' => 1])
            ->assertRedirect(route('products.index').'#menu-unggulan');

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Tahu Kuning berhasil dimasukkan ke keranjang.');
    }

    public function test_customer_can_add_products_and_checkout_them_as_one_order(): void
    {
        $customer = User::factory()->create();
        $address = CustomerAddress::factory()->for($customer)->create([
            'is_default' => true,
        ]);
        $yellowTofu = Product::factory()->create([
            'name' => 'Tahu Kuning',
            'price' => 12000,
            'stock' => 5,
        ]);
        $soyMilk = Product::factory()->create([
            'name' => 'Susu Kedelai',
            'price' => 8000,
            'stock' => 4,
        ]);

        $this->actingAs($customer)
            ->post(route('cart.store', $yellowTofu), ['quantity' => 2])
            ->assertRedirect(route('products.index').'#menu-unggulan');
        $this->post(route('cart.store', $soyMilk), ['quantity' => 3])
            ->assertRedirect(route('products.index').'#menu-unggulan');

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Tahu Kuning')
            ->assertSee('Susu Kedelai')
            ->assertSee('Rp48.000');

        $this->post(route('cart.checkout.store'), [
            'address_mode' => 'saved',
            'address_id' => $address->id,
            'payment_method' => Transaction::PAYMENT_METHOD_COD,
            'distance_km' => 3,
        ])->assertRedirect(route('transactions.show', 1));

        $transaction = Transaction::query()->with('items')->firstOrFail();
        $this->assertSame(2, $transaction->items->count());
        $this->assertSame(5, $transaction->quantity);
        $this->assertSame(58000, $transaction->total_amount);
        $this->assertSame('Pesanan beberapa produk', $transaction->product_name);
        $this->assertDatabaseHas('transaction_items', [
            'transaction_id' => $transaction->id,
            'product_id' => $yellowTofu->id,
            'product_name' => 'Tahu Kuning',
            'quantity' => 2,
            'unit_price' => 12000,
            'total_amount' => 24000,
        ]);
        $this->assertDatabaseHas('transaction_items', [
            'transaction_id' => $transaction->id,
            'product_id' => $soyMilk->id,
            'product_name' => 'Susu Kedelai',
            'quantity' => 3,
            'unit_price' => 8000,
            'total_amount' => 24000,
        ]);
        $this->assertSame(3, $yellowTofu->fresh()->stock);
        $this->assertSame(1, $soyMilk->fresh()->stock);
        $this->assertSame([], session('customer_cart_'.$customer->id, []));

        $this->get(route('transactions.show', $transaction))
            ->assertOk()
            ->assertSee('Tahu Kuning × 2')
            ->assertSee('Susu Kedelai × 3');
    }

    public function test_customer_can_update_and_remove_a_product_from_the_cart(): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create(['stock' => 5]);

        $this->actingAs($customer)
            ->post(route('cart.store', $product), ['quantity' => 2])
            ->assertSessionHas('status');
        $this->patch(route('cart.update', $product), ['quantity' => 4])
            ->assertSessionHas('status');
        $this->assertSame(4, session('customer_cart_'.$customer->id)[$product->id]);

        $this->delete(route('cart.destroy', $product))
            ->assertSessionHas('status');

        $this->assertSame([], session('customer_cart_'.$customer->id));
        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Keranjang Anda masih kosong.');
    }

    public function test_customer_cannot_checkout_cart_items_that_exceed_available_stock(): void
    {
        $customer = User::factory()->create();
        $address = CustomerAddress::factory()->for($customer)->create();
        $product = Product::factory()->create(['stock' => 5]);
        $otherProduct = Product::factory()->create([
            'name' => 'Tahu Putih',
            'stock' => 5,
        ]);

        $this->actingAs($customer)
            ->post(route('cart.store', $product), ['quantity' => 4]);
        $this->post(route('cart.store', $otherProduct), ['quantity' => 2]);
        $product->decrement('stock', 2);

        $this->post(route('cart.checkout.store'), [
            'address_mode' => 'saved',
            'address_id' => $address->id,
            'payment_method' => Transaction::PAYMENT_METHOD_COD,
            'distance_km' => 3,
        ])->assertSessionHasErrors([
            'items' => 'Stok '.$product->name.' tersisa 3 unit.',
        ]);

        $this->assertDatabaseCount('transactions', 0);
        $this->assertSame(3, $product->fresh()->stock);
        $this->assertSame(4, session('customer_cart_'.$customer->id)[$product->id]);
    }

    public function test_cart_page_and_mutations_are_only_available_to_customers(): void
    {
        $guest = $this->get(route('cart.index'));
        $guest->assertRedirect(route('login.index'));

        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);

        $this->actingAs($administrator)
            ->get(route('cart.index'))
            ->assertForbidden();
    }
}
