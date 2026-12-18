<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomerOrderLifecycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_qris_order_requires_admin_payment_verification_before_processing(): void
    {
        config(['payment.qris_image' => 'assets-admin/img/qris-merchant.jpeg']);
        Storage::fake('local');
        $customer = User::factory()->create();
        $product = Product::factory()->create(['stock' => 3, 'price' => 20000]);

        $this->actingAs($customer)
            ->post(route('transactions.store', $product), [
                ...$this->addressPayload(),
                'quantity' => 2,
                'payment_method' => Transaction::PAYMENT_METHOD_QRIS,
            ])
            ->assertRedirect(route('transactions.show', 1));

        $transaction = Transaction::query()->firstOrFail();
        $this->assertSame(Transaction::STATUS_AWAITING_PAYMENT, $transaction->status);
        $this->assertSame(Transaction::PAYMENT_STATUS_AWAITING, $transaction->payment_status);
        $this->assertSame(1, $product->fresh()->stock);

        $this->actingAs($customer)
            ->post(route('transactions.upload-payment-proof', $transaction), [
                'payment_proof' => UploadedFile::fake()->image('qris-proof.png'),
            ])
            ->assertRedirect(route('transactions.show', $transaction));

        $transaction->refresh();
        $this->assertNotNull($transaction->payment_proof_path);
        Storage::disk('local')->assertExists($transaction->payment_proof_path);
        $this->assertSame(Transaction::STATUS_AWAITING_PAYMENT, $transaction->status);
        $this->actingAs($customer)
            ->get(route('transactions.payment-proof', $transaction))
            ->assertOk();
        $this->get(route('transactions.show', $transaction))
            ->assertOk()
            ->assertSee('Rincian status pesanan')
            ->assertSee('Menunggu pembayaran QRIS')
            ->assertSee(
                'src="'.asset('assets-admin/img/qris-merchant.jpeg').'"',
                false,
            );

        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $this->actingAs($administrator)
            ->patch(route('admin.transactions.verify-payment', $transaction))
            ->assertRedirect(route('admin.transactions.index'));

        $transaction->refresh();
        $this->assertSame(Transaction::STATUS_PENDING, $transaction->status);
        $this->assertSame(Transaction::PAYMENT_STATUS_PAID, $transaction->payment_status);
        $this->assertNotNull($transaction->payment_verified_at);
        $this->assertDatabaseHas('transaction_status_histories', [
            'transaction_id' => $transaction->id,
            'title' => 'Pembayaran QRIS dikonfirmasi',
        ]);
    }

    public function test_customer_can_cancel_an_unpaid_qris_order_and_restore_reserved_stock(): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create(['stock' => 4]);
        $transaction = Transaction::factory()->for($customer)->for($product)->create([
            'quantity' => 2,
            'payment_method' => Transaction::PAYMENT_METHOD_QRIS,
            'payment_status' => Transaction::PAYMENT_STATUS_AWAITING,
            'status' => Transaction::STATUS_AWAITING_PAYMENT,
        ]);
        $product->decrement('stock', 2);

        $this->actingAs($customer)
            ->post(route('transactions.cancel', $transaction))
            ->assertRedirect(route('transactions.show', $transaction));

        $this->assertSame(Transaction::STATUS_CANCELLED, $transaction->fresh()->status);
        $this->assertSame(4, $product->fresh()->stock);
        $this->assertDatabaseHas('transaction_status_histories', [
            'transaction_id' => $transaction->id,
            'title' => 'Pesanan dibatalkan',
        ]);
    }

    public function test_customer_can_cancel_an_unpaid_multi_item_qris_order_and_restore_all_reserved_stock(): void
    {
        $customer = User::factory()->create();
        $firstProduct = Product::factory()->create(['stock' => 5, 'price' => 12000]);
        $secondProduct = Product::factory()->create(['stock' => 4, 'price' => 8000]);
        $transaction = Transaction::factory()->for($customer)->for($firstProduct)->create([
            'quantity' => 5,
            'unit_price' => 12000,
            'total_amount' => 48000,
            'payment_method' => Transaction::PAYMENT_METHOD_QRIS,
            'payment_status' => Transaction::PAYMENT_STATUS_AWAITING,
            'status' => Transaction::STATUS_AWAITING_PAYMENT,
        ]);
        TransactionItem::factory()->for($transaction)->for($firstProduct)->create([
            'product_name' => $firstProduct->name,
            'quantity' => 2,
            'unit_price' => 12000,
            'total_amount' => 24000,
        ]);
        TransactionItem::factory()->for($transaction)->for($secondProduct)->create([
            'product_name' => $secondProduct->name,
            'quantity' => 3,
            'unit_price' => 8000,
            'total_amount' => 24000,
        ]);
        $firstProduct->decrement('stock', 2);
        $secondProduct->decrement('stock', 3);

        $this->actingAs($customer)
            ->post(route('transactions.cancel', $transaction))
            ->assertRedirect(route('transactions.show', $transaction));

        $this->assertSame(Transaction::STATUS_CANCELLED, $transaction->fresh()->status);
        $this->assertSame(5, $firstProduct->fresh()->stock);
        $this->assertSame(4, $secondProduct->fresh()->stock);
    }

    public function test_customer_cannot_cancel_a_qris_order_after_submitting_payment_proof(): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create(['stock' => 3]);
        $transaction = Transaction::factory()->for($customer)->for($product)->create([
            'quantity' => 1,
            'payment_method' => Transaction::PAYMENT_METHOD_QRIS,
            'payment_status' => Transaction::PAYMENT_STATUS_AWAITING,
            'status' => Transaction::STATUS_AWAITING_PAYMENT,
            'payment_proof_path' => 'payment-proofs/proof.png',
        ]);
        $product->decrement('stock', 1);

        $this->actingAs($customer)
            ->post(route('transactions.cancel', $transaction))
            ->assertSessionHasErrors([
                'transaction' => 'Pesanan tidak dapat dibatalkan setelah bukti pembayaran dikirim.',
            ]);

        $this->assertSame(Transaction::STATUS_AWAITING_PAYMENT, $transaction->fresh()->status);
        $this->assertSame(2, $product->fresh()->stock);
    }

    public function test_customer_cannot_view_another_customers_order_details_or_payment_proof(): void
    {
        $customer = User::factory()->create();
        $otherCustomer = User::factory()->create();
        $transaction = Transaction::factory()->for($otherCustomer)->create([
            'status' => Transaction::STATUS_AWAITING_PAYMENT,
            'payment_method' => Transaction::PAYMENT_METHOD_QRIS,
            'payment_status' => Transaction::PAYMENT_STATUS_AWAITING,
            'payment_proof_path' => 'payment-proofs/private.png',
        ]);

        Storage::fake('local');
        Storage::disk('local')->put('payment-proofs/private.png', 'private proof');

        $this->actingAs($customer)
            ->get(route('transactions.show', $transaction))
            ->assertNotFound();

        $this->get(route('transactions.payment-proof', $transaction))
            ->assertNotFound();
    }

    public function test_administrator_cannot_confirm_qris_payment_without_a_proof(): void
    {
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $transaction = Transaction::factory()->create([
            'status' => Transaction::STATUS_AWAITING_PAYMENT,
            'payment_method' => Transaction::PAYMENT_METHOD_QRIS,
            'payment_status' => Transaction::PAYMENT_STATUS_AWAITING,
        ]);

        $this->actingAs($administrator)
            ->patch(route('admin.transactions.verify-payment', $transaction))
            ->assertSessionHasErrors([
                'transaction' => 'Pembayaran QRIS belum memiliki bukti yang dapat diverifikasi.',
            ]);

        $this->assertSame(Transaction::STATUS_AWAITING_PAYMENT, $transaction->fresh()->status);
        $this->assertSame(Transaction::PAYMENT_STATUS_AWAITING, $transaction->fresh()->payment_status);
    }

    public function test_administrator_cannot_process_an_unpaid_qris_transaction(): void
    {
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $transaction = Transaction::factory()->create([
            'status' => Transaction::STATUS_PENDING,
            'payment_method' => Transaction::PAYMENT_METHOD_QRIS,
            'payment_status' => Transaction::PAYMENT_STATUS_AWAITING,
        ]);

        $this->actingAs($administrator)
            ->patch(route('admin.transactions.advance', $transaction), [
                'current_status' => Transaction::STATUS_PENDING,
            ])
            ->assertSessionHasErrors([
                'transaction' => 'Pesanan QRIS hanya dapat diproses setelah pembayaran dikonfirmasi.',
            ]);

        $this->assertSame(Transaction::STATUS_PENDING, $transaction->fresh()->status);
    }

    public function test_administrator_can_reject_payment_proof_for_customer_resubmission(): void
    {
        Storage::fake('local');
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $proofPath = UploadedFile::fake()
            ->image('proof.png')
            ->store('payment-proofs', 'local');
        $transaction = Transaction::factory()->create([
            'status' => Transaction::STATUS_AWAITING_PAYMENT,
            'payment_method' => Transaction::PAYMENT_METHOD_QRIS,
            'payment_status' => Transaction::PAYMENT_STATUS_AWAITING,
            'payment_proof_path' => $proofPath,
        ]);

        $this->actingAs($administrator)
            ->patch(route('admin.transactions.reject-payment', $transaction))
            ->assertRedirect(route('admin.transactions.index'));

        $this->assertNull($transaction->fresh()->payment_proof_path);
        $this->assertSame(Transaction::STATUS_AWAITING_PAYMENT, $transaction->fresh()->status);
        Storage::disk('local')->assertMissing($proofPath);
        $this->assertDatabaseHas('transaction_status_histories', [
            'transaction_id' => $transaction->id,
            'title' => 'Bukti pembayaran ditolak',
        ]);
    }

    public function test_customer_cannot_confirm_receipt_before_delivery_is_recorded(): void
    {
        $customer = User::factory()->create();
        $transaction = Transaction::factory()->for($customer)->create([
            'status' => Transaction::STATUS_PROCESSING,
        ]);

        $this->actingAs($customer)
            ->post(route('transactions.confirm-receipt', $transaction))
            ->assertSessionHasErrors([
                'transaction' => 'Pesanan belum dapat dikonfirmasi diterima.',
            ]);

        $this->assertSame(Transaction::STATUS_PROCESSING, $transaction->fresh()->status);
        $this->assertNull($transaction->fresh()->funds_released_at);
    }

    /**
     * @return array<string, string>
     */
    private function addressPayload(): array
    {
        return [
            'address_mode' => 'new',
            'shipping_recipient' => 'Pelanggan QRIS',
            'shipping_phone' => '08123456789',
            'shipping_province' => 'JAWA BARAT',
            'shipping_city' => 'KOTA BANDUNG',
            'shipping_district' => 'COBLONG',
            'shipping_postal_code' => '40132',
            'shipping_street' => 'Jalan QRIS Nomor 1',
            'shipping_label' => 'home',
            'distance_km' => 3,
        ];
    }
}
