<?php

namespace Tests\Feature;

use App\Models\DeliveryAssignment;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CourierDeliveryWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_cannot_access_the_courier_portal(): void
    {
        $customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->actingAs($customer)
            ->get(route('courier.deliveries.index'))
            ->assertForbidden();
    }

    public function test_courier_cannot_view_or_accept_an_assignment_for_another_courier(): void
    {
        $assignedCourier = User::factory()->create([
            'role' => User::ROLE_COURIER,
        ]);
        $otherCourier = User::factory()->create([
            'role' => User::ROLE_COURIER,
        ]);
        $transaction = Transaction::factory()->create([
            'status' => Transaction::STATUS_PROCESSING,
        ]);
        $assignment = $transaction->deliveryAssignments()->create([
            'courier_user_id' => $assignedCourier->id,
            'courier_name' => $assignedCourier->name,
            'status' => DeliveryAssignment::STATUS_PENDING,
        ]);

        $this->actingAs($otherCourier)
            ->get(route('courier.deliveries.index'))
            ->assertOk()
            ->assertDontSee('Pesanan #'.$transaction->id);

        $this->patch(route('courier.deliveries.accept', $assignment))
            ->assertNotFound();

        $this->assertSame(DeliveryAssignment::STATUS_PENDING, $assignment->fresh()->status);
        $this->assertSame(Transaction::STATUS_PROCESSING, $transaction->fresh()->status);
    }

    public function test_administrator_can_reassign_a_rejected_delivery_and_receives_a_notification(): void
    {
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $customer = User::factory()->create();
        $firstCourier = User::factory()->create([
            'role' => User::ROLE_COURIER,
        ]);
        $secondCourier = User::factory()->create([
            'role' => User::ROLE_COURIER,
        ]);
        $transaction = Transaction::factory()->for($customer)->create([
            'status' => Transaction::STATUS_PROCESSING,
        ]);

        $this->actingAs($administrator)
            ->post(route('admin.transactions.assign-courier', $transaction), [
                'courier_user_id' => $firstCourier->id,
            ])
            ->assertRedirect(route('admin.transactions.index'));

        $firstAssignment = $transaction->deliveryAssignments()->sole();

        $this->actingAs($firstCourier)
            ->patch(route('courier.deliveries.reject', $firstAssignment), [
                'rejection_reason' => 'Area pengantaran sedang tidak tersedia.',
            ])
            ->assertRedirect(route('courier.deliveries.index'));

        $this->assertSame(DeliveryAssignment::STATUS_REJECTED, $firstAssignment->fresh()->status);
        $this->assertSame(Transaction::STATUS_PROCESSING, $transaction->fresh()->status);
        $notification = $administrator->notifications()->sole();
        $this->assertSame('courier_rejected', $notification->data['event']);
        $this->assertStringContainsString('Area pengantaran sedang tidak tersedia.', $notification->data['message']);

        $this->actingAs($administrator)
            ->post(route('admin.transactions.assign-courier', $transaction), [
                'courier_user_id' => $secondCourier->id,
            ])
            ->assertRedirect(route('admin.transactions.index'));

        $this->assertDatabaseCount('delivery_assignments', 2);
        $this->assertSame(DeliveryAssignment::STATUS_REJECTED, $firstAssignment->fresh()->status);
        $this->assertDatabaseHas('delivery_assignments', [
            'transaction_id' => $transaction->id,
            'courier_user_id' => $secondCourier->id,
            'status' => DeliveryAssignment::STATUS_PENDING,
        ]);
    }

    public function test_courier_must_confirm_cod_payment_before_completing_delivery(): void
    {
        Storage::fake('local');
        $courier = User::factory()->create([
            'role' => User::ROLE_COURIER,
        ]);
        $transaction = Transaction::factory()->create([
            'status' => Transaction::STATUS_SHIPPED,
            'payment_method' => Transaction::PAYMENT_METHOD_COD,
        ]);
        $assignment = $transaction->deliveryAssignments()->create([
            'courier_user_id' => $courier->id,
            'courier_name' => $courier->name,
            'status' => DeliveryAssignment::STATUS_ACCEPTED,
        ]);

        $this->actingAs($courier)
            ->post(route('courier.deliveries.complete', $assignment), [
                'delivery_proof' => UploadedFile::fake()->image('bukti.jpg'),
            ])
            ->assertSessionHasErrors([
                'cod_payment_collected' => 'Konfirmasi pembayaran COD diterima sebelum pesanan ditandai selesai.',
            ]);

        $this->assertSame(Transaction::STATUS_SHIPPED, $transaction->fresh()->status);
        $this->assertSame(Transaction::PAYMENT_STATUS_DUE_ON_DELIVERY, $transaction->fresh()->payment_status);
        $this->assertSame(DeliveryAssignment::STATUS_ACCEPTED, $assignment->fresh()->status);
        Storage::disk('local')->assertDirectoryEmpty('delivery-proofs');
    }

    public function test_courier_cannot_complete_qris_delivery_before_payment_is_verified(): void
    {
        Storage::fake('local');
        $courier = User::factory()->create([
            'role' => User::ROLE_COURIER,
        ]);
        $transaction = Transaction::factory()->create([
            'status' => Transaction::STATUS_SHIPPED,
            'payment_method' => Transaction::PAYMENT_METHOD_QRIS,
            'payment_status' => Transaction::PAYMENT_STATUS_AWAITING,
        ]);
        $assignment = $transaction->deliveryAssignments()->create([
            'courier_user_id' => $courier->id,
            'courier_name' => $courier->name,
            'status' => DeliveryAssignment::STATUS_ACCEPTED,
        ]);

        $this->actingAs($courier)
            ->post(route('courier.deliveries.complete', $assignment), [
                'delivery_proof' => UploadedFile::fake()->image('bukti.jpg'),
            ])
            ->assertSessionHasErrors([
                'delivery' => 'Pesanan QRIS belum terverifikasi lunas oleh admin.',
            ]);

        $this->assertSame(Transaction::STATUS_SHIPPED, $transaction->fresh()->status);
        $this->assertSame(DeliveryAssignment::STATUS_ACCEPTED, $assignment->fresh()->status);
        Storage::disk('local')->assertDirectoryEmpty('delivery-proofs');
    }
}
