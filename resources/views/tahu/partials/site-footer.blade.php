<footer class="tahu-footer">
    <div class="container tahu-footer-grid">
        <section class="tahu-footer-about">
            <h2 class="tahu-footer-brand">TahuYR</h2>
            <p>
                TahuYR menghadirkan tahu segar dan berkualitas dari Pekanbaru untuk kebutuhan keluarga maupun usaha.
                Kami berkomitmen menjaga mutu dan memberikan pelayanan terbaik.
            </p>
        </section>

        <section>
            <h2 class="tahu-footer-heading">Menu</h2>
            <nav class="tahu-footer-links" aria-label="Menu footer">
                <a href="{{ route('products.index') }}">Beranda</a>
                <a href="{{ route('products.index') }}#menu-unggulan">Produk</a>
                @auth
                    @if (auth()->user()->role === \App\Models\User::ROLE_CUSTOMER)
                        <a href="{{ route('cart.index') }}">Keranjang</a>
                    @endif
                @endauth
            </nav>
        </section>

        <section>
            <h2 class="tahu-footer-heading">Produk</h2>
            <nav class="tahu-footer-links" aria-label="Produk TahuYR">
                @forelse ($footerProducts as $product)
                    <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                @empty
                    <span>Belum ada produk tersedia.</span>
                @endforelse
            </nav>
        </section>

        <section>
            <h2 class="tahu-footer-heading">Kontak Kami</h2>
            <ul class="tahu-footer-contact">
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"></path>
                        <circle cx="12" cy="10" r="2.5"></circle>
                    </svg>
                    <span>Jl. Anak Bangsa, Kelurahan Sialang Sakti, Tenayan Raya, Kota Pekanbaru, Riau 28131</span>
                </li>
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M6.6 3.8 9 3l2 5-2.2 1.6a15 15 0 0 0 5.6 5.6L16 13l5 2-.8 2.4a3 3 0 0 1-3.3 2.1A17 17 0 0 1 4.5 7.1a3 3 0 0 1 2.1-3.3Z"></path>
                    </svg>
                    <a href="tel:085364064019">085364064019</a>
                </li>
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                        <path d="m4 7 8 6 8-6"></path>
                    </svg>
                    <a href="mailto:tahuYR@gmail.com">tahuYR@gmail.com</a>
                </li>
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 7v5l3 2"></path>
                    </svg>
                    <span>Setiap hari, 06:00 - 17:00</span>
                </li>
            </ul>
        </section>
    </div>
    <div class="container tahu-footer-copyright">© {{ date('Y') }} TahuYR</div>
</footer>
