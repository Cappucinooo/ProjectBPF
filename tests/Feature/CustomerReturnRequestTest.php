<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\TransactionReturnRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomerReturnRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_submit_a_return_request_with_private_evidence_before_confirming_receipt(): void
    {
        Storage::fake('local');
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $customer = User::factory()->create();
        $transaction = Transaction::factory()->for($customer)->create([
            'status' => Transaction::STATUS_DELIVERED,
        ]);

        $this->actingAs($customer)
            ->get(route('transactions.show', $transaction))
            ->assertOk()
            ->assertSee('Ajukan pengembalian')
            ->assertSee('Konfirmasi pesanan diterima');

        $this->post(route('transactions.return-requests.store', $transaction), [
            'reason' => 'Barang yang diterima berbeda dengan pesanan.',
            'evidence' => UploadedFile::fake()->image('bukti.jpg'),
        ])
            ->assertRedirect(route('transactions.show', $transaction))
            ->assertSessionHas('status', 'Pengajuan pengembalian terkirim dan menunggu keputusan admin.');

        $returnRequest = $transaction->returnRequest()->sole();
        $this->assertSame(TransactionReturnRequest::STATUS_PENDING, $returnRequest->status);
        $this->assertSame('Barang yang diterima berbeda dengan pesanan.', $returnRequest->reason);
        $this->assertDatabaseHas('transaction_status_histories', [
            'transaction_id' => $transaction->id,
            'title' => 'Pelanggan mengajukan pengembalian',
        ]);
        Storage::disk('local')->assertExists($returnRequest->evidence_path);

        $notification = $administrator->notifications()->sole();
        $this->assertSame('return_requested', $notification->data['event']);
        $this->assertSame($transaction->id, $notification->data['transaction_id']);

        $this->actingAs($administrator)
            ->get(route('admin.transactions.return-requests.proof', $returnRequest))
            ->assertDownload('bukti-pengembalian-'.$transaction->id.'.jpg');

        $this->actingAs($customer)
            ->get(route('admin.transactions.return-requests.proof', $returnRequest))
            ->assertForbidden();

        $this->get(route('transactions.show', $transaction))
            ->assertOk()
            ->assertSee('Pengajuan pengembalian sedang ditinjau admin.')
            ->assertDontSee('Ajukan pengembalian');

        $this->post(route('transactions.confirm-receipt', $transaction))
            ->assertSessionHasErrors([
                'transaction' => 'Selesaikan pengajuan pengembalian dengan admin sebelum mengonfirmasi pesanan.',
            ]);

        $this->assertSame(Transaction::STATUS_DELIVERED, $transaction->fresh()->status);
        $this->assertNull($transaction->fresh()->funds_released_at);
    }

    public function test_customer_cannot_request_a_return_for_another_customers_order(): void
    {
        $customer = User::factory()->create();
        $otherCustomer = User::factory()->create();
        $transaction = Transaction::factory()->for($otherCustomer)->create([
            'status' => Transaction::STATUS_DELIVERED,
        ]);

        $this->actingAs($customer)
            ->post(route('transactions.return-requests.store', $transaction), [
                'reason' => 'Pesanan tidak sesuai.',
            ])
            ->assertNotFound();

        $this->assertDatabaseCount('transaction_return_requests', 0);
    }

    public function test_return_request_requires_the_order_to_be_delivered(): void
    {
        $customer = User::factory()->create();
        $transaction = Transaction::factory()->for($customer)->create([
            'status' => Transaction::STATUS_SHIPPED,
        ]);

        $this->actingAs($customer)
            ->post(route('transactions.return-requests.store', $transaction), [
                'reason' => 'Pesanan tidak sesuai.',
            ])
            ->assertSessionHasErrors([
                'transaction' => 'Pengembalian hanya dapat diajukan sebelum pesanan dikonfirmasi selesai.',
            ]);

        $this->assertDatabaseCount('transaction_return_requests', 0);
    }

    public function test_return_request_requires_a_reason(): void
    {
        $customer = User::factory()->create();
        $transaction = Transaction::factory()->for($customer)->create([
            'status' => Transaction::STATUS_DELIVERED,
        ]);

        $this->actingAs($customer)
            ->post(route('transactions.return-requests.store', $transaction), [
                'reason' => '',
            ])
            ->assertSessionHasErrors([
                'reason' => 'Alasan pengembalian wajib diisi.',
            ]);

        $this->assertDatabaseCount('transaction_return_requests', 0);
    }

    public function test_return_evidence_rejects_non_image_uploads(): void
    {
        Storage::fake('local');
        $customer = User::factory()->create();
        $transaction = Transaction::factory()->for($customer)->create([
            'status' => Transaction::STATUS_DELIVERED,
        ]);

        $this->actingAs($customer)
            ->post(route('transactions.return-requests.store', $transaction), [
                'reason' => 'Barang yang diterima berbeda.',
                'evidence' => UploadedFile::fake()->create('catatan.txt', 10, 'text/plain'),
            ])
            ->assertSessionHasErrors([
                'evidence' => 'Bukti pengembalian harus berupa gambar.',
            ]);

        $this->assertDatabaseCount('transaction_return_requests', 0);
        Storage::disk('local')->assertDirectoryEmpty('return-request-evidence');
    }

    public function test_customer_cannot_submit_a_second_return_request_for_the_same_order(): void
    {
        $customer = User::factory()->create();
        $transaction = Transaction::factory()->for($customer)->create([
            'status' => Transaction::STATUS_DELIVERED,
        ]);
        TransactionReturnRequest::factory()
            ->for($transaction)
            ->create();

        $this->actingAs($customer)
            ->post(route('transactions.return-requests.store', $transaction), [
                'reason' => 'Pengajuan kedua.',
            ])
            ->assertSessionHasErrors([
                'transaction' => 'Pengajuan pengembalian untuk pesanan ini sudah tercatat.',
            ]);

        $this->assertDatabaseCount('transaction_return_requests', 1);
    }

    public function test_administrator_can_approve_a_return_request_and_prevent_receipt_confirmation(): void
    {
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $customer = User::factory()->create();
        $transaction = Transaction::factory()->for($customer)->create([
            'status' => Transaction::STATUS_DELIVERED,
        ]);
        $returnRequest = TransactionReturnRequest::factory()
            ->for($transaction)
            ->create([
                'reason' => 'Barang yang diterima berbeda.',
            ]);

        $this->actingAs($administrator)
            ->get(route('admin.transactions.index'))
            ->assertOk()
            ->assertSee('Barang yang diterima berbeda.')
            ->assertSee('Setujui pengembalian')
            ->assertSee('Tolak pengembalian');

        $this->actingAs($administrator)
            ->patch(route('admin.transactions.return-requests.approve', $returnRequest))
            ->assertRedirect(route('admin.transactions.index'))
            ->assertSessionHas(
                'status',
                'Pengajuan pengembalian pesanan #'.$transaction->id.' disetujui.',
            );

        $this->assertDatabaseHas('transaction_return_requests', [
            'id' => $returnRequest->id,
            'status' => TransactionReturnRequest::STATUS_APPROVED,
            'reviewed_by_user_id' => $administrator->id,
        ]);
        $this->assertSame(Transaction::STATUS_DELIVERED, $transaction->fresh()->status);

        $this->actingAs($customer)
            ->post(route('transactions.confirm-receipt', $transaction))
            ->assertSessionHasErrors([
                'transaction' => 'Selesaikan pengajuan pengembalian dengan admin sebelum mengonfirmasi pesanan.',
            ]);
    }

    public function test_administrator_can_reject_a_return_request_and_customer_can_confirm_receipt(): void
    {
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $customer = User::factory()->create();
        $transaction = Transaction::factory()->for($customer)->create([
            'status' => Transaction::STATUS_DELIVERED,
        ]);
        $returnRequest = TransactionReturnRequest::factory()
            ->for($transaction)
            ->create();

        $this->actingAs($administrator)
            ->patch(route('admin.transactions.return-requests.reject', $returnRequest), [
                'admin_response' => '',
            ])
            ->assertSessionHasErrors([
                'admin_response' => 'Alasan penolakan wajib diisi.',
            ]);

        $this->assertSame(TransactionReturnRequest::STATUS_PENDING, $returnRequest->fresh()->status);

        $this->actingAs($administrator)
            ->patch(route('admin.transactions.return-requests.reject', $returnRequest), [
                'admin_response' => 'Pesanan sesuai dengan rincian pembelian.',
            ])
            ->assertRedirect(route('admin.transactions.index'))
            ->assertSessionHas(
                'status',
                'Pengajuan pengembalian pesanan #'.$transaction->id.' ditolak.',
            );

        $this->assertDatabaseHas('transaction_return_requests', [
            'id' => $returnRequest->id,
            'status' => TransactionReturnRequest::STATUS_REJECTED,
            'admin_response' => 'Pesanan sesuai dengan rincian pembelian.',
        ]);
        $this->assertNotNull($returnRequest->fresh()->reviewed_at);

        $this->actingAs($customer)
            ->post(route('transactions.confirm-receipt', $transaction))
            ->assertRedirect(route('transactions.show', $transaction));

        $this->assertSame(Transaction::STATUS_COMPLETED, $transaction->fresh()->status);
    }

    public function test_customer_cannot_review_a_return_request(): void
    {
        $customer = User::factory()->create();
        $transaction = Transaction::factory()->for($customer)->create([
            'status' => Transaction::STATUS_DELIVERED,
        ]);
        $returnRequest = TransactionReturnRequest::factory()
            ->for($transaction)
            ->create();

        $this->actingAs($customer)
            ->patch(route('admin.transactions.return-requests.approve', $returnRequest))
            ->assertForbidden();

        $this->assertSame(TransactionReturnRequest::STATUS_PENDING, $returnRequest->fresh()->status);
    }
}
