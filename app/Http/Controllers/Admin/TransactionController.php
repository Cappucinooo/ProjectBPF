<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryAssignment;
use App\Models\Transaction;
use App\Models\TransactionReturnRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $administrator = $request->user();
        abort_unless($administrator instanceof User, 403);

        return view('tahu.admin.transactions.index', [
            'transactions' => Transaction::query()
                ->with(['histories', 'items', 'latestDeliveryAssignment.courier', 'returnRequest'])
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->paginate(15),
            'couriers' => User::query()
                ->where('role', User::ROLE_COURIER)
                ->orderBy('name')
                ->get(),
            'notifications' => $administrator->unreadNotifications()
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->paginate(10, ['*'], 'notifications_page'),
            'unreadNotificationCount' => $administrator->unreadNotifications()->count(),
            'notificationCount' => $administrator->notifications()->count(),
        ]);
    }

    public function verifyPayment(Transaction $transaction): RedirectResponse
    {
        DB::transaction(function () use ($transaction): void {
            $currentTransaction = Transaction::query()
                ->lockForUpdate()
                ->findOrFail($transaction->getKey());

            if (
                $currentTransaction->payment_method !== Transaction::PAYMENT_METHOD_QRIS
                || $currentTransaction->status !== Transaction::STATUS_AWAITING_PAYMENT
                || $currentTransaction->payment_proof_path === null
            ) {
                throw ValidationException::withMessages([
                    'transaction' => 'Pembayaran QRIS belum memiliki bukti yang dapat diverifikasi.',
                ]);
            }

            $currentTransaction->payment_status = Transaction::PAYMENT_STATUS_PAID;
            $currentTransaction->payment_verified_at = now();
            $currentTransaction->status = Transaction::STATUS_PENDING;
            $currentTransaction->save();
            $currentTransaction->histories()->create([
                'status' => Transaction::STATUS_PENDING,
                'title' => 'Pembayaran QRIS dikonfirmasi',
                'description' => 'Admin memverifikasi pembayaran. Pesanan siap diproses.',
            ]);
        });

        return redirect()
            ->route('admin.transactions.index')
            ->with('status', 'Pembayaran QRIS transaksi #'.$transaction->getKey().' berhasil dikonfirmasi.');
    }

    public function settleConsignment(Transaction $transaction): RedirectResponse
    {
        DB::transaction(function () use ($transaction): void {
            $current = Transaction::query()
                ->lockForUpdate()
                ->findOrFail($transaction->getKey());

            if (
                $current->payment_method !== Transaction::PAYMENT_METHOD_CONSIGNMENT
                || $current->consignment_reported_at === null
            ) {
                throw ValidationException::withMessages([
                    'transaction' => 'Laporan penjualan titipan belum tersedia untuk dikonfirmasi.',
                ]);
            }

            $current->payment_status = Transaction::PAYMENT_STATUS_PAID;
            $current->payment_verified_at = now();
            $current->consignment_settled_at = now();
            $current->save();
            $current->histories()->create([
                'status' => $current->status,
                'title' => 'Pembayaran titipan dikonfirmasi',
                'description' => 'Admin mengonfirmasi pembayaran dari penjualan titipan sebesar Rp'.number_format($current->consignment_sales_amount, 0, ',', '.').'.',
            ]);
        });

        return back()->with('status', 'Pembayaran titipan transaksi #'.$transaction->getKey().' berhasil dikonfirmasi.');
    }

    public function rejectPayment(Transaction $transaction): RedirectResponse
    {
        $proofPath = DB::transaction(function () use ($transaction): ?string {
            $currentTransaction = Transaction::query()
                ->lockForUpdate()
                ->findOrFail($transaction->getKey());

            if (
                $currentTransaction->payment_method !== Transaction::PAYMENT_METHOD_QRIS
                || $currentTransaction->status !== Transaction::STATUS_AWAITING_PAYMENT
                || $currentTransaction->payment_proof_path === null
            ) {
                throw ValidationException::withMessages([
                    'transaction' => 'Tidak ada bukti pembayaran QRIS yang dapat ditolak.',
                ]);
            }

            $proofPath = $currentTransaction->payment_proof_path;
            $currentTransaction->payment_proof_path = null;
            $currentTransaction->save();
            $currentTransaction->histories()->create([
                'status' => $currentTransaction->status,
                'title' => 'Bukti pembayaran ditolak',
                'description' => 'Admin meminta pelanggan mengunggah ulang bukti pembayaran yang valid.',
            ]);

            return $proofPath;
        });

        $disk = Storage::disk('local');
        if ($disk->exists($proofPath) && ! $disk->delete($proofPath)) {
            throw new \RuntimeException('Bukti pembayaran yang ditolak gagal dihapus.');
        }

        return redirect()
            ->route('admin.transactions.index')
            ->with('status', 'Bukti pembayaran transaksi #'.$transaction->getKey().' ditolak.');
    }

    public function paymentProof(Transaction $transaction): StreamedResponse
    {
        abort_unless($transaction->payment_proof_path !== null, 404);
        abort_unless(Storage::disk('local')->exists($transaction->payment_proof_path), 404);

        return Storage::disk('local')->download(
            $transaction->payment_proof_path,
            'bukti-pembayaran-'.$transaction->getKey().'.'.pathinfo($transaction->payment_proof_path, PATHINFO_EXTENSION),
        );
    }

    public function deliveryProof(DeliveryAssignment $deliveryAssignment): StreamedResponse
    {
        abort_unless($deliveryAssignment->proof_path !== null, 404);
        abort_unless(Storage::disk('local')->exists($deliveryAssignment->proof_path), 404);

        return Storage::disk('local')->download(
            $deliveryAssignment->proof_path,
            'bukti-pengiriman-'.$deliveryAssignment->transaction_id.'.'.pathinfo(
                $deliveryAssignment->proof_path,
                PATHINFO_EXTENSION,
            ),
        );
    }

    public function returnRequestProof(TransactionReturnRequest $transactionReturnRequest): StreamedResponse
    {
        abort_unless($transactionReturnRequest->evidence_path !== null, 404);
        abort_unless(Storage::disk('local')->exists($transactionReturnRequest->evidence_path), 404);

        return Storage::disk('local')->download(
            $transactionReturnRequest->evidence_path,
            'bukti-pengembalian-'.$transactionReturnRequest->transaction_id.'.'.pathinfo(
                $transactionReturnRequest->evidence_path,
                PATHINFO_EXTENSION,
            ),
        );
    }

    public function approveReturnRequest(
        Request $request,
        TransactionReturnRequest $transactionReturnRequest,
    ): RedirectResponse {
        return $this->reviewReturnRequest($request, $transactionReturnRequest, true);
    }

    public function rejectReturnRequest(
        Request $request,
        TransactionReturnRequest $transactionReturnRequest,
    ): RedirectResponse {
        return $this->reviewReturnRequest($request, $transactionReturnRequest, false);
    }

    public function assignCourier(Request $request, Transaction $transaction): RedirectResponse
    {
        $validated = $request->validate([
            'courier_user_id' => [
                'required',
                Rule::exists('user', 'id')->where('role', User::ROLE_COURIER),
            ],
        ]);
        $administrator = $request->user();
        abort_unless($administrator instanceof User, 403);

        $courier = DB::transaction(function () use (
            $administrator,
            $transaction,
            $validated,
        ): User {
            $currentTransaction = Transaction::query()
                ->lockForUpdate()
                ->findOrFail($transaction->getKey());

            if ($currentTransaction->status !== Transaction::STATUS_PROCESSING) {
                throw ValidationException::withMessages([
                    'transaction' => 'Kurir hanya dapat ditugaskan ke pesanan yang sedang dikemas.',
                ]);
            }

            $activeAssignment = $currentTransaction->deliveryAssignments()
                ->whereIn('status', [
                    DeliveryAssignment::STATUS_PENDING,
                    DeliveryAssignment::STATUS_ACCEPTED,
                ])
                ->lockForUpdate()
                ->exists();

            if ($activeAssignment) {
                throw ValidationException::withMessages([
                    'transaction' => 'Masih ada penugasan kurir yang belum selesai atau ditolak.',
                ]);
            }

            $courier = User::query()
                ->whereKey($validated['courier_user_id'])
                ->where('role', User::ROLE_COURIER)
                ->firstOrFail();
            $assignment = $currentTransaction->deliveryAssignments()->create([
                'courier_user_id' => $courier->getKey(),
                'courier_name' => $courier->name,
                'assigned_by_user_id' => $administrator->getKey(),
                'status' => DeliveryAssignment::STATUS_PENDING,
            ]);

            $currentTransaction->histories()->create([
                'status' => Transaction::STATUS_PROCESSING,
                'title' => 'Menunggu konfirmasi kurir',
                'description' => 'Admin menawarkan pengantaran kepada '.$courier->name.'.',
            ]);

            return $courier;
        });

        return redirect()
            ->route('admin.transactions.index')
            ->with('status', 'Pengantaran transaksi #'.$transaction->getKey().' ditawarkan kepada '.$courier->name.'.');
    }

    public function advance(Request $request, Transaction $transaction): RedirectResponse
    {
        $validated = $request->validate([
            'current_status' => [
                'required',
                Rule::in([Transaction::STATUS_PENDING]),
            ],
        ]);

        DB::transaction(function () use ($transaction, $validated): void {
            $currentTransaction = Transaction::query()
                ->lockForUpdate()
                ->findOrFail($transaction->getKey());

            if ($currentTransaction->status !== $validated['current_status']) {
                throw ValidationException::withMessages([
                    'transaction' => 'Status transaksi sudah berubah. Muat ulang halaman sebelum melanjutkan.',
                ]);
            }

            if (
                $currentTransaction->status === Transaction::STATUS_PENDING
                && $currentTransaction->payment_method === Transaction::PAYMENT_METHOD_QRIS
                && $currentTransaction->payment_status !== Transaction::PAYMENT_STATUS_PAID
            ) {
                throw ValidationException::withMessages([
                    'transaction' => 'Pesanan QRIS hanya dapat diproses setelah pembayaran dikonfirmasi.',
                ]);
            }

            $currentTransaction->status = Transaction::STATUS_PROCESSING;
            $currentTransaction->save();
            $currentTransaction->histories()->create([
                'status' => Transaction::STATUS_PROCESSING,
                'title' => 'Pesanan dikemas',
                'description' => 'Admin mulai menyiapkan pesanan. Kurir akan ditugaskan setelah pesanan siap dikirim.',
            ]);
        });

        return redirect()
            ->route('admin.transactions.index')
            ->with('status', 'Pesanan #'.$transaction->getKey().' mulai dikemas.');
    }

    private function reviewReturnRequest(
        Request $request,
        TransactionReturnRequest $transactionReturnRequest,
        bool $approved,
    ): RedirectResponse {
        $validated = $request->validate([
            'admin_response' => $approved
                ? ['nullable', 'string', 'max:1000']
                : ['required', 'string', 'max:1000'],
        ], [
            'admin_response.required' => 'Alasan penolakan wajib diisi.',
        ]);
        $administrator = $request->user();
        abort_unless($administrator instanceof User, 403);
        $returnStatus = $approved
            ? TransactionReturnRequest::STATUS_APPROVED
            : TransactionReturnRequest::STATUS_REJECTED;

        DB::transaction(function () use (
            $administrator,
            $transactionReturnRequest,
            $validated,
            $approved,
            $returnStatus,
        ): void {
            $currentTransaction = Transaction::query()
                ->lockForUpdate()
                ->findOrFail($transactionReturnRequest->transaction_id);
            $currentReturnRequest = TransactionReturnRequest::query()
                ->lockForUpdate()
                ->findOrFail($transactionReturnRequest->getKey());

            if (
                $currentTransaction->status !== Transaction::STATUS_DELIVERED
                || $currentReturnRequest->status !== TransactionReturnRequest::STATUS_PENDING
            ) {
                throw ValidationException::withMessages([
                    'return_request' => 'Pengajuan ini sudah diproses atau pesanan tidak lagi menunggu keputusan.',
                ]);
            }

            $currentReturnRequest->status = $returnStatus;
            $currentReturnRequest->admin_response = $validated['admin_response'] ?? null;
            $currentReturnRequest->reviewed_by_user_id = $administrator->getKey();
            $currentReturnRequest->reviewed_at = now();
            $currentReturnRequest->save();
            $currentTransaction->histories()->create([
                'status' => Transaction::STATUS_DELIVERED,
                'title' => $approved ? 'Pengembalian disetujui admin' : 'Pengembalian ditolak admin',
                'description' => $validated['admin_response'] ?? (
                    'Admin menyetujui pengajuan. Pengembalian dana atau barang pengganti dikoordinasikan manual.'
                ),
            ]);
        });

        return redirect()
            ->route('admin.transactions.index')
            ->with(
                'status',
                $approved
                    ? 'Pengajuan pengembalian pesanan #'.$transactionReturnRequest->transaction_id.' disetujui.'
                    : 'Pengajuan pengembalian pesanan #'.$transactionReturnRequest->transaction_id.' ditolak.',
            );
    }
}
