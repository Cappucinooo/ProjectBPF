<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Lihat kembali tahu pilihan yang kamu simpan di Favorite Tahu YR.">
    <title>Favorite Saya - Tahu YR</title>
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
            min-height: 100vh;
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
            gap: 1.5rem;
        }

        .main-nav a,
        .mobile-nav a {
            color: #fff;
            font-size: .9rem;
            font-weight: 600;
            text-decoration: none;
        }

        .main-nav a:hover,
        .main-nav a[aria-current="page"],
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

        .favorites-main {
            min-height: calc(100vh - 180px);
            padding-bottom: 4rem;
        }

        .breadcrumb-nav {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .55rem;
            margin: 1.5rem 0;
            color: var(--food-muted);
            font-size: .9rem;
        }

        .breadcrumb-nav a {
            color: var(--food-red-dark);
            text-decoration: none;
        }

        .favorites-hero {
            position: relative;
            display: flex;
            min-height: 230px;
            align-items: center;
            justify-content: space-between;
            gap: 2rem;
            overflow: hidden;
            border-radius: 1rem;
            background:
                radial-gradient(circle at 88% 50%, rgba(255, 255, 255, .16) 0 115px, transparent 116px),
                linear-gradient(115deg, #f25457 0%, var(--food-red) 58%, var(--food-red-dark) 100%);
            padding: clamp(1.75rem, 5vw, 3.5rem);
            color: #fff;
            box-shadow: 0 1rem 2rem rgba(120, 45, 37, .12);
        }

        .favorites-hero-copy {
            position: relative;
            z-index: 1;
            max-width: 620px;
        }

        .favorites-kicker {
            color: #ffe2b7;
            font-size: .78rem;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .favorites-hero h1 {
            margin: .55rem 0;
            color: #fff;
            font-size: clamp(2rem, 5vw, 3.2rem);
            font-weight: 800;
            letter-spacing: -.05em;
            line-height: 1.05;
        }

        .favorites-hero p {
            max-width: 480px;
            margin: 0;
            color: rgba(255, 255, 255, .88);
            line-height: 1.65;
        }

        .favorite-count {
            display: inline-flex;
            min-width: 106px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, .45);
            border-radius: 1rem;
            background: rgba(255, 255, 255, .14);
            padding: 1rem 1.25rem;
            text-align: center;
            backdrop-filter: blur(8px);
        }

        .favorite-count strong {
            font-size: 1.65rem;
            line-height: 1.1;
        }

        .favorite-count span {
            margin-top: .25rem;
            font-size: .78rem;
            font-weight: 700;
        }

        .favorites-section {
            padding-top: 2.5rem;
        }

        .section-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: end;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        .section-heading h2 {
            margin: 0;
            font-size: clamp(1.35rem, 3vw, 1.75rem);
            font-weight: 800;
            letter-spacing: -.035em;
        }

        .section-heading p {
            margin: .3rem 0 0;
            color: var(--food-muted);
        }

        .favorite-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 290px), 1fr));
            gap: 1.25rem;
        }

        .favorite-card {
            overflow: hidden;
            border: 1px solid #eee5db;
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 .4rem 1.4rem rgba(37, 37, 37, .035);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .favorite-card:hover {
            box-shadow: 0 .9rem 2rem rgba(37, 37, 37, .1);
            transform: translateY(-4px);
        }

        .favorite-card-image {
            position: relative;
            aspect-ratio: 1.6;
        }

        .favorite-card-image img {
            display: block;
            width: 100%;
            height: 100%;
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

        .favorite-remove {
            position: absolute;
            top: .8rem;
            right: .8rem;
            display: grid;
            width: 40px;
            height: 40px;
            place-items: center;
            border: 1px solid rgba(238, 229, 219, .9);
            border-radius: 50%;
            background: #fff;
            color: var(--food-red-dark);
            box-shadow: 0 .25rem .75rem rgba(37, 37, 37, .1);
            cursor: pointer;
            transition: transform .2s ease, background .2s ease;
        }

        .favorite-remove:hover {
            background: #fff0e8;
            transform: scale(1.06);
        }

        .favorite-remove svg {
            width: 19px;
            height: 19px;
        }

        .favorite-card-body {
            padding: 1.15rem;
        }

        .favorite-tag {
            color: var(--food-red);
            font-size: .72rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        .favorite-card h3 {
            margin: .4rem 0;
            font-size: 1.1rem;
            font-weight: 800;
        }

        .favorite-card p {
            min-height: 2.8rem;
            margin: 0;
            color: var(--food-muted);
            font-size: .88rem;
            line-height: 1.6;
        }

        .favorite-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            margin-top: 1rem;
            border-top: 1px solid #eee5db;
            padding-top: .9rem;
        }

        .favorite-card-footer span {
            font-size: .86rem;
            font-weight: 800;
        }

        .favorite-detail-link {
            color: var(--food-red-dark);
            font-size: .85rem;
            font-weight: 800;
            text-decoration: none;
        }

        .favorite-detail-link:hover {
            color: var(--food-red);
        }

        .empty-state {
            display: grid;
            min-height: 330px;
            justify-items: center;
            align-content: center;
            border: 1px dashed #e2d5c9;
            border-radius: 1rem;
            background: rgba(255, 255, 255, .72);
            padding: 2rem;
            text-align: center;
        }

        .empty-heart {
            display: grid;
            width: 76px;
            height: 76px;
            place-items: center;
            border-radius: 50%;
            background: #fff0e8;
            color: var(--food-red);
        }

        .empty-heart svg {
            width: 34px;
            height: 34px;
        }

        .empty-state h2 {
            margin: 1.1rem 0 .4rem;
            font-size: 1.4rem;
            font-weight: 800;
        }

        .empty-state p {
            max-width: 420px;
            margin: 0;
            color: var(--food-muted);
            line-height: 1.6;
        }

        .browse-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 1.25rem;
            border-radius: 999px;
            background: var(--food-red);
            color: #fff;
            padding: .8rem 1.25rem;
            font-weight: 800;
            text-decoration: none;
            transition: background .2s ease, transform .2s ease;
        }

        .browse-button:hover {
            background: var(--food-red-dark);
            color: #fff;
            transform: translateY(-2px);
        }

        .site-footer {
            background: #292523;
            color: rgba(255, 255, 255, .75);
        }

        .site-footer a {
            color: #fff;
            text-decoration: none;
        }

        .site-footer a:hover {
            color: #ffe2b7;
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

            .favorites-hero {
                min-height: 260px;
                align-items: start;
                flex-direction: column;
                gap: 1.25rem;
            }

            .favorite-count {
                min-width: 90px;
                align-items: start;
                padding: .7rem .9rem;
            }

            .favorite-count strong {
                font-size: 1.3rem;
            }

            .favorites-section {
                padding-top: 2rem;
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
                    <a href="{{ route('favorites.index') }}" aria-current="page">Favorite</a>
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
                        <a href="{{ route('favorites.index') }}" aria-current="page">Favorite</a>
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

    <main class="favorites-main container">
        <nav class="breadcrumb-nav" aria-label="Breadcrumb">
            <a href="{{ route('products.index') }}">Beranda</a>
            <span aria-hidden="true">›</span>
            <span>Favorite</span>
        </nav>

        <section class="favorites-hero" aria-labelledby="favorites-title">
            <div class="favorites-hero-copy">
                <span class="favorites-kicker">Koleksi pilihanmu</span>
                <h1 id="favorites-title">Favorite Saya</h1>
                <p>Simpan produk tahu yang kamu suka dan temukan lagi dengan mudah kapan saja.</p>
            </div>
            <div class="favorite-count" aria-live="polite">
                <strong id="favorite-count">0</strong>
                <span id="favorite-count-label">produk tersimpan</span>
            </div>
        </section>

        <section class="favorites-section" aria-labelledby="favorite-list-title">
            <div class="section-heading">
                <div>
                    <h2 id="favorite-list-title">Pilihan favoritmu</h2>
                    <p>Produk yang kamu tandai dengan ikon hati akan muncul di sini.</p>
                </div>
            </div>

            <div id="favorite-grid" class="favorite-grid" aria-live="polite"></div>

            <div id="favorite-empty" class="empty-state" hidden>
                <div class="empty-heart" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8z"></path>
                    </svg>
                </div>
                <h2>Belum ada produk favorit</h2>
                <p>Jelajahi produk tahu kami, lalu tekan ikon hati untuk menyimpannya di daftar Favorite.</p>
                <a class="browse-button" href="{{ route('products.index') }}#menu-unggulan">Jelajahi produk</a>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container py-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <a class="brand-mark" href="{{ route('products.index') }}">Tahu <span>YR</span></a>
                <p class="mb-0 mt-2 small">Tahu segar dengan rasa yang istimewa.</p>
            </div>
            <nav class="d-flex flex-wrap gap-3 small" aria-label="Navigasi footer">
                <a href="{{ route('products.index') }}#menu-unggulan">Produk</a>
                @if (! auth()->user()?->isAdministrator())
                    <a href="{{ route('favorites.index') }}">Favorite</a>
                @endif
                <a href="{{ route('login.index') }}">Masuk akun</a>
            </nav>
            <small class="w-100 pt-3 border-top border-secondary">© {{ date('Y') }} Tahu YR</small>
        </div>
    </footer>

    <script>
        const favoriteStorageKey = 'tahu-yr-favorites';
        const products = {{ \Illuminate\Support\Js::from($products) }};
        const favoriteGrid = document.querySelector('#favorite-grid');
        const emptyState = document.querySelector('#favorite-empty');
        const favoriteCount = document.querySelector('#favorite-count');
        const favoriteCountLabel = document.querySelector('#favorite-count-label');

        function getFavoriteIds() {
            const storedFavorites = JSON.parse(localStorage.getItem(favoriteStorageKey) || '[]');
            const availableIds = new Set(products.map((product) => String(product.id)));

            if (!Array.isArray(storedFavorites)) {
                return [];
            }

            return [...new Set(storedFavorites.map(String).filter((id) => availableIds.has(id)))];
        }

        function createFavoriteCard(product) {
            const card = document.createElement('article');
            const image = document.createElement('div');
            const productImage = document.createElement('img');
            const removeButton = document.createElement('button');
            const removeIcon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            const removePath = document.createElementNS('http://www.w3.org/2000/svg', 'path');
            const cardBody = document.createElement('div');
            const category = document.createElement('span');
            const name = document.createElement('h3');
            const description = document.createElement('p');
            const cardFooter = document.createElement('div');
            const detailLink = document.createElement('a');

            card.className = 'favorite-card';
            image.className = 'favorite-card-image';
            productImage.src = product.imageUrl;
            productImage.alt = product.name;
            productImage.loading = 'lazy';
            image.append(productImage);

            removeButton.className = 'favorite-remove';
            removeButton.type = 'button';
            removeButton.setAttribute('aria-label', `Hapus ${product.name} dari Favorite`);
            removeIcon.setAttribute('viewBox', '0 0 24 24');
            removeIcon.setAttribute('fill', 'none');
            removeIcon.setAttribute('stroke', 'currentColor');
            removeIcon.setAttribute('stroke-width', '1.8');
            removeIcon.setAttribute('stroke-linecap', 'round');
            removeIcon.setAttribute('stroke-linejoin', 'round');
            removeIcon.setAttribute('aria-hidden', 'true');
            removePath.setAttribute('d', 'M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8z');
            removeIcon.append(removePath);
            removeButton.append(removeIcon);
            removeButton.addEventListener('click', () => {
                const nextFavorites = getFavoriteIds().filter((id) => id !== String(product.id));

                localStorage.setItem(favoriteStorageKey, JSON.stringify(nextFavorites));
                renderFavorites();
            });
            image.append(removeButton);

            cardBody.className = 'favorite-card-body';
            category.className = 'favorite-tag';
            category.textContent = product.stock > 0
                ? `Stok tersedia · ${product.stock} unit`
                : 'Stok habis';
            name.textContent = product.name;
            description.textContent = `Rp${new Intl.NumberFormat('id-ID').format(product.price)}`;
            cardFooter.className = 'favorite-card-footer';
            detailLink.className = 'favorite-detail-link';
            detailLink.href = product.detailUrl;
            detailLink.textContent = 'Lihat detail →';
            cardFooter.append(detailLink);
            cardBody.append(category, name, description, cardFooter);
            card.append(image, cardBody);

            return card;
        }

        function renderFavorites() {
            const savedIds = getFavoriteIds();
            const savedProducts = products.filter((product) => savedIds.includes(String(product.id)));

            favoriteGrid.replaceChildren(...savedProducts.map(createFavoriteCard));
            favoriteGrid.hidden = savedProducts.length === 0;
            emptyState.hidden = savedProducts.length > 0;
            favoriteCount.textContent = String(savedProducts.length);
            favoriteCountLabel.textContent = 'produk tersimpan';
        }

        renderFavorites();
    </script>
</body>

</html>
