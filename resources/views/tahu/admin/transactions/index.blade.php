@extends('tahu.admin.layout')

@section('title', 'Transaksi')

@section('content')
    <div class="mb-4">
        <p class="text-uppercase text-danger fw-bold small mb-2">Administrasi</p>
        <h1 class="h2 fw-bolder mb-1">Data transaksi</h1>
        <p class="text-gray-500 mb-0">Pantau pembayaran, pengiriman, pengembalian, dan konfirmasi pesanan.</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    <section class="admin-page-card p-3 p-md-4 mb-4" aria-labelledby="delivery-notifications-title">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h2 id="delivery-notifications-title" class="h5 fw-bold mb-1">Notifikasi pesanan</h2>
                <p class="text-gray-500 small mb-0">{{ $unreadNotificationCount }} notifikasi belum dibaca</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @if ($unreadNotificationCount > 0)
                    <form method="POST" action="{{ route('admin.notifications.read-all') }}">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-sm btn-outline-primary" type="submit">Tandai semua dibaca</button>
                    </form>
                @endif
                @if ($notificationCount > 0)
                    <form method="POST" action="{{ route('admin.notifications.destroy-all') }}"
                        onsubmit="return confirm('Hapus semua notifikasi? Tindakan ini tidak dapat dibatalkan.')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" type="submit">Hapus semua notifikasi</button>
                    </form>
                @endif
            </div>
        </div>
        @forelse ($notifications as $notification)
            <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 border-top py-3">
                <div>
                    <p class="fw-semibold mb-1">{{ $notification->data['title'] ?? 'Notifikasi kurir' }}</p>
                    <p class="small text-gray-500 mb-1">{{ $notification->data['message'] ?? '' }}</p>
                    <a class="small" href="{{ $notification->data['url'] ?? route('admin.transactions.index') }}">
                        Lihat transaksi
                    </a>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <form method="POST" action="{{ route('admin.notifications.read', $notification->id) }}">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-sm btn-outline-primary" type="submit">Tandai dibaca</button>
                    </form>
                    <form method="POST" action="{{ route('admin.notifications.destroy', $notification->id) }}"
                        onsubmit="return confirm('Hapus notifikasi ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="small text-gray-500 mb-0">Tidak ada notifikasi belum dibaca.</p>
        @endforelse
        {{ $notifications->links('pagination::bootstrap-5') }}
    </section>

    <section class="admin-page-card p-3 p-md-4" aria-labelledby="transaction-list-title">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h2 id="transaction-list-title" class="h5 fw-bold mb-1">Semua transaksi</h2>
                <p class="text-gray-500 small mb-0">{{ $transactions->total() }} transaksi tercatat</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th scope="col">Transaksi</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Pelanggan</th>
                        <th scope="col">Produk</th>
                        <th scope="col">Jumlah</th>
                        <th scope="col">Harga satuan</th>
                        <th scope="col">Total</th>
                        <th scope="col">Pembayaran</th>
                        <th scope="col">Alamat / pengiriman</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                        <tr id="transaction-{{ $transaction->id }}">
                            <td class="fw-semibold">#{{ $transaction->id }}</td>
                            <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="d-block fw-semibold">{{ $transaction->customer_name }}</span>
                                <span class="small text-gray-500">{{ $transaction->customer_email }}</span>
                            </td>
                            <td>
                                @forelse ($transaction->items as $item)
                                    <span class="d-block">
                                        {{ $item->product_name }} × {{ $item->quantity }}
                                        <span class="small text-gray-500">
                                            (Rp{{ number_format($item->unit_price, 0, ',', '.') }}/unit)
                                        </span>
                                    </span>
                                @empty
                                    {{ $transaction->product_name }}
                                @endforelse
                            </td>
                            <td>{{ $transaction->quantity }} unit</td>
                            <td>
                                @if ($transaction->items->count() > 1)
                                    Beragam
                                @else
                                    Rp{{ number_format($transaction->items->first()?->unit_price ?? $transaction->unit_price, 0, ',', '.') }}
                                @endif
                            </td>
                            <td class="fw-semibold">Rp{{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                            <td>
                                <span class="d-block fw-semibold">
                                    @if ($transaction->payment_method === \App\Models\Transaction::PAYMENT_METHOD_QRIS)
                                        QRIS
                                    @else
                                        COD
                                    @endif
                                </span>
                                <span class="small text-gray-500">
                                    @if ($transaction->payment_status === \App\Models\Transaction::PAYMENT_STATUS_PAID)
                                        Sudah dibayar
                                    @elseif ($transaction->payment_status === \App\Models\Transaction::PAYMENT_STATUS_DUE_ON_DELIVERY)
                                        Bayar saat diterima
                                    @else
                                        Menunggu pembayaran
                                    @endif
                                </span>
                                @if ($transaction->payment_proof_path)
                                    <a class="d-block small mt-1"
                                        href="{{ route('admin.transactions.payment-proof', $transaction) }}">
                                        Lihat bukti bayar
                                    </a>
                                @endif
                            </td>
                            <td>
                                <span class="d-block fw-semibold">{{ $transaction->shipping_recipient }}</span>
                                <span class="d-block small text-gray-500">{{ $transaction->shipping_phone }}</span>
                                <span class="d-block small">{{ $transaction->shipping_street }}</span>
                                @if ($transaction->shipping_address_details)
                                    <span class="d-block small">{{ $transaction->shipping_address_details }}</span>
                                @endif
                                <span class="small text-gray-500">
                                    {{ $transaction->shipping_district }}, {{ $transaction->shipping_city }},
                                    {{ $transaction->shipping_province }} {{ $transaction->shipping_postal_code }}
                                </span>
                                @if ($transaction->shipping_courier)
                                    <span class="d-block small">
                                        {{ $transaction->shipping_courier }} · {{ $transaction->tracking_number }}
                                    </span>
                                @endif
                                @if ($transaction->latestDeliveryAssignment)
                                    <span class="d-block small mt-1">
                                        Penugasan: {{ $transaction->latestDeliveryAssignment->courier_name }}
                                        ·
                                        @if ($transaction->latestDeliveryAssignment->status === \App\Models\DeliveryAssignment::STATUS_PENDING)
                                            Menunggu respons
                                        @elseif ($transaction->latestDeliveryAssignment->status === \App\Models\DeliveryAssignment::STATUS_ACCEPTED)
                                            Diterima kurir
                                        @elseif ($transaction->latestDeliveryAssignment->status === \App\Models\DeliveryAssignment::STATUS_REJECTED)
                                            Ditolak kurir
                                        @else
                                            Selesai diantarkan
                                        @endif
                                    </span>
                                    @if ($transaction->latestDeliveryAssignment->rejection_reason)
                                        <span class="d-block small text-danger">
                                            Alasan: {{ $transaction->latestDeliveryAssignment->rejection_reason }}
                                        </span>
                                    @endif
                                    @if ($transaction->latestDeliveryAssignment->proof_path)
                                        <a class="d-block small mt-1"
                                            href="{{ route('admin.transactions.delivery-proof', $transaction->latestDeliveryAssignment) }}">
                                            Lihat bukti pengiriman
                                        </a>
                                    @endif
                                @endif
                            </td>
                            <td>
                                @if ($transaction->status === \App\Models\Transaction::STATUS_AWAITING_PAYMENT)
                                    <span class="badge text-bg-warning transaction-status-badge">Menunggu pembayaran</span>
                                @elseif ($transaction->status === \App\Models\Transaction::STATUS_PENDING)
                                    <span class="badge text-bg-warning transaction-status-badge">Menunggu diproses</span>
                                @elseif ($transaction->status === \App\Models\Transaction::STATUS_PROCESSING)
                                    <span class="badge text-bg-primary transaction-status-badge">Dikemas</span>
                                @elseif ($transaction->status === \App\Models\Transaction::STATUS_SHIPPED)
                                    <span class="badge text-bg-primary transaction-status-badge">Dikirim</span>
                                @elseif ($transaction->status === \App\Models\Transaction::STATUS_DELIVERED)
                                    <span class="badge text-bg-info transaction-status-badge">Menunggu konfirmasi pelanggan</span>
                                @elseif ($transaction->status === \App\Models\Transaction::STATUS_COMPLETED)
                                    <span class="badge text-bg-success transaction-status-badge">Selesai · dana siap dilepas</span>
                                @elseif ($transaction->status === \App\Models\Transaction::STATUS_CANCELLED)
                                    <span class="badge text-bg-secondary transaction-status-badge">Dibatalkan</span>
                                @else
                                    <span class="badge text-bg-secondary transaction-status-badge">{{ $transaction->status }}</span>
                                @endif
                                @if ($transaction->returnRequest)
                                    <span class="d-block small mt-2 fw-semibold">
                                        Pengembalian:
                                        @if ($transaction->returnRequest->status === \App\Models\TransactionReturnRequest::STATUS_PENDING)
                                            Menunggu keputusan
                                        @elseif ($transaction->returnRequest->status === \App\Models\TransactionReturnRequest::STATUS_APPROVED)
                                            Disetujui
                                        @else
                                            Ditolak
                                        @endif
                                    </span>
                                    @if ($transaction->returnRequest->admin_response)
                                        <span class="d-block small text-gray-500">
                                            Catatan: {{ $transaction->returnRequest->admin_response }}
                                        </span>
                                    @endif
                                @endif
                            </td>
                            <td>
                                @if ($transaction->returnRequest?->status === \App\Models\TransactionReturnRequest::STATUS_PENDING)
                                    <div class="d-grid gap-2">
                                        <p class="small mb-1">
                                            <strong>Alasan:</strong> {{ $transaction->returnRequest->reason }}
                                        </p>
                                        @if ($transaction->returnRequest->evidence_path)
                                            <a class="small"
                                                href="{{ route('admin.transactions.return-requests.proof', $transaction->returnRequest) }}">
                                                Lihat foto bukti
                                            </a>
                                        @endif
                                        <form method="POST"
                                            action="{{ route('admin.transactions.return-requests.approve', $transaction->returnRequest) }}">
                                            @csrf
                                            @method('PATCH')
                                            <label class="form-label small mb-1"
                                                for="return-approve-response-{{ $transaction->id }}">
                                                Catatan admin (opsional)
                                            </label>
                                            <textarea id="return-approve-response-{{ $transaction->id }}"
                                                name="admin_response" class="form-control form-control-sm mb-2"
                                                rows="2" maxlength="1000"></textarea>
                                            <button class="btn btn-sm btn-success w-100" type="submit">
                                                Setujui pengembalian
                                            </button>
                                        </form>
                                        <form method="POST"
                                            action="{{ route('admin.transactions.return-requests.reject', $transaction->returnRequest) }}">
                                            @csrf
                                            @method('PATCH')
                                            <label class="form-label small mb-1"
                                                for="return-reject-response-{{ $transaction->id }}">
                                                Alasan penolakan
                                            </label>
                                            <textarea id="return-reject-response-{{ $transaction->id }}"
                                                name="admin_response" class="form-control form-control-sm mb-2"
                                                rows="2" maxlength="1000" required></textarea>
                                            <button class="btn btn-sm btn-outline-danger w-100" type="submit">
                                                Tolak pengembalian
                                            </button>
                                        </form>
                                    </div>
                                @elseif (
                                    $transaction->status === \App\Models\Transaction::STATUS_AWAITING_PAYMENT
                                    && $transaction->payment_proof_path)
                                    <div class="d-grid gap-2">
                                        <form method="POST"
                                            action="{{ route('admin.transactions.verify-payment', $transaction) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-success w-100" type="submit">
                                                Konfirmasi pembayaran
                                            </button>
                                        </form>
                                        <form method="POST"
                                            action="{{ route('admin.transactions.reject-payment', $transaction) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-outline-danger w-100" type="submit">
                                                Tolak bukti
                                            </button>
                                        </form>
                                    </div>
                                @elseif ($transaction->status === \App\Models\Transaction::STATUS_PENDING)
                                    <form method="POST"
                                        action="{{ route('admin.transactions.advance', $transaction) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="current_status" value="{{ $transaction->status }}">
                                        <button class="btn btn-sm btn-outline-primary" type="submit">Mulai proses</button>
                                    </form>
                                @elseif ($transaction->status === \App\Models\Transaction::STATUS_PROCESSING)
                                    @php($deliveryAssignment = $transaction->latestDeliveryAssignment)
                                    @if (
                                        $deliveryAssignment
                                        && in_array($deliveryAssignment->status, [
                                            \App\Models\DeliveryAssignment::STATUS_PENDING,
                                            \App\Models\DeliveryAssignment::STATUS_ACCEPTED,
                                        ], true))
                                        <span class="small text-gray-500">
                                            Menunggu proses kurir {{ $deliveryAssignment->courier_name }}.
                                        </span>
                                    @elseif ($couriers->isEmpty())
                                        <a class="btn btn-sm btn-outline-primary"
                                            href="{{ route('admin.users.create') }}">
                                            Tambah akun kurir
                                        </a>
                                    @else
                                        @if ($deliveryAssignment?->status === \App\Models\DeliveryAssignment::STATUS_REJECTED)
                                            <p class="small text-danger mb-2">
                                                Kurir sebelumnya menolak. Pilih kurir lain untuk mencoba kembali.
                                            </p>
                                        @endif
                                        <form method="POST"
                                            action="{{ route('admin.transactions.assign-courier', $transaction) }}">
                                            @csrf
                                            <label class="form-label small mb-1"
                                                for="courier-{{ $transaction->id }}">Pilih kurir</label>
                                            <select id="courier-{{ $transaction->id }}" name="courier_user_id"
                                                class="form-select form-select-sm mb-2" required>
                                                <option value="" selected disabled>-- Pilih kurir --</option>
                                                @foreach ($couriers as $courier)
                                                    <option value="{{ $courier->id }}">{{ $courier->name }}</option>
                                                @endforeach
                                            </select>
                                            <button class="btn btn-sm btn-outline-primary w-100" type="submit">
                                                Tugaskan kurir
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    <span class="text-gray-500">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="py-4 text-center text-gray-500" colspan="11">
                                Belum ada transaksi pembelian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $transactions->links('pagination::bootstrap-5') }}
    </section>
@endsection
