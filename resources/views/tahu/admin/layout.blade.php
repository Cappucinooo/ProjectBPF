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
            --food-red: #a45b4e;
            --food-red-dark: #81463c;
            --food-cream: #f7f6f3;
            --food-ink: #292a27;
            --food-muted: #777872;
            --food-line: #e8e6e1;
        }

        body {
            min-height: 100vh;
            background: var(--food-cream);
            color: var(--food-ink);
            font-family: Inter, 'Instrument Sans', sans-serif;
        }

        .admin-header {
            border-bottom: 1px solid var(--food-line);
            background: #fff;
            color: var(--food-ink);
        }

        .admin-header .container {
            min-height: 68px;
        }

        .admin-brand {
            color: var(--food-ink);
            font-size: 1.05rem;
            font-weight: 700;
            letter-spacing: -.04em;
            text-decoration: none;
        }

        .admin-brand span {
            color: var(--food-red);
        }

        .admin-brand small {
            color: var(--food-muted);
            font-size: .72rem;
            font-weight: 500;
        }

        .admin-nav {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 1.1rem;
        }

        .admin-nav a {
            color: var(--food-muted);
            font-size: .84rem;
            font-weight: 500;
            text-decoration: none;
        }

        .admin-nav a:hover,
        .admin-nav a.is-active {
            color: var(--food-red-dark);
        }

        .admin-nav a.is-active {
            font-weight: 600;
        }

        .admin-logout {
            border: 1px solid var(--food-line);
            border-radius: 999px;
            background: #fff;
            color: var(--food-ink);
            padding: .42rem .75rem;
            font-size: .8rem;
            font-weight: 600;
        }

        .admin-logout:hover {
            border-color: #d7c2ba;
            background: #f5efeb;
            color: var(--food-red-dark);
        }

        .admin-main {
            min-height: calc(100vh - 150px);
            padding-top: 1.75rem;
            padding-bottom: 2.5rem;
        }

        .admin-main h1.h2 {
            font-size: clamp(1.45rem, 2vw, 1.75rem);
            font-weight: 700;
            letter-spacing: -.03em;
        }

        .admin-main .text-danger {
            color: var(--food-red) !important;
        }

        .admin-page-card {
            border: 1px solid var(--food-line);
            border-radius: .8rem;
            background: #fff;
            box-shadow: 0 .4rem 1.2rem rgba(41, 42, 39, .035);
        }

        .admin-page-card .table {
            --bs-table-bg: transparent;
            color: var(--food-ink);
        }

        .admin-page-card .table > :not(caption) > * > * {
            border-color: var(--food-line);
            padding: .75rem;
        }

        .admin-page-card .table thead th {
            background: #fbfaf8;
            color: var(--food-muted);
            font-size: .76rem;
            font-weight: 600;
        }

        .admin-main .btn-primary {
            --bs-btn-color: #fff;
            --bs-btn-bg: var(--food-red-dark);
            --bs-btn-border-color: var(--food-red-dark);
            --bs-btn-hover-color: #fff;
            --bs-btn-hover-bg: #69372f;
            --bs-btn-hover-border-color: #69372f;
            --bs-btn-active-bg: #69372f;
            --bs-btn-active-border-color: #69372f;
            --bs-btn-focus-shadow-rgb: 129, 70, 60;
            font-size: .84rem;
            font-weight: 600;
        }

        .admin-main .btn-outline-primary {
            --bs-btn-color: var(--food-red-dark);
            --bs-btn-border-color: #d7c2ba;
            --bs-btn-hover-color: #fff;
            --bs-btn-hover-bg: var(--food-red-dark);
            --bs-btn-hover-border-color: var(--food-red-dark);
            --bs-btn-active-bg: var(--food-red-dark);
            --bs-btn-active-border-color: var(--food-red-dark);
        }

        .admin-main .btn-outline-danger {
            --bs-btn-color: #8f5047;
            --bs-btn-border-color: #dec7c2;
            --bs-btn-hover-color: #fff;
            --bs-btn-hover-bg: #8f5047;
            --bs-btn-hover-border-color: #8f5047;
            --bs-btn-active-bg: #81463c;
            --bs-btn-active-border-color: #81463c;
        }

        .admin-main .badge.bg-danger {
            background: #f5efeb !important;
            color: var(--food-red-dark) !important;
        }

        .admin-main .transaction-status-badge {
            color: #292a27 !important;
        }

        .admin-main .form-control:focus,
        .admin-main .form-select:focus {
            border-color: #c49b90;
            box-shadow: 0 0 0 .2rem rgba(164, 91, 78, .15);
        }

        .admin-main .pagination {
            --bs-pagination-color: var(--food-red-dark);
            --bs-pagination-hover-color: #69372f;
            --bs-pagination-focus-color: #69372f;
            --bs-pagination-focus-box-shadow: 0 0 0 .2rem rgba(164, 91, 78, .15);
            --bs-pagination-active-bg: var(--food-red-dark);
            --bs-pagination-active-border-color: var(--food-red-dark);
            --bs-pagination-border-color: var(--food-line);
        }

        .admin-footer {
            border-top: 1px solid var(--food-line);
            background: #fff;
            color: var(--food-muted);
        }

        @media (max-width: 767.98px) {
            .admin-header .container {
                min-height: 64px;
            }

            .admin-nav {
                gap: .75rem;
            }

            .admin-main {
                padding-top: 1.1rem;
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
    <link rel="stylesheet" href="{{ asset('assets-admin/css/tahuyr-theme.css') }}?v={{ filemtime(public_path('assets-admin/css/tahuyr-theme.css')) }}">
</head>

<body>
    <header class="admin-header">
        <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3 py-2">
            <a class="admin-brand" href="{{ route('admin.products.index') }}">Tahu <span>YR</span> <small>Admin</small></a>
            <nav class="admin-nav" aria-label="Navigasi administrator">
                <a class="{{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}"
                    href="{{ route('admin.products.index') }}">Kelola produk</a>
                <a class="{{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}"
                    href="{{ route('admin.users.index') }}">Kelola user</a>
                <a class="{{ request()->routeIs('admin.transactions.*') ? 'is-active' : '' }}"
                    href="{{ route('admin.transactions.index') }}">Transaksi</a>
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
