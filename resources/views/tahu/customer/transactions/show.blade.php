<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Pesanan #{{ $customerOrderNumber }} - Tahu YR</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets-admin/img/brand/dark.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/css/volt.css') }}">
    <style>
        body {
            min-height: 100vh;
            background: #f7f6f3;
            color: #292a27;
            font-family: Inter, 'Instrument Sans', 'Segoe UI', sans-serif;
        }

        .order-header {
            border-bottom: 1px solid #e8e6e1;
            background: #fff;
        }

        .order-header .container {
            min-height: 68px;
        }

        .order-brand {
            color: #292a27;
            font-weight: 700;
            text-decoration: none;
        }

        .order-brand span {
            color: #a45b4e;
        }

        .order-title,
        .order-section-title {
            color: #292a27;
        }

        .order-muted {
            color: #555950;
        }

        .order-timeline {
            position: relative;
            display: grid;
            gap: 0;
            padding-left: 1.4rem;
        }

        .order-timeline::before {
            position: absolute;
            top: .55rem;
            bottom: .55rem;
            left: .38rem;
            width: 2px;
            background: #e8e6e1;
            content: '';
        }

        .order-timeline-item {
            position: relative;
            padding: 0 0 1.4rem .3rem;
        }

        .order-timeline-item:last-child {
            padding-bottom: 0;
        }

        .order-timeline-item::before {
            position: absolute;
            top: .25rem;
            left: -1.32rem;
            width: .65rem;
            height: .65rem;
            border: 2px solid #a45b4e;
            border-radius: 50%;
            background: #fff;
            content: '';
        }

        .order-timeline-date {
            color: #666a62;
            font-size: .82rem;
        }

        .order-qris-image {
            display: block;
            width: min(100%, 300px);
            margin: 0 auto 1rem;
            border: 1px solid #e8e6e1;
            border-radius: .5rem;
            background: #fff;
        }

        .order-summary-row {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
        }
    </style>
    @include('tahu.partials.site-assets')
</head>

<body>
    @include('tahu.partials.site-header')

    <main class="container py-4 py-md-5">
        @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
        @endif

        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <p class="text-uppercase fw-bold small mb-2" style="color: #81463c;">Detail transaksi</p>
                <h1 class="order-title h2 fw-bolder mb-1">Pesanan #{{ $customerOrderNumber }}</h1>
                <p class="order-muted mb-0">Dibuat {{ $transaction->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <a class="btn btn-outline-secondary" href="{{ route('transactions.mine') }}">Kembali ke pesanan</a>
        </div>

        @if ($transaction->status === \App\Models\Transaction::STATUS_AWAITING_PAYMENT)
            <section class="card border-0 shadow-sm mb-4" aria-labelledby="qris-payment-title">
                <div class="card-body p-3 p-md-4">
                    <h2 id="qris-payment-title" class="order-section-title h5 fw-bold">Menunggu pembayaran QRIS</h2>
                    <p class="order-muted">Bayar tepat sebesar total pesanan, lalu unggah bukti pembayaran untuk diperiksa admin.</p>
                    @if ($qrisImagePath)
                        <img class="order-qris-image" src="{{ asset($qrisImagePath) }}" alt="QRIS merchant Tahu YR">
                        <p class="text-center fw-bold fs-5">
                            Rp{{ number_format($transaction->total_amount, 0, ',', '.') }}
                        </p>
                    @else
                        <div class="alert alert-warning" role="status">
                            QRIS belum tersedia karena QR merchant belum dikonfigurasi.
                        </div>
                    @endif

                    @if ($transaction->payment_proof_path)
                        <p class="order-muted mb-2">Bukti pembayaran sudah dikirim dan sedang menunggu verifikasi admin.</p>
                        <a class="btn btn-outline-secondary btn-sm"
                            href="{{ route('transactions.payment-proof', $transaction) }}">Lihat bukti pembayaran</a>
                    @else
                        <form method="POST" action="{{ route('transactions.upload-payment-proof', $transaction) }}"
                            enctype="multipart/form-data" class="mt-3">
                            @csrf
                            <label for="payment-proof" class="form-label fw-semibold">Unggah bukti pembayaran</label>
                            <input id="payment-proof" name="payment_proof" type="file" accept="image/jpeg,image/png"
                                class="form-control" required>
                            <div class="form-text">JPG atau PNG, maksimal 5 MB.</div>
                            <button class="btn btn-primary mt-3" type="submit">Kirim bukti pembayaran</button>
                        </form>
                    @endif
                    @unless ($transaction->payment_proof_path)
                        <form method="POST" action="{{ route('transactions.cancel', $transaction) }}" class="mt-3"
                            onsubmit="return confirm('Batalkan pesanan ini? Stok akan dikembalikan.');">
                            @csrf
                            <button class="btn btn-link text-danger px-0" type="submit">Batalkan pesanan</button>
                        </form>
                    @endunless
                </div>
            </section>
        @endif

        <div class="row g-4">
            <div class="col-12 col-lg-7">
                <section class="card border-0 shadow-sm mb-4" aria-labelledby="timeline-title">
                    <div class="card-body p-3 p-md-4">
                        <h2 id="timeline-title" class="order-section-title h5 fw-bold mb-4">Rincian status pesanan</h2>
                        <div class="order-timeline">
                            @forelse ($transaction->histories as $history)
                                <article class="order-timeline-item">
                                    <span class="order-timeline-date d-block mb-1">
                                        {{ $history->created_at->format('d M, H:i') }}
                                    </span>
                                    <h3 class="h6 fw-bold mb-1">{{ $history->title }}</h3>
                                    @if ($history->description)
                                        <p class="order-muted small mb-0">{{ $history->description }}</p>
                                    @endif
                                </article>
                            @empty
                                <article class="order-timeline-item">
                                    <span class="order-timeline-date d-block mb-1">
                                        {{ $transaction->created_at->format('d M, H:i') }}
                                    </span>
                                    <h3 class="h6 fw-bold mb-1">Pesanan tercatat</h3>
                                    <p class="order-muted small mb-0">Status: {{ $transaction->status }}</p>
                                </article>
                            @endforelse
                        </div>
                    </div>
                </section>

                @if ($transaction->status === \App\Models\Transaction::STATUS_DELIVERED)
                    <section class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-3 p-md-4">
                            <h2 class="order-section-title h5 fw-bold">Pesanan sudah tiba</h2>
                            @if ($transaction->returnRequest)
                                @if ($transaction->returnRequest->status === \App\Models\TransactionReturnRequest::STATUS_PENDING)
                                    <div class="alert alert-warning" role="status">
                                        Pengajuan pengembalian sedang ditinjau admin. Tunggu keputusan sebelum
                                        mengonfirmasi pesanan selesai.
                                    </div>
                                @elseif ($transaction->returnRequest->status === \App\Models\TransactionReturnRequest::STATUS_APPROVED)
                                    <div class="alert alert-success" role="status">
                                        Pengajuan pengembalian disetujui. Admin akan mengoordinasikan pengembalian dana
                                        atau barang pengganti secara manual.
                                    </div>
                                @else
                                    <div class="alert alert-danger" role="status">
                                        Pengajuan pengembalian ditolak.
                                        @if ($transaction->returnRequest->admin_response)
                                            {{ $transaction->returnRequest->admin_response }}
                                        @endif
                                    </div>
                                    <form method="POST" action="{{ route('transactions.confirm-receipt', $transaction) }}">
                                        @csrf
                                        <button class="btn btn-primary" type="submit">Konfirmasi pesanan diterima</button>
                                    </form>
                                @endif
                            @else
                                <p class="order-muted">
                                    Jika pesanan sudah sesuai, konfirmasi untuk menyelesaikan pesanan. Jika barang tidak
                                    sesuai, ajukan pengembalian terlebih dahulu sebelum mengonfirmasi.
                                </p>
                                <form method="POST" action="{{ route('transactions.confirm-receipt', $transaction) }}">
                                    @csrf
                                    <button class="btn btn-primary" type="submit">Konfirmasi pesanan diterima</button>
                                </form>
                                <hr>
                                <h3 class="order-section-title h6 fw-bold">Barang yang diterima tidak sesuai?</h3>
                                <p class="order-muted small">
                                    Jelaskan masalahnya. Admin akan meninjau pengajuan; refund atau penggantian barang
                                    dikoordinasikan secara manual.
                                </p>
                                <form method="POST"
                                    action="{{ route('transactions.return-requests.store', $transaction) }}"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <label for="return-reason" class="form-label fw-semibold">Alasan pengembalian</label>
                                    <textarea id="return-reason" name="reason" class="form-control" rows="3"
                                        maxlength="2000" required>{{ old('reason') }}</textarea>
                                    <label for="return-evidence" class="form-label fw-semibold mt-3">
                                        Foto bukti (opsional)
                                    </label>
                                    <input id="return-evidence" name="evidence" type="file"
                                        accept="image/jpeg,image/png" class="form-control">
                                    <div class="form-text">JPG atau PNG, maksimal 5 MB.</div>
                                    <button class="btn btn-outline-danger mt-3" type="submit">
                                        Ajukan pengembalian
                                    </button>
                                </form>
                            @endif
                        </div>
                    </section>
                @endif
            </div>

            <div class="col-12 col-lg-5">
                <section class="card border-0 shadow-sm mb-4" aria-labelledby="order-summary-title">
                    <div class="card-body p-3 p-md-4">
                        <h2 id="order-summary-title" class="order-section-title h5 fw-bold mb-3">Ringkasan pesanan</h2>
                        @forelse ($transaction->items as $item)
                            <div class="order-summary-row mb-2">
                                <span>
                                    {{ $item->product_name }} × {{ $item->quantity }}
                                    <span class="order-muted small">
                                        (Rp{{ number_format($item->unit_price, 0, ',', '.') }}/unit)
                                    </span>
                                </span>
                                <span>Rp{{ number_format($item->total_amount, 0, ',', '.') }}</span>
                            </div>
                        @empty
                            <div class="order-summary-row mb-2">
                                <span>{{ $transaction->product_name }} × {{ $transaction->quantity }}</span>
                                <span>Rp{{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                            </div>
                        @endforelse
                        <hr>
                        @if ($transaction->order_type === 'bulk')
                            <div class="mb-3">
                                <strong>Pesanan jumlah besar</strong>
                                @if ($transaction->bulk_requested_date)
                                    <span class="order-muted small d-block">
                                        Tanggal: {{ $transaction->bulk_requested_date->locale('id')->translatedFormat('d M Y') }}
                                    </span>
                                @endif
                                @if ($transaction->bulk_notes)
                                    <span class="order-muted small d-block">{{ $transaction->bulk_notes }}</span>
                                @endif
                            </div>
                        @endif
                        @if ($transaction->delivery_fee > 0)
                            <div class="order-summary-row mb-2">
                                <span>
                                    Biaya pengantaran
                                    @if ($transaction->distance_km !== null)
                                        <span class="order-muted small d-block">{{ number_format((float) $transaction->distance_km, 1, ',', '.') }} km</span>
                                    @endif
                                </span>
                                <span>Rp{{ number_format($transaction->delivery_fee, 0, ',', '.') }}</span>
                            </div>
                        @elseif ($transaction->delivery_fee === 0 && $transaction->user?->isPartner())
                            <div class="order-summary-row mb-2">
                                <span>Biaya pengantaran mitra</span>
                                <strong>Gratis</strong>
                            </div>
                        @endif
                        <div class="order-summary-row fw-bold mb-3">
                            <span>Total</span>
                            <span>Rp{{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                        </div>
                        <p class="mb-1">
                            <strong>Metode pembayaran:</strong>
                            {{ $transaction->payment_method === \App\Models\Transaction::PAYMENT_METHOD_QRIS ? 'QRIS' : 'COD' }}
                        </p>
                        <p class="mb-0">
                            <strong>Status pembayaran:</strong>
                            @if ($transaction->payment_status === \App\Models\Transaction::PAYMENT_STATUS_PAID)
                                Sudah dibayar
                            @elseif ($transaction->payment_status === \App\Models\Transaction::PAYMENT_STATUS_DUE_ON_DELIVERY)
                                Dibayar saat pesanan diterima
                            @else
                                Menunggu pembayaran
                            @endif
                        </p>
                    </div>
                </section>

                <section class="card border-0 shadow-sm mb-4" aria-labelledby="shipping-address-title">
                    <div class="card-body p-3 p-md-4">
                        <h2 id="shipping-address-title" class="order-section-title h5 fw-bold mb-3">
                            Alamat pengiriman
                        </h2>
                        <p class="mb-1"><strong>{{ $transaction->shipping_recipient }}</strong>
                            · {{ $transaction->shipping_phone }}</p>
                        <p class="order-muted mb-0">
                            {{ $transaction->shipping_street }}
                            @if ($transaction->shipping_address_details)
                                , {{ $transaction->shipping_address_details }}
                            @endif
                            <br>
                            {{ $transaction->shipping_district }}, {{ $transaction->shipping_city }},
                            {{ $transaction->shipping_province }}, {{ $transaction->shipping_postal_code }}
                        </p>
                        @if ($transaction->shipping_courier)
                            <hr>
                            <p class="mb-1"><strong>Kurir:</strong> {{ $transaction->shipping_courier }}</p>
                            <p class="mb-0"><strong>Nomor resi:</strong> {{ $transaction->tracking_number }}</p>
                        @endif
                    </div>
                </section>
            </div>
        </div>
    </main>

    @include('tahu.partials.site-footer')

</body>

</html>
