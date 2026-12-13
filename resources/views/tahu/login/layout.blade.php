<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Tahu</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets-admin/img/brand/dark.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/css/volt.css') }}">
    <style>
        body {
            min-height: 100vh;
            background: #f5f8fb;
        }

        .auth-card {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 1rem 3rem rgba(17, 24, 39, 0.1);
        }

        .auth-illustration {
            display: block;
            width: min(100%, 34rem);
            margin: 0 auto 2rem;
        }

        .auth-link {
            color: #6f42c1;
            text-decoration: none;
            transition: color 0.15s ease-in-out;
        }

        .auth-link:visited {
            color: #198754;
        }

        .auth-link:hover,
        .auth-link:focus-visible {
            color: #0d6efd;
            text-decoration: underline;
        }

        .auth-link:active {
            color: #dc3545;
        }
    </style>
    @include('tahu.partials.site-assets')
</head>

<body>
    @include('tahu.partials.site-header')

    <main class="d-flex flex-grow-1 align-items-center py-5">
        <div class="container">
            <div class="row justify-content-center align-items-center g-5">
                <section class="col-lg-6 d-none d-lg-block">
                    <img src="{{ asset('assets-admin/img/illustrations/signin.svg') }}" alt=""
                        class="auth-illustration">
                    <div class="text-center">
                        <h2 class="h3 fw-bolder">Selamat datang di Tahu</h2>
                        <p class="text-gray-500 mb-0">Kelola akun Anda dengan mudah dan aman.</p>
                    </div>
                </section>

                <section class="col-12 col-md-9 col-lg-5">
                    <div class="card auth-card">
                        @yield('content')
                    </div>
                </section>
            </div>
        </div>
    </main>

    @include('tahu.partials.site-footer')

    <script src="{{ asset('assets-admin/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
