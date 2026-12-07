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
            --food-red: #a45b4e;
            --food-red-dark: #81463c;
            --food-cream: #f7f6f3;
            --food-ink: #292a27;
            --food-muted: #777872;
            --food-line: #e8e6e1;
        }

        body {
            background: var(--food-cream);
            color: var(--food-ink);
            font-family: Inter, 'Instrument Sans', sans-serif;
        }

        a {
            color: inherit;
        }

        .site-header {
            border-bottom: 1px solid var(--food-line);
            background: rgba(255, 255, 255, .94);
            color: var(--food-ink);
        }

        .site-header .container {
            min-height: 68px;
        }

        .brand-mark {
            color: var(--food-ink);
            font-size: 1.05rem;
            font-weight: 700;
            letter-spacing: -.04em;
            text-decoration: none;
        }

        .brand-mark span {
            color: var(--food-red);
        }

        .main-nav {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .main-nav a,
        .mobile-nav a {
            color: var(--food-muted);
            font-size: .85rem;
            font-weight: 500;
            text-decoration: none;
        }

        .main-nav a:hover,
        .mobile-nav a:hover {
            color: var(--food-red-dark);
        }

        .header-action {
            display: inline-flex;
            align-items: center;
            border: 1px solid var(--food-line);
            border-radius: 999px;
            background: #fff;
            color: var(--food-ink);
            padding: .45rem .8rem;
            text-decoration: none;
            font-size: .8rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
        }

        .header-action:hover {
            border-color: #d7c2ba;
            background: #f5efeb;
            color: var(--food-red-dark);
        }

        .mobile-nav {
            display: none;
        }

        .hero {
            position: relative;
            overflow: hidden;
            min-height: 320px;
            border: 1px solid var(--food-line);
            border-radius: .9rem;
            background: #fff;
            color: var(--food-ink);
            box-shadow: 0 .5rem 1.5rem rgba(41, 42, 39, .04);
        }

        .hero-copy {
            position: relative;
            z-index: 1;
            max-width: 56%;
            padding: clamp(1.75rem, 4vw, 3.5rem);
        }

        .hero-kicker {
            color: var(--food-red);
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .hero h1 {
            max-width: 420px;
            margin: .7rem 0 .8rem;
            color: var(--food-ink);
            font-size: clamp(2rem, 4vw, 3.25rem);
            font-weight: 700;
            letter-spacing: -.05em;
            line-height: 1.05;
        }

        .hero p {
            max-width: 370px;
            color: var(--food-muted);
            font-size: .95rem;
        }

        .hero-button {
            display: inline-flex;
            align-items: center;
            margin-top: .4rem;
            border-radius: 999px;
            background: var(--food-red-dark);
            color: #fff;
            padding: .65rem 1rem;
            font-size: .85rem;
            font-weight: 600;
            text-decoration: none;
        }

        .hero-button:hover {
            background: #69372f;
            color: #fff;
        }

        .hero-product-note {
            position: absolute;
            top: 15%;
            right: 6%;
            display: flex;
            width: 35%;
            height: 70%;
            flex-direction: column;
            justify-content: center;
            overflow: hidden;
            border: 1px solid #eee8e2;
            border-radius: .75rem;
            background: #f8f5f1;
            padding: clamp(1.25rem, 3vw, 2rem);
        }

        .hero-product-note::after {
            position: absolute;
            right: -2.5rem;
            bottom: -3rem;
            width: 10rem;
            height: 10rem;
            border-radius: 50%;
            background: #efe5dc;
            content: '';
        }

        .hero-product-label {
            position: relative;
            z-index: 1;
            color: var(--food-red);
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .hero-product-name {
            position: relative;
            z-index: 1;
            margin-top: .5rem;
            font-size: clamp(1.1rem, 2vw, 1.5rem);
            font-weight: 600;
        }

        .hero-product-caption {
            position: relative;
            z-index: 1;
            margin-top: .35rem;
            color: var(--food-muted);
            font-size: .82rem;
        }

        .section-heading {
            margin-bottom: 1rem;
        }

        .section-heading h2 {
            margin: 0;
            font-size: clamp(1.25rem, 2vw, 1.55rem);
            font-weight: 700;
            letter-spacing: -.03em;
        }

        .section-heading p {
            margin: .25rem 0 0;
            color: var(--food-muted);
            font-size: .875rem;
        }

        .category-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 210px), 250px));
            gap: .75rem;
        }

        .category-button {
            display: flex;
            min-height: 62px;
            align-items: center;
            gap: .7rem;
            border: 1px solid var(--food-line);
            border-radius: .7rem;
            background: #fff;
            padding: .65rem .8rem;
            text-align: left;
            transition: border-color .2s ease, background-color .2s ease;
        }

        .category-button:hover,
        .category-button[aria-pressed="true"] {
            border-color: #d8c3bb;
            background: #fbf8f6;
        }

        .category-symbol {
            display: grid;
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            place-items: center;
            border-radius: 50%;
            background: #f5efeb;
            color: var(--food-red);
            font-size: .85rem;
            font-weight: 700;
        }

        .category-name {
            display: block;
            font-size: .875rem;
            font-weight: 600;
        }

        .category-count {
            display: block;
            color: var(--food-muted);
            font-size: .7rem;
        }

        .featured-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(100%, 245px), 280px));
            gap: 1rem;
        }

        .menu-card {
            min-width: 0;
            overflow: hidden;
            border: 1px solid var(--food-line);
            border-radius: .75rem;
            background: #fff;
            box-shadow: 0 .35rem 1rem rgba(41, 42, 39, .035);
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .menu-card:hover {
            border-color: #d8c3bb;
            box-shadow: 0 .6rem 1.5rem rgba(41, 42, 39, .08);
        }

        .menu-image {
            aspect-ratio: 1.4;
        }

        .menu-card-body {
            padding: .85rem;
        }

        .menu-tag {
            color: var(--food-red);
            font-size: .65rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .menu-card h3 {
            margin: .3rem 0;
            font-size: .95rem;
            font-weight: 600;
        }

        .menu-card p {
            min-height: 1.25rem;
            margin-bottom: .65rem;
            color: var(--food-muted);
            font-size: .8rem;
        }

        .menu-price {
            color: var(--food-ink);
            font-size: .9rem;
            font-weight: 700;
        }

        .menu-link {
            color: var(--food-red);
            font-size: .78rem;
            font-weight: 600;
            text-decoration: none;
        }

        .menu-link:hover {
            color: var(--food-red-dark);
        }

        .product-empty-state {
            grid-column: 1 / -1;
            border: 1px dashed var(--food-line);
            border-radius: .75rem;
            background: #fff;
            padding: 2rem 1.25rem;
            text-align: center;
        }

        .product-empty-state h3 {
            margin-bottom: .5rem;
            font-size: 1rem;
            font-weight: 600;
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
            outline: 2px solid var(--food-red);
            outline-offset: -2px;
        }

        .site-footer {
            border-top: 1px solid var(--food-line);
            background: #fff;
            color: var(--food-muted);
        }

        .site-footer a {
            color: var(--food-ink);
            text-decoration: none;
        }

        .site-footer a:hover {
            color: var(--food-red-dark);
        }

        @media (max-width: 991.98px) {
            .hero {
                min-height: 300px;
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
                position: relative;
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
                position: absolute;
                top: calc(100% + .75rem);
                right: 0;
                z-index: 10;
                min-width: 180px;
                border: 1px solid var(--food-line);
                border-radius: .75rem;
                background: #fff;
                padding: .9rem;
                box-shadow: 0 .6rem 1.5rem rgba(41, 42, 39, .1);
            }

            .mobile-nav:not([open]) .mobile-nav-links {
                display: none;
            }

            .mobile-nav-action {
                border: 0;
                background: transparent;
                color: var(--food-ink);
                padding: 0;
                font: inherit;
                font-size: .9rem;
                font-weight: 500;
                text-align: left;
            }

            .hero {
                min-height: 0;
            }

            .hero-copy {
                max-width: 100%;
                padding: 1.5rem 1.25rem 1rem;
            }

            .hero h1 {
                max-width: 360px;
                font-size: clamp(2rem, 9vw, 2.75rem);
            }

            .hero-product-note {
                position: relative;
                top: auto;
                right: auto;
                width: calc(100% - 2.5rem);
                height: auto;
                min-height: 120px;
                margin: 0 1.25rem 1.25rem;
                padding: 1.25rem;
            }

            .featured-grid {
                grid-template-columns: repeat(auto-fill, minmax(min(100%, 220px), 1fr));
                gap: .75rem;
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
                <div class="hero-product-note">
                    <span class="hero-product-label">Pilihan Tahu YR</span>
                    <span class="hero-product-name">
                        {{ $products->isNotEmpty() ? $products->first()->name : 'Segar untuk keluarga' }}
                    </span>
                    <span class="hero-product-caption">Untuk kebutuhan rumah hingga usaha.</span>
                </div>
            </div>
        </section>

        <section id="kategori" class="container pt-3 pb-4" aria-labelledby="category-title">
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

        <section id="menu-unggulan" class="container pt-3 pb-5" aria-labelledby="featured-title">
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