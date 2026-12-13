<?php

namespace Tests\Feature;

use App\Models\CustomerAddress;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PurchaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_place_a_cod_order_and_the_transaction_is_recorded_with_reduced_stock(): void
    {
        $customer = User::factory()->create([
            'name' => 'Pelanggan Contoh',
            'email' => 'pelanggan@example.com',
        ]);
        $product = Product::factory()->create([
            'name' => 'Ampas Tahu',
            'stock' => 5,
            'price' => 40000,
        ]);

        $response = $this->actingAs($customer)
            ->post(route('transactions.store', $product), [
                ...$this->addressPayload(),
                'quantity' => 3,
                'payment_method' => Transaction::PAYMENT_METHOD_COD,
            ]);

        $response->assertRedirect(route('transactions.show', 1))
            ->assertSessionHas('status', 'Pesanan COD berhasil dibuat dan siap diproses.');
        $this->assertSame(2, $product->fresh()->stock);
        $this->assertDatabaseHas('transactions', [
            'user_id' => $customer->id,
            'customer_name' => 'Pelanggan Contoh',
            'customer_email' => 'pelanggan@example.com',
            'product_id' => $product->id,
            'product_name' => 'Ampas Tahu',
            'quantity' => 3,
            'unit_price' => 40000,
            'total_amount' => 120000,
            'payment_method' => Transaction::PAYMENT_METHOD_COD,
            'payment_status' => Transaction::PAYMENT_STATUS_DUE_ON_DELIVERY,
            'status' => Transaction::STATUS_PENDING,
            'shipping_recipient' => 'Alamat Tester',
            'shipping_province' => 'JAWA BARAT',
        ]);
        $this->assertDatabaseHas('transaction_status_histories', [
            'transaction_id' => 1,
            'title' => 'Pesanan diterima',
        ]);
        $this->assertSame('Alamat Tester', $customer->fresh()->address_recipient);
    }

    public function test_customer_sees_checkout_form_with_required_address_and_payment_options(): void
    {
        $customer = User::factory()->create();
        CustomerAddress::factory()->for($customer)->create([
            'is_default' => true,
        ]);
        $product = Product::factory()->create(['stock' => 3]);

        $this->actingAs($customer)
            ->get(route('transactions.checkout', [$product, 'quantity' => 2]))
            ->assertOk()
            ->assertSee('Gunakan alamat tersimpan')
            ->assertSee('Alamat utama')
            ->assertSee('Nama lengkap')
            ->assertSee('shipping_province', false)
            ->assertSee('shipping_city', false)
            ->assertSee('shipping_district', false)
            ->assertSee('shipping_postal_code', false)
            ->assertSee('COD (Bayar di tempat)')
            ->assertSee('value="qris"', false)
            ->assertSee('Bayar dengan QRIS dan unggah bukti pembayaran untuk diverifikasi admin.')
            ->assertSee('api-wilayah-indonesia/api');
    }

    public function test_customer_can_reuse_a_saved_shipping_address_without_entering_it_again(): void
    {
        $customer = User::factory()->create();
        $savedAddress = CustomerAddress::factory()->for($customer)->create([
            'recipient' => 'Alamat Tester',
            'city' => 'KOTA BANDUNG',
            'street' => 'Jalan Tahu Nomor 1',
            'is_default' => true,
        ]);
        $product = Product::factory()->create(['stock' => 2]);

        $this->actingAs($customer)
            ->post(route('transactions.store', $product), [
                'quantity' => 1,
                'payment_method' => Transaction::PAYMENT_METHOD_COD,
                'address_mode' => 'saved',
                'address_id' => $savedAddress->id,
            ])
            ->assertRedirect(route('transactions.show', 1));

        $this->assertDatabaseHas('transactions', [
            'user_id' => $customer->id,
            'shipping_recipient' => 'Alamat Tester',
            'shipping_city' => 'KOTA BANDUNG',
            'shipping_street' => 'Jalan Tahu Nomor 1',
        ]);
    }

    public function test_customer_cannot_create_an_order_without_a_complete_shipping_address(): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create(['stock' => 3]);

        $this->actingAs($customer)
            ->post(route('transactions.store', $product), [
                'quantity' => 1,
                'payment_method' => Transaction::PAYMENT_METHOD_COD,
                'address_mode' => 'new',
            ])
            ->assertSessionHasErrors([
                'shipping_recipient',
                'shipping_phone',
                'shipping_province',
                'shipping_city',
                'shipping_district',
                'shipping_postal_code',
                'shipping_street',
            ]);

        $this->assertSame(3, $product->fresh()->stock);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_customer_can_save_a_new_address_without_replacing_their_default_address(): void
    {
        $customer = User::factory()->create([
            'address_recipient' => 'Penerima Lama',
        ]);
        $defaultAddress = CustomerAddress::factory()->for($customer)->create([
            'recipient' => 'Penerima Lama',
            'is_default' => true,
        ]);
        $product = Product::factory()->create(['stock' => 2]);

        $this->actingAs($customer)
            ->post(route('transactions.store', $product), [
                ...$this->addressPayload(),
                'quantity' => 1,
                'payment_method' => Transaction::PAYMENT_METHOD_COD,
            ])
            ->assertRedirect(route('transactions.show', 1));

        $this->assertDatabaseCount('customer_addresses', 2);
        $this->assertDatabaseHas('customer_addresses', [
            'id' => $defaultAddress->id,
            'is_default' => true,
        ]);
        $this->assertDatabaseHas('customer_addresses', [
            'user_id' => $customer->id,
            'recipient' => 'Alamat Tester',
            'is_default' => false,
        ]);
        $this->assertDatabaseHas('transactions', [
            'user_id' => $customer->id,
            'shipping_recipient' => 'Alamat Tester',
        ]);
        $this->assertSame('Penerima Lama', $customer->fresh()->address_recipient);
    }

    public function test_customer_can_make_a_new_address_the_default_address(): void
    {
        $customer = User::factory()->create();
        $defaultAddress = CustomerAddress::factory()->for($customer)->create([
            'recipient' => 'Alamat Lama',
            'is_default' => true,
        ]);
        $product = Product::factory()->create(['stock' => 2]);

        $this->actingAs($customer)
            ->post(route('transactions.store', $product), [
                ...$this->addressPayload(),
                'make_default' => '1',
                'quantity' => 1,
                'payment_method' => Transaction::PAYMENT_METHOD_COD,
            ])
            ->assertRedirect(route('transactions.show', 1));

        $this->assertDatabaseHas('customer_addresses', [
            'id' => $defaultAddress->id,
            'is_default' => false,
        ]);
        $this->assertDatabaseHas('customer_addresses', [
            'user_id' => $customer->id,
            'recipient' => 'Alamat Tester',
            'is_default' => true,
        ]);
        $this->assertSame('Alamat Tester', $customer->fresh()->address_recipient);
    }

    public function test_customer_cannot_use_another_customers_saved_address(): void
    {
        $customer = User::factory()->create();
        $otherCustomer = User::factory()->create();
        $otherAddress = CustomerAddress::factory()->for($otherCustomer)->create();
        $product = Product::factory()->create(['stock' => 2]);

        $this->actingAs($customer)
            ->post(route('transactions.store', $product), [
                'quantity' => 1,
                'payment_method' => Transaction::PAYMENT_METHOD_COD,
                'address_mode' => 'saved',
                'address_id' => $otherAddress->id,
            ])
            ->assertSessionHasErrors(['address_id']);

        $this->assertSame(2, $product->fresh()->stock);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_customer_can_place_a_qris_order_with_the_configured_merchant_qr(): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create(['stock' => 3]);

        $response = $this->actingAs($customer)
            ->post(route('transactions.store', $product), [
                ...$this->addressPayload(),
                'quantity' => 1,
                'payment_method' => Transaction::PAYMENT_METHOD_QRIS,
            ]);

        $response->assertRedirect(route('transactions.show', 1))
            ->assertSessionHas('status', 'Pesanan dibuat. Silakan bayar dengan QRIS dan unggah bukti pembayaran.');
        $this->assertSame(2, $product->fresh()->stock);
        $this->assertDatabaseHas('transactions', [
            'user_id' => $customer->id,
            'product_id' => $product->id,
            'payment_method' => Transaction::PAYMENT_METHOD_QRIS,
            'payment_status' => Transaction::PAYMENT_STATUS_AWAITING,
            'status' => Transaction::STATUS_AWAITING_PAYMENT,
        ]);
    }

    public function test_checkout_form_is_available_on_the_product_detail_page(): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create(['stock' => 3]);

        $this->actingAs($customer)
            ->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('formaction="'.route('transactions.checkout', $product).'"', false)
            ->assertSee('action="'.route('cart.store', $product).'"', false)
            ->assertSee('name="quantity"', false)
            ->assertSee('Beli langsung')
            ->assertSee('Masukkan ke Keranjang');
    }

    public function test_guest_cannot_purchase_a_product(): void
    {
        $product = Product::factory()->create(['stock' => 3]);

        $this->post(route('transactions.store', $product), [
            ...$this->addressPayload(),
            'quantity' => 1,
            'payment_method' => Transaction::PAYMENT_METHOD_COD,
        ])->assertRedirect(route('login.index'));

        $this->assertSame(3, $product->fresh()->stock);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_administrator_cannot_purchase_a_product(): void
    {
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $product = Product::factory()->create(['stock' => 3]);

        $this->actingAs($administrator)
            ->post(route('transactions.store', $product), [
                ...$this->addressPayload(),
                'quantity' => 1,
                'payment_method' => Transaction::PAYMENT_METHOD_COD,
            ])
            ->assertForbidden();

        $this->assertSame(3, $product->fresh()->stock);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_purchase_fails_when_requested_quantity_exceeds_current_stock(): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create(['stock' => 2]);

        $response = $this->actingAs($customer)
            ->post(route('transactions.store', $product), [
                ...$this->addressPayload(),
                'quantity' => 3,
                'payment_method' => Transaction::PAYMENT_METHOD_COD,
            ]);

        $response->assertSessionHasErrors([
            'quantity' => 'Stok produk tersisa 2 unit.',
        ]);
        $this->assertSame(2, $product->fresh()->stock);
        $this->assertDatabaseCount('transactions', 0);
    }

    #[DataProvider('invalidQuantities')]
    public function test_purchase_requires_a_positive_integer_quantity(mixed $quantity): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create(['stock' => 5]);

        $response = $this->actingAs($customer)
            ->post(route('transactions.store', $product), [
                ...$this->addressPayload(),
                'quantity' => $quantity,
                'payment_method' => Transaction::PAYMENT_METHOD_COD,
            ]);

        $response->assertSessionHasErrors(['quantity']);
        $this->assertSame(5, $product->fresh()->stock);
        $this->assertDatabaseCount('transactions', 0);
    }

    public static function invalidQuantities(): array
    {
        return [
            'zero' => [0],
            'negative' => [-1],
            'fraction' => ['1.5'],
        ];
    }

    public function test_purchase_rejects_a_total_that_would_overflow_integer_storage(): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create([
            'stock' => 10000,
            'price' => 999999999999999,
        ]);

        $response = $this->actingAs($customer)
            ->post(route('transactions.store', $product), [
                ...$this->addressPayload(),
                'quantity' => 10000,
                'payment_method' => Transaction::PAYMENT_METHOD_COD,
            ]);

        $response->assertSessionHasErrors(['quantity']);
        $this->assertSame(10000, $product->fresh()->stock);
        $this->assertDatabaseCount('transactions', 0);
    }

    /**
     * @return array<string, string>
     */
    private function addressPayload(): array
    {
        return [
            'address_mode' => 'new',
            'shipping_recipient' => 'Alamat Tester',
            'shipping_phone' => '08123456789',
            'shipping_province' => 'JAWA BARAT',
            'shipping_city' => 'KOTA BANDUNG',
            'shipping_district' => 'COBLONG',
            'shipping_postal_code' => '40132',
            'shipping_street' => 'Jalan Tahu Nomor 1',
            'shipping_address_details' => 'Dekat toko tahu',
            'shipping_label' => 'home',
        ];
    }
}
