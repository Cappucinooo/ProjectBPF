<header class="tahu-header">
    <div class="container tahu-header-inner">
        <a class="tahu-brand" href="{{ route('products.index') }}">Tahu<span>YR</span></a>

        <nav class="tahu-nav" aria-label="Navigasi utama">
            <a href="{{ route('products.index') }}">Beranda</a>
            <a href="{{ route('products.index') }}#menu-unggulan">Produk</a>
            @auth
                @if (auth()->user()->isCustomerOrPartner())
                    <a href="{{ route('cart.index') }}">Keranjang</a>
                @endif
            @endauth
        </nav>

        <div class="tahu-header-actions">
            @auth
                @if (auth()->user()->isCustomerOrPartner())
                    @include('tahu.partials.customer-account-menu', ['showOnMobile' => false])
                @elseif (auth()->user()->isPartner())
                    <a class="tahu-header-action" href="{{ route('login.index') }}">Status mitra</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="tahu-header-action" type="submit">Keluar</button>
                    </form>
                @elseif (auth()->user()->isAdministrator())
                    <a class="tahu-header-action" href="{{ route('admin.users.index') }}">Panel admin</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="tahu-header-action" type="submit">Keluar</button>
                    </form>
                @elseif (auth()->user()->isCourier())
                    <a class="tahu-header-action" href="{{ route('courier.deliveries.index') }}">Panel kurir</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="tahu-header-action" type="submit">Keluar</button>
                    </form>
                @endif
            @else
                <a class="tahu-header-action" href="{{ route('login.index') }}">Masuk akun</a>
            @endauth
        </div>

        <details class="tahu-mobile-menu">
            <summary aria-label="Buka navigasi">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </summary>
            <nav class="tahu-mobile-menu-panel" aria-label="Navigasi seluler">
                <a href="{{ route('products.index') }}">Beranda</a>
                <a href="{{ route('products.index') }}#menu-unggulan">Produk</a>
                @auth
                    @if (auth()->user()->role === \App\Models\User::ROLE_CUSTOMER)
                        <a href="{{ route('profile.edit') }}">Akun Saya</a>
                        <a href="{{ route('cart.index') }}">Keranjang</a>
                        <a href="{{ route('transactions.mine') }}">Pesanan Saya</a>
                    @elseif (auth()->user()->isApprovedPartner())
                        <a href="{{ route('profile.edit') }}">Akun Saya</a>
                        <a href="{{ route('cart.index') }}">Keranjang</a>
                        <a href="{{ route('transactions.mine') }}">Pesanan Saya</a>
                    @elseif (auth()->user()->isPartner())
                        <span class="d-block px-3 py-2 text-muted small">
                            Status mitra: menunggu persetujuan
                        </span>
                    @elseif (auth()->user()->isAdministrator())
                        <a href="{{ route('admin.users.index') }}">Panel admin</a>
                    @elseif (auth()->user()->isCourier())
                        <a href="{{ route('courier.deliveries.index') }}">Panel kurir</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">
                            {{ auth()->user()->isCustomerOrPartner() ? 'Log Out' : 'Keluar' }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('login.index') }}">Masuk akun</a>
                @endauth
            </nav>
        </details>
    </div>
</header>
