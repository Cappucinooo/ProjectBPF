<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesanan Saya - Tahu YR</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets-admin/img/brand/dark.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/css/volt.css') }}">
    <style>
        body {
            background: #f7f6f3;
            color: #292a27;
            font-family: Inter, 'Instrument Sans', 'Segoe UI', sans-serif;
            font-size: 1rem;
            line-height: 1.55;
        }

        .orders-header {
            border-bottom: 1px solid #e8e6e1;
            background: #fff;
        }

        .orders-brand {
            color: #292a27;
            font-weight: 700;
            text-decoration: none;
        }

        .orders-brand span {
            color: #a45b4e;
        }

        .orders-nav a {
            color: #545750;
            font-size: .95rem;
            text-decoration: none;
        }

        .orders-nav a:hover,
        .orders-nav a[aria-current="page"] {
            color: #81463c;
        }

        .orders-nav a[aria-current="page"] {
            font-weight: 600;
        }

        .orders-eyebrow {
            color: #81463c;
        }

        .orders-description,
        .orders-count {
            color: #4b4f48 !important;
            font-size: 1rem;
        }

        .orders-table {
            min-width: 760px;
            --bs-table-color: #262821;
            --bs-table-bg: #fff;
            font-size: 1rem;
        }

        .orders-table thead th {
            color: #343831 !important;
            font-size: .95rem;
            font-weight: 700;
            padding: .85rem .75rem;
        }

        .orders-table tbody td {
            color: #292a27 !important;
            font-size: 1rem;
            padding: .9rem .75rem;
        }

        .orders-table .badge {
            color: #000 !important;
            font-size: .9rem;
            font-weight: 600;
            padding: .45rem .65rem;
        }

        .orders-table .badge.text-bg-warning {
            background-color: #fff1c2 !important;
        }

        .orders-table .badge.text-bg-primary {
            background-color: #dbeafe !important;
        }

        .orders-table .badge.text-bg-success {
            background-color: #dcfce7 !important;
        }

        .orders-table .badge.text-bg-secondary {
            background-color: #e5e7eb !important;
        }
    </style>
    @include('tahu.partials.site-assets')
</head>

<body>
    @include('tahu.partials.site-header')

    <main class="container py-4 py-md-5">
        <div class="mb-4">
            <p class="orders-eyebrow text-uppercase fw-bold small mb-2">Akun pelanggan</p>
            <h1 class="h2 fw-bolder mb-1">Pesanan Saya</h1>
            <p class="orders-description mb-0">Lihat riwayat pembelian dan status setiap pesanan.</p>
        </div>

        <section class="card border-0 shadow-sm" aria-labelledby="order-history-title">
            <div class="card-body p-3 p-md-4">
                <div class="mb-3">
                    <h2 id="order-history-title" class="h5 fw-bold mb-1">Riwayat pesanan</h2>
                    <p class="orders-count mb-0">{{ $transactions->total() }} pesanan tercatat</p>
                </div>

                @if ($transactions->isEmpty())
                    <div class="text-center py-5">
                        <p class="fw-semibold mb-2">Belum ada pesanan.</p>
                        <a class="btn btn-primary" href="{{ route('products.index') }}">Lihat produk</a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 orders-table">
                            <thead>
                                <tr>
                                    <th scope="col">Pesanan</th>
                                    <th scope="col">Tanggal</th>
                                    <th scope="col">Produk</th>
                                    <th scope="col">Jumlah</th>
                                    <th scope="col">Harga satuan</th>
                                    <th scope="col">Total</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transactions as $transaction)
                                    <tr>
                                        <td class="fw-semibold">#{{ $transaction->customer_order_number }}</td>
                                        <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            @forelse ($transaction->items as $item)
                                                <span class="d-block">
                                                    {{ $item->product_name }} × {{ $item->quantity }}
                                                    <span class="text-muted">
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
                                        <td class="fw-semibold">
                                            Rp{{ number_format($transaction->total_amount, 0, ',', '.') }}
                                        </td>
                                        <td>
                                            @if ($transaction->returnRequest?->status === \App\Models\TransactionReturnRequest::STATUS_PENDING)
                                                <span class="badge text-bg-warning">Pengembalian menunggu keputusan</span>
                                            @elseif ($transaction->returnRequest?->status === \App\Models\TransactionReturnRequest::STATUS_APPROVED)
                                                <span class="badge text-bg-success">Pengembalian disetujui</span>
                                            @elseif (
                                                $transaction->status === \App\Models\Transaction::STATUS_DELIVERED
                                                && $transaction->returnRequest?->status === \App\Models\TransactionReturnRequest::STATUS_REJECTED)
                                                <span class="badge text-bg-secondary">Pengembalian ditolak</span>
                                            @elseif ($transaction->status === \App\Models\Transaction::STATUS_AWAITING_PAYMENT)
                                                <span class="badge text-bg-warning">Menunggu pembayaran</span>
                                            @elseif ($transaction->status === \App\Models\Transaction::STATUS_PENDING)
                                                <span class="badge text-bg-warning">Menunggu diproses</span>
                                            @elseif ($transaction->status === \App\Models\Transaction::STATUS_PROCESSING)
                                                <span class="badge text-bg-primary">Dikemas</span>
                                            @elseif ($transaction->status === \App\Models\Transaction::STATUS_SHIPPED)
                                                <span class="badge text-bg-primary">Dikirim</span>
                                            @elseif ($transaction->status === \App\Models\Transaction::STATUS_DELIVERED)
                                                <span class="badge text-bg-warning">Tiba, konfirmasi penerimaan</span>
                                            @elseif ($transaction->status === \App\Models\Transaction::STATUS_COMPLETED)
                                                <span class="badge text-bg-success">Selesai</span>
                                            @elseif ($transaction->status === \App\Models\Transaction::STATUS_CANCELLED)
                                                <span class="badge text-bg-secondary">Dibatalkan</span>
                                            @else
                                                <span class="badge text-bg-secondary">{{ $transaction->status }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a class="btn btn-sm btn-outline-primary"
                                                href="{{ route('transactions.show', $transaction) }}">Lihat</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $transactions->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </section>
    </main>

    @include('tahu.partials.site-footer')
</body>

</html>
