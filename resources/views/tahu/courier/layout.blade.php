<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Kurir Tahu YR</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets-admin/img/brand/dark.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/css/volt.css') }}">
    <style>
        body {
            min-height: 100vh;
            background: #f7f6f3;
            color: #292a27;
            font-family: Inter, 'Instrument Sans', 'Segoe UI', sans-serif;
        }

        .courier-header {
            border-bottom: 1px solid #e8e6e1;
            background: #fff;
        }

        .courier-brand {
            color: #292a27;
            font-weight: 700;
            text-decoration: none;
        }

        .courier-brand span {
            color: #a45b4e;
        }

        .courier-logout {
            border: 1px solid #e8e6e1;
            border-radius: 999px;
            background: #fff;
            color: #292a27;
            padding: .42rem .75rem;
            font-size: .85rem;
            font-weight: 600;
        }

        .courier-card {
            border: 1px solid #e8e6e1;
            border-radius: .8rem;
            background: #fff;
            box-shadow: 0 .4rem 1.2rem rgba(41, 42, 39, .035);
        }

        .courier-muted {
            color: #65675f;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('assets-admin/css/tahuyr-theme.css') }}?v={{ filemtime(public_path('assets-admin/css/tahuyr-theme.css')) }}">
</head>

<body>
    <header class="courier-header">
        <div class="container py-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <a class="courier-brand" href="{{ route('courier.deliveries.index') }}">
                Tahu <span>YR</span> <small class="text-secondary">Kurir</small>
            </a>
            <div class="d-flex align-items-center gap-3">
                <span class="small">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="courier-logout" type="submit">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="container py-4 py-md-5">
        @yield('content')
    </main>
</body>

</html>
