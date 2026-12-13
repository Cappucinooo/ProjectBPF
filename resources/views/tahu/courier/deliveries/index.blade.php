@extends('tahu.courier.layout')

@section('title', 'Pesanan pengantaran')

@section('content')
    <div class="mb-4">
        <p class="text-uppercase fw-bold small mb-2 theme-eyebrow">Portal kurir</p>
        <h1 class="h2 fw-bolder mb-1">Pesanan pengantaran</h1>
        <p class="courier-muted mb-0">Terima atau tolak tugas, lalu kirim bukti setelah pesanan diantarkan.</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    <div class="d-grid gap-3">
        @forelse ($assignments as $assignment)
            @php($transaction = $assignment->transaction)
            <article class="courier-card p-3 p-md-4" aria-labelledby="delivery-{{ $assignment->id }}-title">
                <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-3">
                    <div>
                        <h2 id="delivery-{{ $assignment->id }}-title" class="h5 fw-bold mb-1">
                            Pesanan #{{ $transaction->id }}
                        </h2>
                        <p class="courier-muted small mb-0">
                            Ditugaskan {{ $assignment->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>
                    @if ($assignment->status === \App\Models\DeliveryAssignment::STATUS_PENDING)
                        <span class="badge text-bg-warning">Menunggu respons Anda</span>
                    @else
                        <span class="badge text-bg-primary">Sedang diantarkan</span>
                    @endif
                </div>

                <div class="row g-3">
                    <div class="col-12 col-lg-7">
                        <p class="mb-1"><strong>Penerima:</strong> {{ $transaction->shipping_recipient }}</p>
                        <p class="mb-1">
                            <strong>Telepon:</strong>
                            <a href="tel:{{ $transaction->shipping_phone }}">{{ $transaction->shipping_phone }}</a>
                        </p>
                        <p class="mb-1">
                            <strong>Alamat:</strong> {{ $transaction->shipping_street }}
                            @if ($transaction->shipping_address_details)
                                · {{ $transaction->shipping_address_details }}
                            @endif
                        </p>
                        <p class="courier-muted mb-2">
                            {{ $transaction->shipping_district }}, {{ $transaction->shipping_city }},
                            {{ $transaction->shipping_province }} {{ $transaction->shipping_postal_code }}
                        </p>
                        <div class="mb-1">
                            <strong>Produk:</strong>
                            @forelse ($transaction->items as $item)
                                <span class="d-block">
                                    {{ $item->product_name }} × {{ $item->quantity }}
                                </span>
                            @empty
                                {{ $transaction->product_name }} × {{ $transaction->quantity }}
                            @endforelse
                        </div>
                        <p class="mb-0">
                            <strong>Pembayaran:</strong>
                            {{ $transaction->payment_method === \App\Models\Transaction::PAYMENT_METHOD_QRIS ? 'QRIS' : 'COD' }}
                            · Rp{{ number_format($transaction->total_amount, 0, ',', '.') }}
                        </p>
                        @if ($transaction->tracking_number)
                            <p class="mb-0 mt-2"><strong>Nomor resi:</strong> {{ $transaction->tracking_number }}</p>
                        @endif
                    </div>

                    <div class="col-12 col-lg-5">
                        @if ($assignment->status === \App\Models\DeliveryAssignment::STATUS_PENDING)
                            <form method="POST"
                                action="{{ route('courier.deliveries.accept', $assignment) }}" class="mb-3">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-success w-100" type="submit">Terima pengantaran</button>
                            </form>
                            <form method="POST" action="{{ route('courier.deliveries.reject', $assignment) }}">
                                @csrf
                                @method('PATCH')
                                <label class="form-label fw-semibold" for="reason-{{ $assignment->id }}">
                                    Alasan menolak
                                </label>
                                <textarea id="reason-{{ $assignment->id }}" name="rejection_reason"
                                    class="form-control mb-2" maxlength="500" rows="2" required>{{ old('rejection_reason') }}</textarea>
                                <button class="btn btn-outline-danger w-100" type="submit">Tolak pengantaran</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('courier.deliveries.complete', $assignment) }}"
                                enctype="multipart/form-data">
                                @csrf
                                <label class="form-label fw-semibold" for="proof-{{ $assignment->id }}">
                                    Foto bukti pengiriman
                                </label>
                                <input id="proof-{{ $assignment->id }}" name="delivery_proof" type="file"
                                    accept="image/jpeg,image/png" class="form-control mb-2" required>
                                <div class="form-text mb-3">JPG atau PNG, maksimal 5 MB.</div>
                                @if ($transaction->payment_method === \App\Models\Transaction::PAYMENT_METHOD_COD)
                                    <label class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" name="cod_payment_collected"
                                            value="1" required>
                                        <span class="form-check-label">
                                            Saya mengonfirmasi pembayaran COD sebesar Rp{{ number_format($transaction->total_amount, 0, ',', '.') }} telah diterima.
                                        </span>
                                    </label>
                                @else
                                    <p class="courier-muted small">
                                        Pembayaran QRIS sudah diverifikasi admin.
                                    </p>
                                @endif
                                <button class="btn btn-primary w-100" type="submit">
                                    Kirim bukti dan tandai diantarkan
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <section class="courier-card p-4 text-center">
                <h2 class="h5 fw-bold">Belum ada pengantaran aktif</h2>
                <p class="courier-muted mb-0">Pesanan yang ditugaskan admin akan muncul di halaman ini.</p>
            </section>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $assignments->links('pagination::bootstrap-5') }}
    </div>
@endsection
