<details class="customer-account-menu {{ ($showOnMobile ?? false) ? 'customer-account-menu--mobile-visible' : '' }}">
    <summary class="customer-account-menu-trigger" aria-label="Menu akun {{ auth()->user()->name }}">
        @if (auth()->user()->profile_photo_path)
            <img class="customer-account-avatar" src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}"
                alt="">
        @else
            <span class="customer-account-avatar customer-account-avatar--initial" aria-hidden="true">
                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}
            </span>
        @endif
        <span class="customer-account-name">{{ auth()->user()->name }}</span>
        <span aria-hidden="true">⌄</span>
    </summary>
    <nav class="customer-account-menu-panel" aria-label="Menu akun">
        <a href="{{ route('profile.edit') }}">Akun Saya</a>
        <a href="{{ route('cart.index') }}">Keranjang</a>
        <a href="{{ route('transactions.mine') }}">Pesanan Saya</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Log Out</button>
        </form>
    </nav>
</details>
