<?php

namespace Tests\Feature;

use App\Models\DeliveryAssignment;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTransactionManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_transaction_management(): void
    {
        $response = $this->get(route('admin.transactions.index'));

        $response->assertRedirect(route('login.index'));
    }

    public function test_customer_cannot_view_transaction_management(): void
    {
        $customer = User::factory()->create();

        $response = $this->actingAs($customer)->get(route('admin.transactions.index'));

        $response->assertForbidden();
    }

    public function test_customer_cannot_advance_a_transaction(): void
    {
        $customer = User::factory()->create();
        $transaction = Transaction::factory()->create();

        $response = $this->actingAs($customer)
            ->patch(route('admin.transactions.advance', $transaction), [
                'current_status' => Transaction::STATUS_PENDING,
            ]);

        $response->assertForbidden();
        $this->assertSame(Transaction::STATUS_PENDING, $transaction->fresh()->status);
    }

    public function test_administrator_can_view_transaction_details(): void
    {
        $customer = User::factory()->create([
            'name' => 'Pelanggan Contoh',
            'email' => 'pelanggan@example.com',
        ]);
        $product = Product::factory()->create();
        $transaction = Transaction::factory()
            ->for($customer)
            ->for($product)
            ->create([
                'customer_name' => 'Pelanggan Contoh',
                'customer_email' => 'pelanggan@example.com',
                'product_name' => 'Ampas Tahu',
                'quantity' => 2,
                'unit_price' => 40000,
                'total_amount' => 80000,
                'shipping_recipient' => 'Pelanggan Contoh',
                'shipping_phone' => '08123456789',
                'shipping_province' => 'JAWA BARAT',
                'shipping_city' => 'KOTA BANDUNG',
                'shipping_district' => 'COBLONG',
                'shipping_postal_code' => '40132',
                'shipping_street' => 'Jalan Tahu Nomor 1',
            ]);
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);

        $response = $this->actingAs($administrator)->get(route('admin.transactions.index'));

        $response->assertOk()
            ->assertSee('#'.$transaction->id)
            ->assertSee('Pelanggan Contoh')
            ->assertSee('pelanggan@example.com')
            ->assertSee('Ampas Tahu')
            ->assertSee('2 unit')
            ->assertSee('Rp40.000')
            ->assertSee('Rp80.000')
            ->assertSee('Jalan Tahu Nomor 1')
            ->assertSee('08123456789')
            ->assertSee('Menunggu diproses')
            ->assertSee('Mulai proses');
    }

    public function test_administrator_can_assign_courier_and_customer_can_confirm_receipt_after_delivery(): void
    {
        $this->travelTo(Carbon::parse('2026-12-13 15:34:11'));
        Storage::fake('local');

        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $customer = User::factory()->create();
        $courier = User::factory()->create([
            'role' => User::ROLE_COURIER,
        ]);
        Transaction::factory()->for($customer)->create();
        $transaction = Transaction::factory()->for($customer)->create();

        $this->actingAs($administrator)
            ->patch(route('admin.transactions.advance', $transaction), [
                'current_status' => Transaction::STATUS_PENDING,
            ])
            ->assertRedirect(route('admin.transactions.index'))
            ->assertSessionHas(
                'status',
                'Pesanan #'.$transaction->id.' mulai dikemas.',
            );
        $this->assertSame(Transaction::STATUS_PROCESSING, $transaction->fresh()->status);

        $this->post(route('admin.transactions.assign-courier', $transaction), [
            'courier_user_id' => $courier->id,
        ])
            ->assertRedirect(route('admin.transactions.index'))
            ->assertSessionHas('status', 'Pengantaran transaksi #'.$transaction->id.' ditawarkan kepada '.$courier->name.'.');

        $assignment = $transaction->deliveryAssignments()->sole();
        $this->assertSame(DeliveryAssignment::STATUS_PENDING, $assignment->status);
        $this->assertSame(Transaction::STATUS_PROCESSING, $transaction->fresh()->status);

        $this->get(route('admin.transactions.index'))
            ->assertOk()
            ->assertSee('Dikemas')
            ->assertSee('Menunggu proses kurir '.$courier->name.'.');

        $this->actingAs($courier)
            ->patch(route('courier.deliveries.accept', $assignment))
            ->assertRedirect(route('courier.deliveries.index'))
            ->assertSessionHas('status', 'Pengantaran pesanan #'.$transaction->id.' berhasil diterima.');

        $this->assertSame(Transaction::STATUS_SHIPPED, $transaction->fresh()->status);
        $expectedTrackingNumber = sprintf(
            'CUS%05d-ORD00002-20261213-153411',
            $customer->id,
        );
        $this->assertSame($expectedTrackingNumber, $transaction->fresh()->tracking_number);

        $this->actingAs($administrator)
            ->get(route('admin.transactions.index'))
            ->assertSee('Dikirim')
            ->assertSee($expectedTrackingNumber)
            ->assertSee('Diterima kurir');

        $this->actingAs($courier)
            ->post(route('courier.deliveries.complete', $assignment), [
                'delivery_proof' => UploadedFile::fake()->image('bukti.jpg'),
                'cod_payment_collected' => '1',
            ])
            ->assertRedirect(route('courier.deliveries.index'))
            ->assertSessionHas('status', 'Bukti pengiriman pesanan #'.$transaction->id.' berhasil dikirim ke admin.');

        $this->assertSame(Transaction::STATUS_DELIVERED, $transaction->fresh()->status);
        $this->assertSame(Transaction::PAYMENT_STATUS_PAID, $transaction->fresh()->payment_status);
        Storage::disk('local')->assertExists($assignment->fresh()->proof_path);
        $this->assertSame(
            ['courier_accepted', 'delivery_completed'],
            $administrator->notifications()->orderBy('created_at')->get()->pluck('data.event')->all(),
        );

        $this->actingAs($customer)
            ->post(route('transactions.confirm-receipt', $transaction))
            ->assertRedirect(route('transactions.show', $transaction))
            ->assertSessionHas(
                'status',
                'Penerimaan dikonfirmasi. Pesanan selesai dan dana ditandai siap dilepaskan.',
            );
        $this->assertSame(Transaction::STATUS_COMPLETED, $transaction->fresh()->status);
        $this->assertSame(Transaction::PAYMENT_STATUS_PAID, $transaction->fresh()->payment_status);
        $this->assertNotNull($transaction->fresh()->funds_released_at);
    }

    public function test_stale_status_cannot_advance_a_transaction_twice(): void
    {
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $transaction = Transaction::factory()->create();

        $this->actingAs($administrator)
            ->patch(route('admin.transactions.advance', $transaction), [
                'current_status' => Transaction::STATUS_PENDING,
            ])
            ->assertRedirect(route('admin.transactions.index'));

        $this->patch(route('admin.transactions.advance', $transaction), [
            'current_status' => Transaction::STATUS_PENDING,
        ])
            ->assertSessionHasErrors([
                'transaction' => 'Status transaksi sudah berubah. Muat ulang halaman sebelum melanjutkan.',
            ]);
        $this->assertSame(Transaction::STATUS_PROCESSING, $transaction->fresh()->status);
    }
}
