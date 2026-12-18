<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionReturnRequest;
use App\Models\User;
use App\Notifications\TransactionReturnNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $customer = $request->user();
        abort_unless($customer instanceof User, 403);

        return view('tahu.customer.transactions.index', [
            'transactions' => $customer->transactions()
                ->select('transactions.*')
                ->with(['items', 'returnRequest'])
                ->selectSub(
                    DB::table('transactions as previous_orders')
                        ->selectRaw('COUNT(*)')
                        ->whereColumn('previous_orders.user_id', 'transactions.user_id')
                        ->whereColumn('previous_orders.id', '<=', 'transactions.id'),
                    'customer_order_number',
                )
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->paginate(15),
        ]);
    }

    public function show(Request $request, Transaction $transaction): View
    {
        $this->authorizeCustomerTransaction($request, $transaction);
        $customerOrderNumber = Transaction::query()
            ->where('user_id', $transaction->user_id)
            ->where('id', '<=', $transaction->getKey())
            ->count();

        return view('tahu.customer.transactions.show', [
            'transaction' => $transaction->load(['histories', 'items', 'returnRequest']),
            'customerOrderNumber' => $customerOrderNumber,
            'qrisImagePath' => $this->qrisImagePath(),
        ]);
    }

    public function uploadPaymentProof(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->authorizeCustomerTransaction($request, $transaction);

        if (
            $transaction->payment_method !== Transaction::PAYMENT_METHOD_QRIS
            || $transaction->status !== Transaction::STATUS_AWAITING_PAYMENT
        ) {
            throw ValidationException::withMessages([
                'payment_proof' => 'Bukti pembayaran tidak dapat diunggah untuk pesanan ini.',
            ]);
        }

        $validated = $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png', 'extensions:jpg,jpeg,png', 'max:5120'],
        ], [
            'payment_proof.image' => 'Bukti pembayaran harus berupa gambar.',
            'payment_proof.mimes' => 'Bukti pembayaran hanya boleh berupa JPG atau PNG.',
            'payment_proof.extensions' => 'Bukti pembayaran hanya boleh berupa JPG atau PNG.',
            'payment_proof.max' => 'Ukuran bukti pembayaran maksimal 5 MB.',
        ]);

        $previousProofPath = $transaction->payment_proof_path;
        $proofPath = $this->storePaymentProof($validated['payment_proof']);

        DB::transaction(function () use ($transaction, $proofPath): void {
            $currentTransaction = Transaction::query()
                ->lockForUpdate()
                ->findOrFail($transaction->getKey());
            $this->assertAwaitingPayment($currentTransaction);

            $currentTransaction->payment_proof_path = $proofPath;
            $currentTransaction->save();
            $currentTransaction->histories()->create([
                'status' => $currentTransaction->status,
                'title' => 'Bukti pembayaran dikirim',
                'description' => 'Bukti pembayaran QRIS menunggu verifikasi admin.',
            ]);
        });

        if ($previousProofPath !== null) {
            $this->deletePaymentProof($previousProofPath);
        }

        return redirect()
            ->route('transactions.show', $transaction)
            ->with('status', 'Bukti pembayaran terkirim dan menunggu verifikasi admin.');
    }

    public function paymentProof(Request $request, Transaction $transaction): StreamedResponse
    {
        $this->authorizeCustomerTransaction($request, $transaction);
        abort_unless($transaction->payment_proof_path !== null, 404);
        abort_unless(Storage::disk('local')->exists($transaction->payment_proof_path), 404);

        return Storage::disk('local')->download(
            $transaction->payment_proof_path,
            'bukti-pembayaran-'.$transaction->getKey().'.'.$this->proofExtension($transaction->payment_proof_path),
        );
    }

    public function storeReturnRequest(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->authorizeCustomerTransaction($request, $transaction);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:2000'],
            'evidence' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'extensions:jpg,jpeg,png', 'max:5120'],
        ], [
            'reason.required' => 'Alasan pengembalian wajib diisi.',
            'evidence.image' => 'Bukti pengembalian harus berupa gambar.',
            'evidence.mimes' => 'Bukti pengembalian hanya boleh berupa JPG atau PNG.',
            'evidence.extensions' => 'Bukti pengembalian hanya boleh berupa JPG atau PNG.',
            'evidence.max' => 'Ukuran bukti pengembalian maksimal 5 MB.',
        ]);
        $evidence = $validated['evidence'] ?? null;

        if ($evidence !== null && ! $evidence instanceof UploadedFile) {
            throw ValidationException::withMessages([
                'evidence' => 'Unggah foto bukti pengembalian yang valid.',
            ]);
        }

        $storedEvidencePath = null;
        $returnRequest = null;

        try {
            $returnRequest = DB::transaction(function () use (
                $transaction,
                $validated,
                $evidence,
                &$storedEvidencePath,
            ): TransactionReturnRequest {
                $currentTransaction = Transaction::query()
                    ->lockForUpdate()
                    ->findOrFail($transaction->getKey());

                if ($currentTransaction->status !== Transaction::STATUS_DELIVERED) {
                    throw ValidationException::withMessages([
                        'transaction' => 'Pengembalian hanya dapat diajukan sebelum pesanan dikonfirmasi selesai.',
                    ]);
                }

                if ($currentTransaction->returnRequest()->exists()) {
                    throw ValidationException::withMessages([
                        'transaction' => 'Pengajuan pengembalian untuk pesanan ini sudah tercatat.',
                    ]);
                }

                if ($evidence instanceof UploadedFile) {
                    $evidencePath = $evidence->store('return-request-evidence', 'local');

                    if (! is_string($evidencePath)) {
                        throw new RuntimeException('Bukti pengembalian gagal disimpan.');
                    }

                    $storedEvidencePath = $evidencePath;
                }

                $returnRequest = $currentTransaction->returnRequest()->create([
                    'status' => TransactionReturnRequest::STATUS_PENDING,
                    'reason' => $validated['reason'],
                    'evidence_path' => $storedEvidencePath,
                ]);
                $currentTransaction->histories()->create([
                    'status' => Transaction::STATUS_DELIVERED,
                    'title' => 'Pelanggan mengajukan pengembalian',
                    'description' => 'Alasan: '.$validated['reason'],
                ]);

                return $returnRequest;
            });
        } finally {
            if ($returnRequest === null && $storedEvidencePath !== null) {
                $this->deleteReturnEvidence($storedEvidencePath);
            }
        }

        $notification = new TransactionReturnNotification(
            'Pengajuan pengembalian baru',
            'Pelanggan mengajukan pengembalian untuk pesanan #'.$transaction->getKey().'.',
            (int) $transaction->getKey(),
            (int) $returnRequest->getKey(),
            route('admin.transactions.index').'#transaction-'.$transaction->getKey(),
        );

        foreach (User::query()->where('role', User::ROLE_ADMINISTRATOR)->get() as $administrator) {
            $administrator->notify($notification);
        }

        return redirect()
            ->route('transactions.show', $transaction)
            ->with('status', 'Pengajuan pengembalian terkirim dan menunggu keputusan admin.');
    }

    public function cancel(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->authorizeCustomerTransaction($request, $transaction);

        DB::transaction(function () use ($transaction): void {
            $currentTransaction = Transaction::query()
                ->lockForUpdate()
                ->findOrFail($transaction->getKey());

            if ($currentTransaction->status !== Transaction::STATUS_AWAITING_PAYMENT) {
                throw ValidationException::withMessages([
                    'transaction' => 'Hanya pesanan yang menunggu pembayaran yang dapat dibatalkan.',
                ]);
            }

            if ($currentTransaction->payment_proof_path !== null) {
                throw ValidationException::withMessages([
                    'transaction' => 'Pesanan tidak dapat dibatalkan setelah bukti pembayaran dikirim.',
                ]);
            }

            $items = $currentTransaction->items()
                ->whereNotNull('product_id')
                ->orderBy('product_id')
                ->get();

            if ($items->isNotEmpty()) {
                foreach ($items->groupBy('product_id') as $productId => $productItems) {
                    $product = Product::query()
                        ->whereKey($productId)
                        ->lockForUpdate()
                        ->first();

                    if ($product instanceof Product) {
                        $product->increment('stock', $productItems->sum('quantity'));
                    }
                }
            } elseif ($currentTransaction->product_id !== null) {
                Product::query()
                    ->whereKey($currentTransaction->product_id)
                    ->lockForUpdate()
                    ->increment('stock', $currentTransaction->quantity);
            }

            $currentTransaction->status = Transaction::STATUS_CANCELLED;
            $currentTransaction->save();
            $currentTransaction->histories()->create([
                'status' => Transaction::STATUS_CANCELLED,
                'title' => 'Pesanan dibatalkan',
                'description' => 'Stok dikembalikan karena pesanan QRIS dibatalkan sebelum pembayaran dikonfirmasi.',
            ]);
        });

        return redirect()
            ->route('transactions.show', $transaction)
            ->with('status', 'Pesanan berhasil dibatalkan dan stok dikembalikan.');
    }

    public function confirmReceipt(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->authorizeCustomerTransaction($request, $transaction);

        DB::transaction(function () use ($transaction): void {
            $currentTransaction = Transaction::query()
                ->lockForUpdate()
                ->findOrFail($transaction->getKey());

            if ($currentTransaction->status !== Transaction::STATUS_DELIVERED) {
                throw ValidationException::withMessages([
                    'transaction' => 'Pesanan belum dapat dikonfirmasi diterima.',
                ]);
            }

            if ($currentTransaction->returnRequest()->whereIn('status', [
                TransactionReturnRequest::STATUS_PENDING,
                TransactionReturnRequest::STATUS_APPROVED,
            ])->exists()) {
                throw ValidationException::withMessages([
                    'transaction' => 'Selesaikan pengajuan pengembalian dengan admin sebelum mengonfirmasi pesanan.',
                ]);
            }

            $currentTransaction->status = Transaction::STATUS_COMPLETED;
            $currentTransaction->received_at = now();
            $currentTransaction->funds_released_at = now();

            if ($currentTransaction->payment_method === Transaction::PAYMENT_METHOD_COD) {
                $currentTransaction->payment_status = Transaction::PAYMENT_STATUS_PAID;
            }

            $currentTransaction->save();
            $currentTransaction->histories()->create([
                'status' => Transaction::STATUS_COMPLETED,
                'title' => 'Pesanan diterima pelanggan',
                'description' => 'Pelanggan mengonfirmasi pesanan diterima. Dana ditandai siap dilepaskan kepada penjual.',
            ]);
        });

        return redirect()
            ->route('transactions.show', $transaction)
            ->with('status', 'Penerimaan dikonfirmasi. Pesanan selesai dan dana ditandai siap dilepaskan.');
    }

    public function reportConsignmentSales(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->authorizeCustomerTransaction($request, $transaction);
        $validated = $request->validate([
            'consignment_sold_quantity' => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($transaction, $validated): void {
            $current = Transaction::query()
                ->lockForUpdate()
                ->findOrFail($transaction->getKey());

            abort_unless(
                $current->payment_method === Transaction::PAYMENT_METHOD_CONSIGNMENT
                && $current->order_type === Transaction::ORDER_TYPE_CONSIGNMENT,
                404,
            );

            $soldQuantity = (int) $validated['consignment_sold_quantity'];
            if ($soldQuantity > $current->quantity) {
                throw ValidationException::withMessages([
                    'consignment_sold_quantity' => 'Jumlah terjual tidak boleh melebihi jumlah stok titipan.',
                ]);
            }

            $remainingQuantity = $current->quantity - $soldQuantity;
            $salesAmount = $soldQuantity * $current->unit_price;

            $current->consignment_sold_quantity = $soldQuantity;
            $current->consignment_remaining_quantity = $remainingQuantity;
            $current->consignment_sales_amount = $salesAmount;
            $current->consignment_reported_at = now();
            $current->save();
            $current->histories()->create([
                'status' => $current->status,
                'title' => 'Penjualan titipan dilaporkan',
                'description' => $soldQuantity.' unit terjual, sisa titipan '.$remainingQuantity.' unit.',
            ]);
        });

        return redirect()
            ->route('transactions.show', $transaction)
            ->with('status', 'Penjualan titipan berhasil dilaporkan.');
    }

    private function authorizeCustomerTransaction(Request $request, Transaction $transaction): void
    {
        $customer = $request->user();
        abort_unless(
            $customer instanceof User
            && (int) $transaction->user_id === (int) $customer->getKey(),
            404,
        );
    }

    private function assertAwaitingPayment(Transaction $transaction): void
    {
        if (
            $transaction->payment_method !== Transaction::PAYMENT_METHOD_QRIS
            || $transaction->status !== Transaction::STATUS_AWAITING_PAYMENT
        ) {
            throw ValidationException::withMessages([
                'payment_proof' => 'Pesanan ini tidak sedang menunggu pembayaran QRIS.',
            ]);
        }
    }

    private function storePaymentProof(UploadedFile $proof): string
    {
        $proofPath = $proof->store('payment-proofs', 'local');

        if ($proofPath === false) {
            throw new RuntimeException('Bukti pembayaran gagal disimpan.');
        }

        return $proofPath;
    }

    private function deletePaymentProof(string $proofPath): void
    {
        $disk = Storage::disk('local');

        if ($disk->exists($proofPath) && ! $disk->delete($proofPath)) {
            throw new RuntimeException('Bukti pembayaran gagal dihapus.');
        }
    }

    private function deleteReturnEvidence(string $evidencePath): void
    {
        $disk = Storage::disk('local');

        if ($disk->exists($evidencePath) && ! $disk->delete($evidencePath)) {
            throw new RuntimeException('Bukti pengembalian gagal dihapus setelah pengajuan dibatalkan.');
        }
    }

    private function proofExtension(string $proofPath): string
    {
        return pathinfo($proofPath, PATHINFO_EXTENSION);
    }

    private function qrisImagePath(): ?string
    {
        $imagePath = config('payment.qris_image');

        if (! is_string($imagePath) || $imagePath === '' || ! is_file(public_path($imagePath))) {
            return null;
        }

        return $imagePath;
    }
}
