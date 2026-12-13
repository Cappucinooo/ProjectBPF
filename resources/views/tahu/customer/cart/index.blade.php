<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keranjang - Tahu YR</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets-admin/img/brand/dark.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/css/volt.css') }}">
    <style>
        body {
            min-height: 100vh;
            background: #f7f6f3;
            color: #292a27;
            font-family: Inter, 'Instrument Sans', 'Segoe UI', sans-serif;
        }

        .cart-title,
        .cart-section-title {
            color: #292a27;
        }

        .cart-muted {
            color: #555950;
        }

        .cart-item {
            display: grid;
            grid-template-columns: 76px minmax(0, 1fr) auto;
            align-items: center;
            gap: 1rem;
            border-bottom: 1px solid #e8e6e1;
            padding: 1rem 0;
        }

        .cart-item:first-child {
            padding-top: 0;
        }

        .cart-item:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .cart-item-image {
            width: 76px;
            height: 76px;
            border-radius: .65rem;
            background: #f7f6f3;
            object-fit: cover;
        }

        .cart-item-name {
            color: #292a27;
            font-weight: 700;
            text-decoration: none;
        }

        .cart-item-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .55rem;
            margin-top: .65rem;
        }

        .cart-quantity-input {
            width: 82px;
        }

        @media (max-width: 575.98px) {
            .cart-item {
                grid-template-columns: 58px minmax(0, 1fr);
                align-items: start;
                gap: .75rem;
            }

            .cart-item-image {
                width: 58px;
                height: 58px;
            }

            .cart-item-price {
                grid-column: 2;
            }
        }
    </style>
    @include('tahu.partials.site-assets')
</head>

<body>
    @include('tahu.partials.site-header')

    <main class="container py-4 py-md-5">
        <div class="mb-4">
            <p class="text-uppercase fw-bold small mb-2" style="color: #81463c;">Belanja Anda</p>
            <h1 class="cart-title h2 fw-bolder mb-1">Keranjang</h1>
            <p class="cart-muted mb-0">Gabungkan beberapa produk dalam satu pesanan.</p>
        </div>

        @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
        @endif

        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <section class="card border-0 shadow-sm" aria-labelledby="cart-items-title">
                    <div class="card-body p-3 p-md-4">
                        <h2 id="cart-items-title" class="cart-section-title h5 fw-bold mb-3">
                            Produk ({{ $items->count() }})
                        </h2>
                        @forelse ($items as $item)
                            @php($product = $item['product'])
                            <article class="cart-item">
                                <img class="cart-item-image"
                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->image_path) }}"
                                    alt="{{ $product->name }}">
                                <div>
                                    <a class="cart-item-name" href="{{ route('products.show', $product) }}">
                                        {{ $product->name }}
                                    </a>
                                    <p class="cart-muted small mb-0">
                                        Rp{{ number_format($product->price, 0, ',', '.') }} per unit
                                    </p>
                                    @if ($item['quantity'] > $product->stock)
                                        <p class="text-danger small mt-1 mb-0">
                                            Stok hanya {{ $product->stock }} unit. Sesuaikan jumlah sebelum checkout.
                                        </p>
                                    @endif
                                    <div class="cart-item-actions">
                                        <form method="POST" action="{{ route('cart.update', $product) }}"
                                            class="d-flex align-items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <label class="visually-hidden" for="cart-quantity-{{ $product->id }}">
                                                Jumlah {{ $product->name }}
                                            </label>
                                            <input id="cart-quantity-{{ $product->id }}" class="form-control form-control-sm cart-quantity-input"
                                                name="quantity" type="number" min="1" max="{{ max(1, $product->stock) }}"
                                                value="{{ $item['quantity'] }}" required>
                                            <button class="btn btn-sm btn-outline-primary" type="submit">Perbarui</button>
                                        </form>
                                        <form method="POST" action="{{ route('cart.destroy', $product) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-link text-danger px-1" type="submit">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                                <strong class="cart-item-price">
                                    Rp{{ number_format($item['line_total'], 0, ',', '.') }}
                                </strong>
                            </article>
                        @empty
                            <div class="text-center py-4">
                                <p class="fw-semibold mb-2">Keranjang Anda masih kosong.</p>
                                <a class="btn btn-outline-primary" href="{{ route('products.index') }}">Lihat produk</a>
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>

            <div class="col-12 col-lg-4">
                <section class="card border-0 shadow-sm" aria-labelledby="cart-summary-title">
                    <div class="card-body p-3 p-md-4">
                        <h2 id="cart-summary-title" class="cart-section-title h5 fw-bold mb-3">Ringkasan</h2>
                        <div class="d-flex justify-content-between gap-3 mb-2">
                            <span>{{ $items->count() }} jenis produk</span>
                            <span>Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between gap-3 fw-bold">
                            <span>Total sementara</span>
                            <span>Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        @if ($items->isNotEmpty())
                            @if ($canCheckout)
                                <a class="btn btn-primary w-100 mt-4" href="{{ route('cart.checkout') }}">
                                    Lanjut ke checkout
                                </a>
                            @else
                                <button class="btn btn-primary w-100 mt-4" type="button" disabled>
                                    Sesuaikan stok untuk checkout
                                </button>
                            @endif
                        @endif
                        <a class="btn btn-link w-100 mt-2" href="{{ route('products.index') }}">
                            Lanjut belanja
                        </a>
                    </div>
                </section>
            </div>
        </div>
    </main>

    @include('tahu.partials.site-footer')
</body>

</html>
