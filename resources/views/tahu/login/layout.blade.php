<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - TahuYR</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets-admin/img/brand/dark.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/css/volt.css') }}">
    <style>
        :root {
            color-scheme: light;
            --auth-ink: #17191f;
            --auth-muted: #707480;
            --auth-line: #cbd4e1;
            --auth-gold: #e8a400;
            --auth-gold-hover: #d99700;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            background: #fff;
            color: var(--auth-ink);
            font-family: Inter, 'Instrument Sans', 'Segoe UI', sans-serif;
        }

        .auth-page {
            display: flex;
            min-height: 100vh;
            align-items: center;
            justify-content: center;
            padding: 3rem 1.5rem;
        }

        .auth-card {
            width: min(100%, 28rem);
            border: 1px solid #e1e5ec;
            border-radius: 1rem;
            background: #fff;
            padding: 2rem;
            box-shadow: 0 .75rem 2rem rgba(23, 25, 31, .06);
        }

        .auth-brand {
            display: inline-block;
            margin-bottom: 1.7rem;
            color: var(--auth-ink);
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -.06em;
            line-height: 1;
            text-decoration: none;
        }

        .auth-brand span {
            color: var(--auth-gold);
        }

        .auth-title {
            margin: 0 0 .35rem;
            color: var(--auth-ink);
            font-size: clamp(1.55rem, 5vw, 1.85rem);
            font-weight: 750;
            letter-spacing: -.04em;
            line-height: 1.25;
        }

        .auth-description {
            margin: 0 0 1.85rem;
            color: var(--auth-muted);
            font-size: .9rem;
            line-height: 1.5;
        }

        .auth-field {
            margin-bottom: 1.2rem;
        }

        .auth-label {
            display: block;
            margin-bottom: .45rem;
            color: var(--auth-ink);
            font-size: .87rem;
            font-weight: 500;
        }

        .auth-input-shell {
            position: relative;
            display: flex;
            min-height: 2.7rem;
            align-items: center;
            border: 1px solid var(--auth-line);
            border-radius: .72rem;
            background: #fff;
            transition: border-color .16s ease, box-shadow .16s ease;
        }

        .auth-input-shell:focus-within {
            border-color: #9eb4d4;
            box-shadow: 0 0 0 .2rem rgba(80, 125, 190, .12);
        }

        .auth-input-icon {
            display: inline-flex;
            width: 2.7rem;
            flex: 0 0 2.7rem;
            align-items: center;
            justify-content: center;
            color: #9198a6;
        }

        .auth-input-icon svg,
        .auth-password-toggle svg {
            width: 1.1rem;
            height: 1.1rem;
            fill: none;
            stroke: currentColor;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-width: 1.7;
        }

        .auth-input {
            width: 100%;
            min-width: 0;
            height: 2.65rem;
            border: 0;
            border-radius: inherit;
            outline: 0;
            background: transparent;
            color: var(--auth-ink);
            padding: 0 .8rem 0 0;
            font: inherit;
            font-size: .87rem;
        }

        .auth-input::placeholder {
            color: #a0a5b0;
            opacity: 1;
        }

        .auth-role-options {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .65rem;
        }

        .auth-role-option {
            position: relative;
            cursor: pointer;
        }

        .auth-role-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .auth-role-card {
            display: block;
            min-height: 2.65rem;
            border: 1px solid var(--auth-line);
            border-radius: .72rem;
            background: #fff;
            padding: .55rem .75rem;
            font: inherit;
            font-size: .87rem;
            transition: border-color .16s ease, box-shadow .16s ease, background-color .16s ease;
        }

        .auth-role-card strong,
        .auth-role-card small {
            display: block;
        }

        .auth-role-card strong {
            color: var(--auth-ink);
            font-size: .87rem;
            font-weight: 700;
        }

        .auth-role-card small {
            color: var(--auth-muted);
            font-size: .75rem;
            line-height: 1.35;
        }

        .auth-role-option input:checked + .auth-role-card {
            border-color: #d99700;
            background: #fffaf0;
            box-shadow: 0 0 0 .16rem rgba(232, 164, 0, .12);
        }

        .auth-role-option input:focus-visible + .auth-role-card {
            outline: 2px solid #9eb4d4;
            outline-offset: 2px;
        }

        .auth-password-toggle {
            display: inline-flex;
            width: 2.7rem;
            height: 2.65rem;
            flex: 0 0 2.7rem;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 0 .72rem .72rem 0;
            background: transparent;
            color: #858c9a;
            cursor: pointer;
        }

        .auth-password-toggle:hover {
            color: var(--auth-ink);
        }

        .auth-options {
            display: flex;
            min-height: 1.5rem;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin: .1rem 0 1.25rem;
        }

        .auth-remember {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            color: #555966;
            font-size: .84rem;
        }

        .auth-remember input {
            width: 1rem;
            height: 1rem;
            margin: 0;
            accent-color: var(--auth-gold);
        }

        .auth-link {
            color: #d59000;
            font-size: .84rem;
            font-weight: 650;
            text-decoration: none;
        }

        .auth-link:hover,
        .auth-link:focus-visible {
            color: #a96d00;
            text-decoration: underline;
        }

        .auth-submit {
            display: block;
            width: 100%;
            min-height: 2.65rem;
            border: 0;
            border-radius: .72rem;
            background: var(--auth-gold);
            color: #17191f;
            font: inherit;
            font-size: .9rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color .16s ease, transform .16s ease;
        }

        .auth-submit:hover {
            background: var(--auth-gold-hover);
        }

        .auth-submit:active {
            transform: translateY(1px);
        }

        .auth-switch {
            margin: 1.7rem 0 0;
            color: #626671;
            font-size: .86rem;
            text-align: center;
        }

        .auth-switch .auth-link {
            font-size: inherit;
        }

        .auth-alert {
            margin-bottom: 1.25rem;
            border-radius: .65rem;
            font-size: .86rem;
        }

        .auth-invalid {
            display: block;
            margin-top: .35rem;
            color: #b42318;
            font-size: .78rem;
        }

        @media (max-width: 575.98px) {
            .auth-page {
                padding: 2.25rem 1.25rem;
            }

            .auth-card {
                padding: 1.5rem;
            }

            .auth-brand {
                margin-bottom: 1.5rem;
            }

            .auth-description {
                margin-bottom: 1.5rem;
            }

            .auth-role-options {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <main class="auth-page">
        <section class="auth-card" aria-labelledby="auth-title">
            <a class="auth-brand" href="{{ route('products.index') }}">Tahu <span>YR</span></a>
            <h1 id="auth-title" class="auth-title">@yield('heading')</h1>
            <p class="auth-description">@yield('description')</p>
            @yield('content')
        </section>
    </main>

    <script>
        document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
            toggle.addEventListener('click', () => {
                const input = document.getElementById(toggle.dataset.passwordToggle);
                const showingPassword = input.type === 'password';

                input.type = showingPassword ? 'text' : 'password';
                toggle.setAttribute('aria-label', showingPassword ? 'Sembunyikan password' : 'Tampilkan password');
            });
        });
    </script>
</body>

</html>
