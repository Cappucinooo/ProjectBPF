<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $product->name }} - Tahu YR">
    <title>{{ $product->name }} - Tahu YR</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets-admin/img/brand/dark.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/css/volt.css') }}">
    <style>
        :root {
            --food-red: #ed4145;
            --food-red-dark: #c92f35;
            --food-cream: #f8f4ef;
            --food-ink: #252525;
            --food-muted: #77736f;
        }

        body {
            background: var(--food-cream);
            color: var(--food-ink);
            font-family: Inter, sans-serif;
        }

        a {
            color: inherit;
        }

        .site-header {
            background: var(--food-red);
            color: #fff;
        }

        .site-header .container {
            min-height: 76px;
        }

        .brand-mark {
            color: #fff;
            font-size: 1.15rem;
            font-weight: 800;
            letter-spacing: -.04em;
            text-decoration: none;
        }

        .brand-mark span {
            color: #ffe2b7;
        }

        .main-nav {
            display: flex;
            align-items: center;
            gap: 1.75rem;
        }

        .main-nav a,
        .mobile-nav a {
            color: #fff;
            font-size: .9rem;
            font-weight: 600;
            text-decoration: none;
        }

        .main-nav a:hover,
        .mobile-nav a:hover {
            color: #ffe2b7;
        }

        .header-action {
            display: inline-flex;
            align-items: center;
            border: 1px solid rgba(255, 255, 255, .6);
            border-radius: 999px;
            background: transparent;
            color: #fff;
            padding: .55rem 1rem;
            text-decoration: none;
            font-size: .875rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
        }

        .header-action:hover {
            background: #fff;
            color: var(--food-red);
        }

        .mobile-nav {
            display: none;
        }

        .breadcrumb-nav {
            display: flex;
            flex-wrap: wrap;
            gap: .55rem;
            align-items: center;
            margin: 1.5rem 0;
            color: var(--food-muted);
            font-size: .9rem;
        }

        .breadcrumb-nav a {
            color: var(--food-red-dark);
            text-decoration: none;
        }

        .product-layout {
            display: grid;
            grid-template-columns: minmax(0, .9fr) minmax(0, 1.15fr) minmax(260px, .8fr);
            gap: 1.5rem;
            align-items: start;
            padding-bottom: 4rem;
        }

        .product-gallery,
        .product-summary,
        .purchase-panel {
            border: 1px solid #eee5db;
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 .4rem 1.4rem rgba(37, 37, 37, .035);
        }

        .product-gallery {
            padding: .85rem;
        }

        .product-image {
            aspect-ratio: 1 / 1;
            border-radius: .75rem;
            display: block;
            width: 100%;
            object-fit: cover;
        }

        .image-skeleton {
            display: grid;
            place-items: center;
            overflow: hidden;
            background: linear-gradient(110deg, #eadfd4 8%, #f7f0e9 18%, #eadfd4 33%);
            background-size: 200% 100%;
            animation: image-loading 1.8s linear infinite;
            color: #827a73;
        }

        .image-skeleton span {
            border-radius: 999px;
            background: rgba(255, 255, 255, .7);
            padding: .45rem .75rem;
            font-size: .72rem;
            font-weight: 700;
        }

        @keyframes image-loading {
            to {
                background-position-x: -200%;
            }
        }

        .product-summary {
            padding: clamp(1.25rem, 3vw, 2rem);
        }

        .product-tag {
            display: inline-flex;
            border-radius: 999px;
            background: #fff0e8;
            color: var(--food-red-dark);
            padding: .4rem .8rem;
            font-size: .75rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        .product-summary h1 {
            margin: 1rem 0 .75rem;
            font-size: clamp(1.75rem, 3vw, 2.35rem);
            font-weight: 800;
            letter-spacing: -.04em;
            line-height: 1.15;
        }

        .product-description {
            color: var(--food-muted);
            line-height: 1.7;
        }

        .product-info {
            display: grid;
            gap: .8rem;
            margin: 1.5rem 0 0;
            border-top: 1px solid #eee5db;
            padding-top: 1.25rem;
        }

        .product-info div {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
        }

        .product-info dt {
            color: var(--food-muted);
        }

        .product-info dd {
            margin: 0;
            font-weight: 700;
            text-align: right;
        }

        .purchase-panel {
            position: sticky;
            top: 1.25rem;
            padding: 1.25rem;
        }

        .purchase-panel h2 {
            margin: 0 0 1.25rem;
            font-size: 1.1rem;
            font-weight: 800;
        }

        .purchase-product {
            display: flex;
            align-items: center;
            gap: .8rem;
            border-bottom: 1px solid #eee5db;
            padding-bottom: 1rem;
        }

        .purchase-product-image {
            width: 58px;
            height: 58px;
            flex: 0 0 58px;
            border-radius: .65rem;
            background: #f4e9de;
            object-fit: cover;
        }

        .purchase-product-name {
            font-size: .9rem;
            font-weight: 700;
        }

        .quantity-label {
            display: block;
            margin: 1rem 0 .5rem;
            font-size: .85rem;
            font-weight: 700;
        }

        .quantity-control {
            display: flex;
            width: fit-content;
            align-items: center;
            overflow: hidden;
            border: 1px solid #ded5cc;
            border-radius: .65rem;
        }

        .quantity-control button {
            width: 42px;
            height: 42px;
            border: 0;
            background: #fff;
            color: var(--food-red-dark);
            font-size: 1.25rem;
        }

        .quantity-control button:hover {
            background: #fff0e8;
        }

        .quantity-control input {
            width: 52px;
            height: 42px;
            border: 0;
            border-right: 1px solid #ded5cc;
            border-left: 1px solid #ded5cc;
            text-align: center;
            font-weight: 700;
        }

        .quantity-control input:focus {
            outline: 2px solid var(--food-red);
            outline-offset: -2px;
        }

        .purchase-actions {
            display: grid;
            gap: .65rem;
            margin-top: 1.25rem;
        }

        .purchase-button {
            min-height: 46px;
            border: 0;
            border-radius: .65rem;
            padding: .7rem 1rem;
            font-weight: 800;
        }

        .purchase-button-primary {
            background: var(--food-red);
            color: #fff;
        }

        .purchase-button-secondary {
            border: 1px solid var(--food-red);
            background: #fff;
            color: var(--food-red-dark);
        }

        .purchase-button:disabled {
            cursor: not-allowed;
            opacity: .55;
        }

        .purchase-links {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 1rem;
            border-top: 1px solid #eee5db;
            padding-top: 1rem;
        }

        .purchase-link {
            display: inline-flex;
            align-items: center;
            gap: .55rem;
            color: var(--food-ink);
            font-weight: 700;
        }

        .purchase-link svg {
            width: 18px;
            height: 18px;
            flex: 0 0 18px;
        }

        .purchase-favorite {
            border: 0;
            border-left: 1px solid #ded5cc;
            background: transparent;
            padding: 0 0 0 1rem;
            cursor: pointer;
        }

        .purchase-favorite:hover,
        .purchase-favorite[aria-pressed="true"] {
            color: var(--food-red-dark);
        }

        .purchase-favorite[aria-pressed="true"] svg {
            fill: rgba(201, 47, 53, .16);
        }

        .purchase-favorite:focus-visible {
            outline: 2px solid var(--food-red);
            outline-offset: 3px;
        }

        @media (max-width: 991.98px) {
            .product-layout {
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            }

            .purchase-panel {
                position: static;
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 767.98px) {
            .site-header .container {
                min-height: 66px;
            }

            .main-nav,
            .header-action {
                display: none;
            }

            .mobile-nav {
                display: block;
            }

            .mobile-nav summary {
                cursor: pointer;
                font-size: 1.5rem;
                line-height: 1;
                list-style: none;
            }

            .mobile-nav summary::-webkit-details-marker {
                display: none;
            }

            .mobile-nav-links {
                display: grid;
                gap: .8rem;
                padding: 1rem 0 1.25rem;
            }

            .mobile-nav-action {
                border: 0;
                background: transparent;
                color: #fff;
                padding: 0;
                font: inherit;
                font-size: .9rem;
                font-weight: 600;
                text-align: left;
            }

            .product-layout {
                grid-template-columns: minmax(0, 1fr);
                gap: 1rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>
    <header class="site-header">
        <div class="container d-flex align-items-center justify-content-between">
            <a class="brand-mark" href="{{ route('products.index') }}">Tahu <span>YR</span></a>

            <nav class="main-nav" aria-label="Navigasi utama">
                <a href="{{ route('products.index') }}">Beranda</a>
                <a href="{{ route('products.index') }}#kategori">Kategori</a>
                <a href="{{ route('products.index') }}#menu-unggulan">Produk</a>
                @if (! auth()->user()?->isAdministrator())
                    <a href="{{ route('favorites.index') }}">Favorite</a>
                @endif
            </nav>

            <div class="d-flex align-items-center gap-2">
                @auth
                    @if (auth()->user()->isAdministrator())
                        <a class="header-action" href="{{ route('admin.users.index') }}">Panel admin</a>
                    @endif
                    <form class="mb-0" method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="header-action" type="submit">Keluar</button>
                    </form>
                @else
                    <a class="header-action" href="{{ route('login.index') }}">Masuk akun</a>
                @endauth
            </div>

            <details class="mobile-nav">
                <summary aria-label="Buka navigasi">☰</summary>
                <nav class="mobile-nav-links" aria-label="Navigasi seluler">
                    <a href="{{ route('products.index') }}">Beranda</a>
                    <a href="{{ route('products.index') }}#kategori">Kategori</a>
                    <a href="{{ route('products.index') }}#menu-unggulan">Produk</a>
                    @if (! auth()->user()?->isAdministrator())
                        <a href="{{ route('favorites.index') }}">Favorite</a>
                    @endif
                    @auth
                        @if (auth()->user()->isAdministrator())
                            <a href="{{ route('admin.users.index') }}">Panel admin</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="mobile-nav-action" type="submit">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login.index') }}">Masuk akun</a>
                    @endauth
                </nav>
            </details>
        </div>
    </header>

    <main class="container">
        <nav class="breadcrumb-nav" aria-label="Breadcrumb">
            <a href="{{ route('products.index') }}">Beranda</a>
            <span aria-hidden="true">›</span>
            <a href="{{ route('products.index') }}#menu-unggulan">Produk</a>
            <span aria-hidden="true">›</span>
            <span>{{ $product->name }}</span>
        </nav>

        <div class="product-layout">
            <section class="product-gallery" aria-label="Galeri {{ $product->name }}">
                <img class="product-image"
                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->image_path) }}"
                    alt="{{ $product->name }}">
            </section>

            <section class="product-summary" aria-labelledby="product-title">
                <span class="product-tag">Produk Tahu YR</span>
                <h1 id="product-title">{{ $product->name }}</h1>
                <p class="product-description">Produk tahu segar dari Tahu YR.</p>
                <dl class="product-info">
                    <div>
                        <dt>Harga</dt>
                        <dd>Rp{{ number_format($product->price, 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt>Stok</dt>
                        <dd>{{ $product->stock }} unit</dd>
                    </div>
                </dl>
            </section>

            <aside class="purchase-panel" aria-labelledby="purchase-title">
                <h2 id="purchase-title">Atur jumlah pesanan</h2>
                <div class="purchase-product">
                    <img class="purchase-product-image"
                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->image_path) }}"
                        alt="">
                    <span class="purchase-product-name">{{ $product->name }}</span>
                </div>

                <label class="quantity-label" for="product-quantity">Jumlah tahu</label>
                <div class="quantity-control">
                    <button type="button" data-quantity-step="-1" aria-label="Kurangi jumlah"
                        @disabled($product->stock < 1)>−</button>
                    <input id="product-quantity" name="quantity" type="number" min="1" max="{{ $product->stock }}"
                        step="1" value="1" inputmode="numeric" @disabled($product->stock < 1)>
                    <button type="button" data-quantity-step="1" aria-label="Tambah jumlah"
                        @disabled($product->stock < 1)>+</button>
                </div>

                <div class="purchase-actions">
                    <button class="purchase-button purchase-button-primary" type="button" disabled>
                        Beli langsung
                    </button>
                    <button class="purchase-button purchase-button-secondary" type="button" disabled>
                        + Tambah ke keranjang
                    </button>
                </div>
                <div class="purchase-links">
                    <div class="purchase-link" aria-label="Chat">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"></path>
                            <path d="M8 11h8M8 14h5"></path>
                        </svg>
                        <span>Chat</span>
                    </div>
                    <button class="purchase-link purchase-favorite" type="button" data-favorite-toggle
                        data-product-id="{{ $product->getKey() }}" aria-label="Favorite" aria-pressed="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8z"></path>
                        </svg>
                        <span>Favorite</span>
                    </button>
                </div>
            </aside>
        </div>
    </main>

    <script>
        const quantityInput = document.querySelector('#product-quantity');
        const quantityStepButtons = document.querySelectorAll('[data-quantity-step]');

        quantityStepButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const currentQuantity = Number.parseInt(quantityInput.value, 10) || 1;
                const step = Number.parseInt(button.dataset.quantityStep, 10);
                const maximumQuantity = Number.parseInt(quantityInput.max, 10);

                quantityInput.value = String(Math.min(maximumQuantity, Math.max(1, currentQuantity + step)));
            });
        });

        quantityInput.addEventListener('change', () => {
            const quantity = Number.parseInt(quantityInput.value, 10);
            const maximumQuantity = Number.parseInt(quantityInput.max, 10);

            quantityInput.value = String(
                Math.min(maximumQuantity, Number.isInteger(quantity) && quantity > 0 ? quantity : 1)
            );
        });

        const favoriteButton = document.querySelector('[data-favorite-toggle]');
        const favoriteStorageKey = 'tahu-yr-favorites';
        const favoriteProductId = favoriteButton.dataset.productId;
        const favoriteIds = JSON.parse(localStorage.getItem(favoriteStorageKey) || '[]');
        const savedFavoriteIds = Array.isArray(favoriteIds) ? favoriteIds.map(String) : [];

        favoriteButton.setAttribute('aria-pressed', String(savedFavoriteIds.includes(favoriteProductId)));

        favoriteButton.addEventListener('click', () => {
            const isFavorite = favoriteButton.getAttribute('aria-pressed') === 'true';
            const updatedFavoriteIds = JSON.parse(localStorage.getItem(favoriteStorageKey) || '[]');
            const currentFavoriteIds = Array.isArray(updatedFavoriteIds) ? updatedFavoriteIds.map(String) : [];
            const nextFavoriteIds = isFavorite
                ? currentFavoriteIds.filter((id) => id !== favoriteProductId)
                : [...new Set([...currentFavoriteIds, favoriteProductId])];

            localStorage.setItem(favoriteStorageKey, JSON.stringify(nextFavoriteIds));
            favoriteButton.setAttribute('aria-pressed', String(!isFavorite));
        });
    </script>
</body>

</html>
