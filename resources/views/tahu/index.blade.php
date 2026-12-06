<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Temukan produk tahu segar dari Tahu YR.">
    <title>Tahu YR - Menu Tahu</title>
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

        .hero {
            position: relative;
            overflow: hidden;
            min-height: 380px;
            border-radius: 1rem;
            background:
                radial-gradient(ellipse at 87% 45%, rgba(255, 255, 255, .12) 0 17%, transparent 17.3%),
                linear-gradient(115deg, #f25457 0%, var(--food-red) 58%, var(--food-red-dark) 100%);
            color: #fff;
            box-shadow: 0 1rem 2rem rgba(120, 45, 37, .12);
        }

        .hero-copy {
            position: relative;
            z-index: 1;
            max-width: 57%;
            padding: clamp(2rem, 6vw, 5rem);
        }

        .hero-kicker {
            color: #ffe2b7;
            font-size: .85rem;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .hero h1 {
            max-width: 440px;
            margin: .8rem 0 1rem;
            color: #fff;
            font-size: clamp(2.5rem, 5vw, 4.5rem);
            font-weight: 800;
            letter-spacing: -.06em;
            line-height: .98;
        }

        .hero p {
            max-width: 390px;
            color: rgba(255, 255, 255, .85);
            font-size: 1.05rem;
        }

        .hero-button {
            display: inline-flex;
            align-items: center;
            margin-top: .75rem;
            border-radius: 999px;
            background: #fff;
            color: var(--food-red-dark);
            padding: .85rem 1.35rem;
            font-weight: 800;
            text-decoration: none;
        }

        .hero-button:hover {
            background: #ffe2b7;
            color: var(--food-red-dark);
        }

        .hero-image-placeholder {
            position: absolute;
            top: 12%;
            right: 7%;
            width: 35%;
            height: 76%;
            border-radius: 50%;
            opacity: .8;
        }

        .promo-badge {
            position: absolute;
            top: 15%;
            right: 9%;
            z-index: 2;
            display: grid;
            width: 104px;
            height: 104px;
            place-content: center;
            border-radius: 50%;
            background: #fff;
            color: var(--food-red);
            text-align: center;
            font-size: .78rem;
            font-weight: 800;
            line-height: 1.2;
            transform: rotate(8deg);
        }

        .promo-badge strong {
            font-size: 1.4rem;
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

        .section-heading {
            margin-bottom: 1.5rem;
        }

        .section-heading h2 {
            margin: 0;
            font-size: clamp(1.5rem, 3vw, 2rem);
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .section-heading p {
            margin: .35rem 0 0;
            color: var(--food-muted);
        }

        .category-list {
            display: grid;
            grid-auto-columns: minmax(145px, 1fr);
            grid-auto-flow: column;
            gap: 1rem;
            overflow-x: auto;
            padding: .25rem .1rem 1rem;
            scrollbar-width: thin;
        }

        .category-button {
            display: flex;
            min-height: 76px;
            align-items: center;
            gap: .85rem;
            border: 1px solid #eee5db;
            border-radius: .85rem;
            background: #fff;
            padding: .8rem 1rem;
            text-align: left;
            transition: border-color .2s ease, transform .2s ease, box-shadow .2s ease;
        }

        .category-button:hover,
        .category-button[aria-pressed="true"] {
            border-color: var(--food-red);
            box-shadow: 0 .4rem 1.2rem rgba(120, 45, 37, .08);
            transform: translateY(-2px);
        }

        .category-symbol {
            display: grid;
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            place-items: center;
            border-radius: 50%;
            background: #fff0e8;
            color: var(--food-red);
            font-weight: 800;
        }

        .category-name {
            display: block;
            font-weight: 800;
        }

        .category-count {
            display: block;
            color: var(--food-muted);
            font-size: .75rem;
        }

        .featured-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1.25rem;
        }

        .menu-card {
            flex: 1 1 360px;
            width: 100%;
            max-width: 440px;
            overflow: hidden;
            border: 1px solid #eee5db;
            border-radius: .9rem;
            background: #fff;
            box-shadow: 0 .4rem 1.4rem rgba(37, 37, 37, .035);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .menu-card:hover {
            box-shadow: 0 .9rem 2rem rgba(37, 37, 37, .1);
            transform: translateY(-4px);
        }

        .menu-image {
            aspect-ratio: 1.25;
        }

        .menu-card-body {
            padding: 1rem;
        }

        .menu-tag {
            color: var(--food-red);
            font-size: .72rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        .menu-card h3 {
            margin: .4rem 0 .5rem;
            font-size: 1rem;
            font-weight: 800;
        }

        .menu-card p {
            min-height: 2.5rem;
            margin-bottom: .85rem;
            color: var(--food-muted);
            font-size: .85rem;
        }

        .menu-price {
            color: var(--food-ink);
            font-size: 1rem;
            font-weight: 800;
        }

        .menu-link {
            color: var(--food-red);
            font-size: .85rem;
            font-weight: 800;
            text-decoration: none;
        }

        .menu-link:hover {
            color: var(--food-red-dark);
        }

        .product-empty-state {
            grid-column: 1 / -1;
            border: 1px dashed #e2d5c9;
            border-radius: .9rem;
            background: rgba(255, 255, 255, .72);
            padding: 2.5rem 1.5rem;
            text-align: center;
        }

        .product-empty-state h3 {
            margin-bottom: .5rem;
            font-weight: 800;
        }

        .product-empty-state p {
            margin-bottom: 0;
            color: var(--food-muted);
        }

        .menu-card-link {
            display: block;
            height: 100%;
            color: inherit;
            text-decoration: none;
        }

        .menu-image {
            display: block;
            width: 100%;
            object-fit: cover;
        }

        .menu-card-link:focus-visible {
            outline: 3px solid var(--food-red);
            outline-offset: -3px;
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

        @media (max-width: 991.98px) {
            .hero {
                min-height: 340px;
            }

            .hero-image-placeholder {
                right: 3%;
                width: 38%;
            }

            .promo-badge {
                right: 5%;
                width: 84px;
                height: 84px;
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

            .hero {
                min-height: 570px;
            }

            .hero-copy {
                max-width: 100%;
                padding: 2rem 1.5rem;
            }

            .hero h1 {
                max-width: 390px;
                font-size: clamp(2.6rem, 12vw, 4rem);
            }

            .hero-image-placeholder {
                top: auto;
                right: 7%;
                bottom: 6%;
                width: 42%;
                height: 23%;
            }

            .promo-badge {
                top: auto;
                right: 5%;
                bottom: 22%;
                width: 74px;
                height: 74px;
                font-size: .65rem;
            }

            .promo-badge strong {
                font-size: 1.1rem;
            }

            .featured-grid {
                gap: .85rem;
            }

            .menu-card-body {
                padding: .8rem;
            }

            .menu-card p {
                min-height: 3.2rem;
                font-size: .78rem;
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
            <a class="brand-mark" href="{{ url('/') }}">Tahu <span>YR</span></a>

            <nav class="main-nav" aria-label="Navigasi utama">
                <a href="{{ url('/') }}">Beranda</a>
                <a href="#kategori">Kategori</a>
                <a href="#menu-unggulan">Produk</a>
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
                    <a href="{{ url('/') }}">Beranda</a>
                    <a href="#kategori">Kategori</a>
                    <a href="#menu-unggulan">Produk</a>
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

    <main>
        <section class="container py-4 py-lg-5" aria-labelledby="hero-title">
            <div class="hero">
                <div class="hero-copy">
                    <div class="hero-kicker">Tahu segar, siap untuk kebutuhan distribusi</div>
                    <h1 id="hero-title">Dapatkan tahu berkualitas</h1>
                    <p>Produk tahu segar untuk kebutuhan pasar, warung, rumah makan, dan keluarga.</p>
                    <a class="hero-button" href="#menu-unggulan">Lihat produk <span class="ms-2" aria-hidden="true">→</span></a>
                </div>
                <div class="image-skeleton hero-image-placeholder" role="img" aria-label="Placeholder gambar tahu">
                    <span>Gambar segera hadir</span>
                </div>
                <div class="promo-badge" aria-label="Menu spesial">
                    PESAN
                    <strong>GROSIR</strong>
                </div>
            </div>
        </section>

        <section id="kategori" class="container py-4" aria-labelledby="category-title">
            <div class="section-heading">
                <h2 id="category-title">Jelajahi kategori</h2>
                <p>Jelajahi produk yang tersedia dari Tahu YR.</p>
            </div>
            <div class="category-list" role="group" aria-label="Filter menu berdasarkan kategori">
                @foreach ($categories as $category)
                    <button class="category-button" type="button"
                        data-filter="{{ strtolower($category['name']) }}"
                        aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                        <span class="category-symbol" aria-hidden="true">{{ substr($category['name'], 0, 1) }}</span>
                        <span>
                            <span class="category-name">{{ $category['name'] }}</span>
                            <span class="category-count">{{ $category['count'] }}</span>
                        </span>
                    </button>
                @endforeach
            </div>
        </section>

        <section id="menu-unggulan" class="container py-4 py-lg-5" aria-labelledby="featured-title">
            <div class="section-heading d-flex flex-wrap align-items-end justify-content-between gap-3">
                <div>
                    <h2 id="featured-title">Produk TahuYR </h2>
                    <p>Pilih produk sesuai kebutuhan Anda.</p>
                </div>
                <a class="menu-link" href="#kategori">Jelajahi produk <span aria-hidden="true">→</span></a>
            </div>

            <div class="featured-grid">
                @forelse ($products as $item)
                    <article class="menu-card" data-category="semua">
                        <a class="menu-card-link" href="{{ route('products.show', $item) }}">
                            <img class="menu-image" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->image_path) }}"
                                alt="{{ $item->name }}" loading="lazy">
                            <div class="menu-card-body">
                                <span class="menu-tag">{{ $item->stock > 0 ? 'Stok tersedia' : 'Stok habis' }}</span>
                                <h3>{{ $item->name }}</h3>
                                <p>{{ $item->stock }} unit tersedia</p>
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <span class="menu-price">Rp{{ number_format($item->price, 0, ',', '.') }}</span>
                                    <span class="menu-link">Lihat detail <span aria-hidden="true">→</span></span>
                                </div>
                            </div>
                        </a>
                    </article>
                @empty
                    <div class="product-empty-state">
                        <h3>Belum ada produk</h3>
                        <p>Produk baru akan tampil di sini setelah ditambahkan.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </main>

    <footer id="kontak" class="site-footer mt-4">
        <div class="container py-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <a class="brand-mark" href="{{ url('/') }}">Tahu <span>YR</span></a>
                <p class="mb-0 mt-2 small">Tahu segar dengan rasa yang istimewa.</p>
            </div>
            <nav class="d-flex flex-wrap gap-3 small" aria-label="Navigasi footer">
                <a href="#kategori">Kategori</a>
                <a href="#menu-unggulan">Produk</a>
                @if (! auth()->user()?->isAdministrator())
                    <a href="{{ route('favorites.index') }}">Favorite</a>
                @endif
                <a href="{{ route('login.index') }}">Masuk akun</a>
            </nav>
            <small class="w-100 pt-3 border-top border-secondary">© {{ date('Y') }} Tahu YR</small>
        </div>
    </footer>

    <script>
        const categoryButtons = document.querySelectorAll('.category-button');
        const menuCards = document.querySelectorAll('.menu-card');

        categoryButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const selectedCategory = button.dataset.filter;

                categoryButtons.forEach((categoryButton) => {
                    categoryButton.setAttribute(
                        'aria-pressed',
                        String(categoryButton === button)
                    );
                });

                menuCards.forEach((card) => {
                    const isVisible = selectedCategory === 'semua'
                        || card.dataset.category === selectedCategory;

                    card.hidden = !isVisible;
                });
            });
        });
    </script>
</body>

</html>