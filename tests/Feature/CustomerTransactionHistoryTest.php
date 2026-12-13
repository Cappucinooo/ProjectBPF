<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\TransactionReturnRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerTransactionHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_sees_only_their_purchases_and_each_current_status(): void
    {
        $customer = User::factory()->create();
        $otherCustomer = User::factory()->create();

        Transaction::factory()->for($customer)->create([
            'product_name' => 'Tahu Menunggu',
            'status' => Transaction::STATUS_PENDING,
        ]);
        Transaction::factory()->for($customer)->create([
            'product_name' => 'Tahu Diproses',
            'status' => Transaction::STATUS_PROCESSING,
        ]);
        Transaction::factory()->for($customer)->create([
            'product_name' => 'Tahu Selesai',
            'status' => Transaction::STATUS_COMPLETED,
        ]);
        $pendingReturnTransaction = Transaction::factory()->for($customer)->create([
            'product_name' => 'Tahu Pengembalian Menunggu',
            'status' => Transaction::STATUS_DELIVERED,
        ]);
        TransactionReturnRequest::factory()
            ->for($pendingReturnTransaction)
            ->create();
        $approvedReturnTransaction = Transaction::factory()->for($customer)->create([
            'product_name' => 'Tahu Pengembalian Disetujui',
            'status' => Transaction::STATUS_DELIVERED,
        ]);
        TransactionReturnRequest::factory()
            ->for($approvedReturnTransaction)
            ->create([
                'status' => TransactionReturnRequest::STATUS_APPROVED,
            ]);
        Transaction::factory()->for($otherCustomer)->create([
            'product_name' => 'Pesanan Pelanggan Lain',
        ]);

        $response = $this->actingAs($customer)->get(route('transactions.mine'));

        $response->assertOk()
            ->assertSee('Pesanan Saya')
            ->assertSee('Tahu Menunggu')
            ->assertSee('Menunggu diproses')
            ->assertSee('Tahu Diproses')
            ->assertSee('Dikemas')
            ->assertSee('Tahu Selesai')
            ->assertSee('Selesai')
            ->assertSee('Tahu Pengembalian Menunggu')
            ->assertSee('Pengembalian menunggu keputusan')
            ->assertSee('Tahu Pengembalian Disetujui')
            ->assertSee('Pengembalian disetujui')
            ->assertDontSee('Tiba, konfirmasi penerimaan')
            ->assertDontSee('Pesanan Pelanggan Lain');
    }

    public function test_customer_without_orders_sees_an_empty_state(): void
    {
        $customer = User::factory()->create();

        $response = $this->actingAs($customer)->get(route('transactions.mine'));

        $response->assertOk()
            ->assertSee('Belum ada pesanan.')
            ->assertSee('Lihat produk');
    }

    public function test_customer_order_number_starts_at_one_and_matches_the_order_detail(): void
    {
        $otherCustomer = User::factory()->create();
        Transaction::factory()->for($otherCustomer)->count(5)->create();

        $customer = User::factory()->create();
        $transaction = Transaction::factory()->for($customer)->create();

        $this->assertGreaterThan(1, $transaction->id);

        $this->actingAs($customer)
            ->get(route('transactions.mine'))
            ->assertOk()
            ->assertSee('#1')
            ->assertDontSee('#6');

        $this->get(route('transactions.show', $transaction))
            ->assertOk()
            ->assertSee('Pesanan #1')
            ->assertDontSee('Pesanan #6');
    }

    public function test_guest_is_redirected_from_customer_order_history(): void
    {
        $response = $this->get(route('transactions.mine'));

        $response->assertRedirect(route('login.index'));
    }

    public function test_administrator_cannot_view_customer_order_history(): void
    {
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);

        $response = $this->actingAs($administrator)->get(route('transactions.mine'));

        $response->assertForbidden();
    }
}
