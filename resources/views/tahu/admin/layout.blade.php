<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Panel administrator Tahu YR untuk mengelola akun pengguna.">
    <title>@yield('title') - Admin Tahu YR</title>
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

        .admin-header {
            background: var(--food-red);
            color: #fff;
        }

        .admin-header .container {
            min-height: 74px;
        }

        .admin-brand {
            color: #fff;
            font-size: 1.1rem;
            font-weight: 800;
            letter-spacing: -.04em;
            text-decoration: none;
        }

        .admin-brand span {
            color: #ffe2b7;
        }

        .admin-nav {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 1.25rem;
        }

        .admin-nav a {
            color: rgba(255, 255, 255, .9);
            font-size: .9rem;
            font-weight: 700;
            text-decoration: none;
        }

        .admin-nav a:hover {
            color: #ffe2b7;
        }

        .admin-logout {
            border: 1px solid rgba(255, 255, 255, .65);
            border-radius: 999px;
            background: transparent;
            color: #fff;
            padding: .5rem .9rem;
            font-size: .85rem;
            font-weight: 700;
        }

        .admin-logout:hover {
            background: #fff;
            color: var(--food-red-dark);
        }

        .admin-main {
            min-height: calc(100vh - 150px);
            padding-top: 2rem;
            padding-bottom: 3rem;
        }

        .admin-page-card {
            border: 1px solid #eee5db;
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 .4rem 1.4rem rgba(37, 37, 37, .04);
        }

        .admin-footer {
            background: #292523;
            color: rgba(255, 255, 255, .75);
        }

        @media (max-width: 767.98px) {
            .admin-header .container {
                min-height: 64px;
            }

            .admin-nav {
                gap: .75rem;
            }

            .admin-main {
                padding-top: 1.25rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>
    <header class="admin-header">
        <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3 py-2">
            <a class="admin-brand" href="{{ route('admin.products.index') }}">Tahu <span>YR</span> <small>Admin</small></a>
            <nav class="admin-nav" aria-label="Navigasi administrator">
                <a href="{{ route('admin.products.index') }}">Kelola produk</a>
                <a href="{{ route('admin.users.index') }}">Kelola user</a>
                <a href="{{ route('products.index') }}">Lihat website</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="admin-logout" type="submit">Keluar</button>
                </form>
            </nav>
        </div>
    </header>

    <main class="admin-main container">
        @yield('content')
    </main>

    <footer class="admin-footer">
        <div class="container py-3 d-flex flex-wrap justify-content-between gap-2">
            <small>Panel administrator Tahu YR</small>
            <small>© {{ date('Y') }} Tahu YR</small>
        </div>
    </footer>
</body>

</html>
