<?php

namespace App\Http\Controllers\Courier;

use App\Http\Controllers\Controller;
use App\Models\DeliveryAssignment;
use App\Models\Transaction;
use App\Models\User;
use App\Notifications\DeliveryWorkflowNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class DeliveryController extends Controller
{
    public function index(Request $request): View
    {
        $courier = $this->courierFromRequest($request);

        return view('tahu.courier.deliveries.index', [
            'assignments' => DeliveryAssignment::query()
                ->where('courier_user_id', $courier->getKey())
                ->whereIn('status', [
                    DeliveryAssignment::STATUS_PENDING,
                    DeliveryAssignment::STATUS_ACCEPTED,
                ])
                ->with('transaction.items')
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->paginate(10),
        ]);
    }

    public function accept(Request $request, DeliveryAssignment $deliveryAssignment): RedirectResponse
    {
        $courier = $this->courierFromRequest($request);

        [$transaction, $assignment] = DB::transaction(function () use ($courier, $deliveryAssignment): array {
            $assignment = $this->lockAssignmentForCourier(
                $courier,
                $deliveryAssignment,
                [DeliveryAssignment::STATUS_PENDING],
            );
            $transaction = $assignment->transaction;

            if ($transaction->status !== Transaction::STATUS_PROCESSING) {
                throw ValidationException::withMessages([
                    'delivery' => 'Pesanan ini tidak lagi menunggu kurir.',
                ]);
            }

            $shippedAt = now();
            $assignment->status = DeliveryAssignment::STATUS_ACCEPTED;
            $assignment->accepted_at = $shippedAt;

            $transaction->status = Transaction::STATUS_SHIPPED;
            $transaction->shipping_courier = $courier->name;
            $transaction->tracking_number = $this->generateTrackingNumber($transaction, $shippedAt);
            $transaction->shipped_at = $shippedAt;
            $transaction->save();
            $assignment->save();
            $transaction->histories()->create([
                'status' => Transaction::STATUS_SHIPPED,
                'title' => 'Kurir menerima pengantaran',
                'description' => 'Pesanan diterima oleh '.$courier->name.'. Nomor resi: '.$transaction->tracking_number.'.',
            ]);

            return [$transaction, $assignment];
        });

        $this->notifyAdministrators(
            'courier_accepted',
            'Kurir menerima pengantaran',
            $courier->name.' menerima pengantaran pesanan #'.$transaction->getKey().'.',
            $transaction,
            $assignment,
        );

        return redirect()
            ->route('courier.deliveries.index')
            ->with('status', 'Pengantaran pesanan #'.$transaction->getKey().' berhasil diterima.');
    }

    public function reject(Request $request, DeliveryAssignment $deliveryAssignment): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);
        $courier = $this->courierFromRequest($request);

        [$transaction, $assignment] = DB::transaction(function () use (
            $courier,
            $deliveryAssignment,
            $validated,
        ): array {
            $assignment = $this->lockAssignmentForCourier(
                $courier,
                $deliveryAssignment,
                [DeliveryAssignment::STATUS_PENDING],
            );
            $transaction = $assignment->transaction;

            if ($transaction->status !== Transaction::STATUS_PROCESSING) {
                throw ValidationException::withMessages([
                    'delivery' => 'Pesanan ini tidak lagi menunggu kurir.',
                ]);
            }

            $assignment->status = DeliveryAssignment::STATUS_REJECTED;
            $assignment->rejection_reason = $validated['rejection_reason'];
            $assignment->rejected_at = now();
            $assignment->save();
            $transaction->histories()->create([
                'status' => Transaction::STATUS_PROCESSING,
                'title' => 'Kurir menolak pengantaran',
                'description' => $courier->name.' menolak tugas. Alasan: '.$validated['rejection_reason'],
            ]);

            return [$transaction, $assignment];
        });

        $this->notifyAdministrators(
            'courier_rejected',
            'Kurir menolak pengantaran',
            $courier->name.' menolak pesanan #'.$transaction->getKey().'. Alasan: '.$assignment->rejection_reason,
            $transaction,
            $assignment,
        );

        return redirect()
            ->route('courier.deliveries.index')
            ->with('status', 'Pesanan ditolak dan admin sudah diberi tahu.');
    }

    public function complete(Request $request, DeliveryAssignment $deliveryAssignment): RedirectResponse
    {
        $validated = $request->validate([
            'delivery_proof' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'cod_payment_collected' => ['nullable', 'boolean'],
        ]);
        $proof = $validated['delivery_proof'];

        if (! $proof instanceof UploadedFile) {
            throw ValidationException::withMessages([
                'delivery_proof' => 'Unggah foto bukti pengiriman yang valid.',
            ]);
        }

        $courier = $this->courierFromRequest($request);

        [$transaction, $assignment] = DB::transaction(function () use (
            $courier,
            $deliveryAssignment,
            $proof,
            $request,
        ): array {
            $assignment = $this->lockAssignmentForCourier(
                $courier,
                $deliveryAssignment,
                [DeliveryAssignment::STATUS_ACCEPTED],
            );
            $transaction = $assignment->transaction;

            if ($transaction->status !== Transaction::STATUS_SHIPPED) {
                throw ValidationException::withMessages([
                    'delivery' => 'Pesanan ini tidak sedang dalam perjalanan.',
                ]);
            }

            if (
                $transaction->payment_method === Transaction::PAYMENT_METHOD_QRIS
                && $transaction->payment_status !== Transaction::PAYMENT_STATUS_PAID
            ) {
                throw ValidationException::withMessages([
                    'delivery' => 'Pesanan QRIS belum terverifikasi lunas oleh admin.',
                ]);
            }

            $isCod = $transaction->payment_method === Transaction::PAYMENT_METHOD_COD;

            if ($isCod && ! $request->boolean('cod_payment_collected')) {
                throw ValidationException::withMessages([
                    'cod_payment_collected' => 'Konfirmasi pembayaran COD diterima sebelum pesanan ditandai selesai.',
                ]);
            }

            $proofPath = $proof->store('delivery-proofs', 'local');

            if (! is_string($proofPath)) {
                throw new RuntimeException('Bukti pengiriman gagal disimpan.');
            }

            $deliveredAt = now();
            $assignment->status = DeliveryAssignment::STATUS_DELIVERED;
            $assignment->proof_path = $proofPath;
            $assignment->delivered_at = $deliveredAt;
            $assignment->cod_collected_at = $isCod ? $deliveredAt : null;

            $transaction->status = Transaction::STATUS_DELIVERED;
            $transaction->delivered_at = $deliveredAt;

            if ($isCod) {
                $transaction->payment_status = Transaction::PAYMENT_STATUS_PAID;
            }

            $transaction->save();
            $assignment->save();
            $transaction->histories()->create([
                'status' => Transaction::STATUS_DELIVERED,
                'title' => 'Kurir mengantarkan pesanan',
                'description' => $isCod
                    ? 'Kurir mengunggah bukti pengiriman dan mengonfirmasi pembayaran COD telah diterima.'
                    : 'Kurir mengunggah bukti pengiriman. Pembayaran QRIS telah diverifikasi.',
            ]);

            return [$transaction, $assignment];
        });

        $this->notifyAdministrators(
            'delivery_completed',
            'Pesanan berhasil diantarkan',
            'Kurir '.$courier->name.' mengantarkan pesanan #'.$transaction->getKey()
                .($assignment->cod_collected_at ? ' dan menerima pembayaran COD.' : '.'),
            $transaction,
            $assignment,
        );

        return redirect()
            ->route('courier.deliveries.index')
            ->with('status', 'Bukti pengiriman pesanan #'.$transaction->getKey().' berhasil dikirim ke admin.');
    }

    private function courierFromRequest(Request $request): User
    {
        $courier = $request->user();
        abort_unless($courier instanceof User && $courier->isCourier(), 403);

        return $courier;
    }

    /**
     * @param  list<string>  $allowedStatuses
     */
    private function lockAssignmentForCourier(
        User $courier,
        DeliveryAssignment $deliveryAssignment,
        array $allowedStatuses,
    ): DeliveryAssignment {
        $transaction = Transaction::query()
            ->lockForUpdate()
            ->findOrFail($deliveryAssignment->transaction_id);
        $assignment = DeliveryAssignment::query()
            ->lockForUpdate()
            ->findOrFail($deliveryAssignment->getKey());

        abort_unless((int) $assignment->courier_user_id === (int) $courier->getKey(), 404);

        if (! in_array($assignment->status, $allowedStatuses, true)) {
            throw ValidationException::withMessages([
                'delivery' => 'Status penugasan kurir sudah berubah atau tidak dapat diproses.',
            ]);
        }

        if ((int) $assignment->transaction_id !== (int) $transaction->getKey()) {
            abort(404);
        }

        return $assignment->setRelation('transaction', $transaction);
    }

    private function generateTrackingNumber(Transaction $transaction, Carbon $shippedAt): string
    {
        $customerOrderNumber = Transaction::query()
            ->where('user_id', $transaction->user_id)
            ->where(function (Builder $query) use ($transaction): void {
                $query->where('created_at', '<', $transaction->created_at)
                    ->orWhere(function (Builder $query) use ($transaction): void {
                        $query->where('created_at', $transaction->created_at)
                            ->where('id', '<=', $transaction->getKey());
                    });
            })
            ->count();

        return sprintf(
            'CUS%05d-ORD%05d-%s',
            (int) $transaction->user_id,
            $customerOrderNumber,
            $shippedAt->format('Ymd-His'),
        );
    }

    private function notifyAdministrators(
        string $event,
        string $title,
        string $message,
        Transaction $transaction,
        DeliveryAssignment $assignment,
    ): void {
        $notification = new DeliveryWorkflowNotification(
            $event,
            $title,
            $message,
            (int) $transaction->getKey(),
            (int) $assignment->getKey(),
            route('admin.transactions.index').'#transaction-'.$transaction->getKey(),
        );

        foreach (User::query()->where('role', User::ROLE_ADMINISTRATOR)->get() as $administrator) {
            $administrator->notify($notification);
        }
    }
}
