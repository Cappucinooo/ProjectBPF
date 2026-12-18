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
            min-height: 430px;
            border: 1px solid var(--food-line);
            border-radius: .9rem;
            background: #fff;
            color: var(--food-ink);
            box-shadow: 0 .5rem 1.5rem rgba(41, 42, 39, .04);
        }

        .hero-copy {
            position: relative;
            z-index: 1;
            display: flex;
            width: 45%;
            min-height: 430px;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            max-width: 45%;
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
            font-size: clamp(1.75rem, 3.2vw, 2.5rem);
            font-weight: 700;
            letter-spacing: -.05em;
            line-height: 1.12;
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

        .hero-product-gallery {
            position: absolute;
            top: 0;
            right: 0;
            width: 53%;
            height: 100%;
            overflow: hidden;
            border-radius: 0 .85rem .85rem 0;
            background: transparent;
        }

        .hero-product-card {
            position: absolute;
            top: 50%;
            display: block;
            width: 38%;
            height: 76%;
            overflow: hidden;
            border: 0;
            border-radius: 1.15rem;
            background: transparent;
            padding: 0;
            cursor: pointer;
            transition:
                left .45s ease,
                width .45s ease,
                height .45s ease,
                opacity .45s ease,
                transform .45s ease,
                filter .18s ease,
                box-shadow .18s ease;
        }

        .hero-product-card img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-product-card[data-position="active"] {
            z-index: 4;
            left: 53%;
            width: 44%;
            height: 78%;
            opacity: 1;
            transform: translate(-50%, -50%) rotate(0) scale(1);
        }

        .hero-product-card[data-position="previous"] {
            z-index: 3;
            left: 20%;
            opacity: .9;
            transform: translate(-50%, -50%) rotate(-8deg) scale(.82);
        }

        .hero-product-card[data-position="next"] {
            z-index: 3;
            left: 84%;
            opacity: .9;
            transform: translate(-50%, -50%) rotate(8deg) scale(.82);
        }

        .hero-product-card[data-position="far"] {
            z-index: 1;
            left: 2%;
            width: 30%;
            height: 66%;
            opacity: .56;
            transform: translate(-50%, -50%) rotate(-14deg) scale(.72);
        }

        .hero-product-card:focus-visible {
            outline: 3px solid #fff;
            outline-offset: 2px;
        }

        .hero-product-card:hover {
            filter: brightness(1.08);
            box-shadow: 0 .65rem 1.3rem rgba(41, 55, 64, .22);
        }

        .hero-product-card:active {
            filter: brightness(.92);
            box-shadow: 0 .12rem .3rem rgba(41, 55, 64, .18);
        }

            .hero-selected-product {
            margin: 0 0 .35rem;
            font-size: clamp(1.1rem, 2vw, 1.45rem);
            font-weight: 700;
        }

        .hero-selected-description {
            min-height: 3rem;
            margin-bottom: .7rem;
            color: var(--food-muted);
            font-size: .95rem;
            line-height: 1.6;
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

        .featured-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1rem;
        }

        .location-map-card {
            overflow: hidden;
            border: 1px solid var(--food-line);
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 .55rem 1.5rem rgba(41, 55, 64, .06);
        }

        .location-map-frame {
            display: block;
            width: 100%;
            height: 420px;
            border: 0;
        }

        .location-map-actions {
            display: flex;
            justify-content: flex-end;
            border-top: 1px solid var(--food-line);
            padding: 1rem;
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
            display: block;
            width: calc(100% - 1.5rem);
            aspect-ratio: 1 / 1;
            margin: .75rem;
            border-radius: .75rem;
            object-fit: cover;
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
                min-height: 400px;
            }

            .hero-copy {
                min-height: 400px;
            }

            .featured-grid {
                grid-template-columns: repeat(4, minmax(220px, 1fr));
                overflow-x: auto;
                padding-bottom: .75rem;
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
                width: 100%;
                min-height: auto;
                padding: 1.5rem 1.25rem 1rem;
            }

            .hero h1 {
                max-width: 360px;
                font-size: clamp(1.7rem, 7vw, 2.2rem);
            }

            .hero-product-gallery {
                position: relative;
                top: auto;
                right: auto;
                width: 100%;
                height: 330px;
                border-radius: 0 0 .85rem .85rem;
            }

            .hero-product-card {
                width: 38%;
                height: 78%;
            }

            .hero-product-card[data-position="active"] {
                left: 52%;
                width: 48%;
                height: 80%;
            }

            .hero-product-card[data-position="previous"] {
                left: 19%;
            }

            .hero-product-card[data-position="next"] {
                left: 85%;
            }

            .hero-product-card[data-position="far"] {
                left: 2%;
                width: 30%;
                height: 65%;
            }

            .hero-selected-description {
                min-height: 0;
            }

            .featured-grid {
                gap: .75rem;
            }

            .location-map-frame {
                height: 320px;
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
    @include('tahu.partials.site-assets')
</head>

<body>
    @include('tahu.partials.site-header')

    <main>
        <section class="container py-4 py-lg-5" aria-labelledby="hero-title">
            <div class="hero">
                <div class="hero-copy">
                    <h1 id="hero-title">Dapatkan Produk Berkualitas Kami</h1>
                    <div aria-live="polite" aria-atomic="true">
                        <h2 class="hero-selected-product" id="showcase-name">{{ $showcaseProducts[0]['name'] }}</h2>
                        <p class="hero-selected-description" id="showcase-description">
                            {{ $showcaseProducts[0]['description'] }}
                        </p>
                    </div>
                    <a class="hero-button" href="#menu-unggulan">Lihat produk <span class="ms-2" aria-hidden="true">→</span></a>
                </div>
                <div class="hero-product-gallery" role="group" aria-label="Pilih produk untuk melihat deskripsinya">
                    @foreach ($showcaseProducts as $index => $showcaseProduct)
                        <button class="hero-product-card" type="button" data-product-option
                            data-name="{{ $showcaseProduct['name'] }}"
                            data-image="{{ $showcaseProduct['image'] }}"
                            data-description="{{ $showcaseProduct['description'] }}"
                            aria-label="Pilih {{ $showcaseProduct['name'] }}"
                            aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"
                            data-position="{{ $index === 0 ? 'active' : ($index === 1 ? 'next' : ($index === 2 ? 'far' : 'previous')) }}">
                            <img src="{{ $showcaseProduct['image'] }}" alt="{{ $showcaseProduct['name'] }}"
                                @if ($index > 1) loading="lazy" @endif>
                        </button>
                    @endforeach
                </div>
            </div>
        </section>

        @include('tahu.partials.brand-benefits')

        <section id="menu-unggulan" class="container pt-3 pb-5" aria-labelledby="featured-title">
            <div class="section-heading">
                <div>
                    <h2 id="featured-title">Produk TahuYR </h2>
                    <p>Pilih produk sesuai kebutuhan Anda.</p>
                </div>
            </div>

            @if (session('status'))
                <div class="alert alert-success" role="status">{{ session('status') }}</div>
            @endif
            @auth
                @if (auth()->user()->isPartner() && auth()->user()->partner_status === \App\Models\User::PARTNER_STATUS_PENDING)
                    <div class="alert alert-warning" role="status">
                        Pendaftaran mitra Anda menunggu persetujuan admin. Fitur pembelian mitra akan aktif setelah disetujui.
                    </div>
                @elseif (auth()->user()->isPartner() && auth()->user()->partner_status === \App\Models\User::PARTNER_STATUS_REJECTED)
                    <div class="alert alert-danger" role="status">
                        Pendaftaran mitra Anda ditolak. Silakan hubungi admin untuk informasi lebih lanjut.
                    </div>
                @endif
            @endauth

            <div class="featured-grid">
                @forelse ($products as $item)
                    <article class="menu-card">
                        <a class="menu-card-link" href="{{ route('products.show', $item) }}">
                            <img class="menu-image" src="{{ asset('storage/'.$item->image_path) }}"
                                alt="{{ $item->name }}" loading="lazy">
                            <div class="menu-card-body">
                                @if ($item->stock === 0)
                                    <span class="menu-tag">Stok habis</span>
                                @elseif ($item->stock <= $item->limited_stock_threshold)
                                    <span class="menu-tag">Stok terbatas</span>
                                @else
                                    <span class="menu-tag">Stok tersedia</span>
                                @endif
                                <h3>{{ $item->name }}</h3>
                                <p>{{ $item->stock }} unit tersedia</p>
                                <p class="small text-muted mb-2">
                                    Pembaruan stok: {{ $item->updated_at?->locale('id')->diffForHumans() ?? 'Belum tersedia' }}
                                </p>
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

        <section class="container pt-3 pb-5" aria-labelledby="location-title">
            <div class="section-heading">
                <h2 id="location-title">Lokasi TahuYR</h2>
            </div>
            <div class="location-map-card">
                <iframe
                    class="location-map-frame"
                    title="Peta interaktif lokasi TahuYR"
                    src="https://maps.google.com/maps?q=Jl.+Anak+Bangsa%2C+Kelurahan+Sialang+Sakti%2C+Tenayan+Raya%2C+Kota+Pekanbaru%2C+Riau+28131&amp;z=15&amp;output=embed"
                    loading="eager"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen></iframe>
                <div class="location-map-actions">
                    <a
                        class="btn btn-primary"
                        href="https://www.google.com/maps/search/?api=1&amp;query=Jl.+Anak+Bangsa%2C+Kelurahan+Sialang+Sakti%2C+Tenayan+Raya%2C+Kota+Pekanbaru%2C+Riau+28131"
                        target="_blank"
                        rel="noopener noreferrer">Lihat di Google Maps</a>
                </div>
            </div>
        </section>
    </main>

    @include('tahu.partials.site-footer')

    <script>
        const showcaseName = document.querySelector('#showcase-name');
        const showcaseDescription = document.querySelector('#showcase-description');
        const showcaseOptions = document.querySelectorAll('[data-product-option]');

        function selectShowcaseProduct(selectedOption) {
            const selectedIndex = Array.from(showcaseOptions).indexOf(selectedOption);
            const productCount = showcaseOptions.length;

            showcaseOptions.forEach((option, index) => {
                const position = (index - selectedIndex + productCount) % productCount;
                const productPosition = position === 0
                    ? 'active'
                    : position === 1
                        ? 'next'
                        : position === productCount - 1
                            ? 'previous'
                            : 'far';

                option.dataset.position = productPosition;
                option.setAttribute('aria-pressed', String(position === 0));
            });

            showcaseName.textContent = selectedOption.dataset.name;
            showcaseDescription.textContent = selectedOption.dataset.description;
        }

        showcaseOptions.forEach((option) => {
            option.addEventListener('click', () => selectShowcaseProduct(option));
        });
    </script>
</body>

</html>