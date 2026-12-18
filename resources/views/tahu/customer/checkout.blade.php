<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout - Tahu YR</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets-admin/img/brand/dark.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/css/volt.css') }}">
    <style>
        body {
            min-height: 100vh;
            background: #f7f6f3;
            color: #292a27;
            font-family: Inter, 'Instrument Sans', 'Segoe UI', sans-serif;
        }

        .checkout-header {
            border-bottom: 1px solid #e8e6e1;
            background: #fff;
        }

        .checkout-header .container {
            min-height: 68px;
        }

        .checkout-brand {
            color: #292a27;
            font-weight: 700;
            text-decoration: none;
        }

        .checkout-brand span {
            color: #a45b4e;
        }

        .checkout-title,
        .checkout-section-title {
            color: #292a27;
        }

        .checkout-description,
        .checkout-help,
        .checkout-address-summary {
            color: #555950;
        }

        .checkout-address-option {
            display: flex;
            align-items: flex-start;
            gap: .75rem;
            border: 1px solid #e8e6e1;
            border-radius: .65rem;
            padding: .9rem;
        }

        .checkout-address-option:has(input:checked) {
            border-color: #a45b4e;
            background: #fbf7f4;
        }

        .checkout-address-fields {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        .checkout-address-fields .full-width {
            grid-column: 1 / -1;
        }

        .checkout-label {
            color: #292a27;
            font-weight: 600;
        }

        .checkout-payment-option {
            display: flex;
            align-items: flex-start;
            gap: .75rem;
            border: 1px solid #e8e6e1;
            border-radius: .65rem;
            padding: 1rem;
        }

        .checkout-payment-option:has(input:checked) {
            border-color: #a45b4e;
            background: #fbf7f4;
        }

        .checkout-payment-option--disabled {
            background: #f5f5f4;
            color: #777872;
        }

        .checkout-submit {
            min-width: 190px;
        }

        .checkout-summary {
            width: 100%;
        }

        @media (max-width: 575.98px) {
            .checkout-address-fields {
                grid-template-columns: 1fr;
            }

            .checkout-address-fields .full-width {
                grid-column: auto;
            }
        }
    </style>
    @include('tahu.partials.site-assets')
</head>

<body>
    @include('tahu.partials.site-header')

    <main class="container py-4 py-md-5">
        <div class="mb-4">
            <p class="text-uppercase fw-bold small mb-2" style="color: #81463c;">Selesaikan pesanan</p>
            <h1 class="checkout-title h2 fw-bolder mb-1">Checkout</h1>
            <p class="checkout-description mb-0">
                {{ $isCart ? 'Periksa semua produk dan total pesanan sebelum melanjutkan.' : 'Pastikan alamat dan metode pembayaran Anda sudah benar.' }}
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ $checkoutAction }}" id="checkout-form">
            @csrf
            @unless ($isCart)
                <input type="hidden" name="quantity" value="{{ $items->first()['quantity'] }}">
                <input type="hidden" name="order_type" value="{{ $orderType }}">
            @endunless

            <div class="row g-4">
                <div class="col-12 col-lg-7">
                    <section class="card border-0 shadow-sm mb-4" aria-labelledby="shipping-address-title">
                        <div class="card-body p-3 p-md-4">
                            <h2 id="shipping-address-title" class="checkout-section-title h5 fw-bold mb-1">
                                Alamat pengiriman
                            </h2>
                            <p class="checkout-help small mb-3">
                                {{ $addresses->isNotEmpty()
                                    ? 'Pilih alamat tersimpan atau tambahkan alamat baru. Alamat baru disimpan setelah pesanan berhasil dibuat.'
                                    : 'Tambahkan alamat lengkap. Alamat akan disimpan untuk checkout berikutnya.' }}
                            </p>

                            @if ($addresses->isNotEmpty())
                                <label class="checkout-address-option mb-3">
                                    <input class="form-check-input mt-1" type="radio" name="address_mode" value="saved"
                                        @checked(old('address_mode', $addressMode) === 'saved')>
                                    <span>
                                        <strong class="d-block">Gunakan alamat tersimpan</strong>
                                        <span class="checkout-help small">Pilih salah satu alamat di bawah.</span>
                                    </span>
                                </label>
                                <div id="saved-addresses" class="d-grid gap-2 mb-3">
                                    @foreach ($addresses as $address)
                                        @php($addressLabel = match ($address->label) {
                                            'home' => 'Rumah',
                                            'office' => 'Kantor',
                                            default => 'Lainnya',
                                        })
                                        <label class="checkout-address-option">
                                            <input class="form-check-input mt-1" type="radio" name="address_id"
                                                value="{{ $address->id }}"
                                                @checked((string) old('address_id', $defaultAddressId) === (string) $address->id)>
                                            <span class="checkout-address-summary">
                                                <strong class="d-block text-dark">
                                                    {{ $addressLabel }} · {{ $address->recipient }} · {{ $address->phone }}
                                                </strong>
                                                {{ $address->street }}
                                                @if ($address->details)
                                                    , {{ $address->details }}
                                                @endif
                                                <br>
                                                {{ $address->district }}, {{ $address->city }},
                                                {{ $address->province }}, {{ $address->postal_code }}
                                                @if ($address->is_default)
                                                    <span class="badge text-bg-light">Alamat utama</span>
                                                @endif
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            @endif

                            <label class="checkout-address-option mb-3">
                                <input class="form-check-input mt-1" type="radio" name="address_mode" value="new"
                                    @checked(old('address_mode', $addressMode) === 'new')>
                                <span>
                                    <strong class="d-block">Tambah alamat baru</strong>
                                    <span class="checkout-help small">Alamat akan disimpan untuk pemesanan berikutnya.</span>
                                </span>
                            </label>

                            <div id="address-fields"
                                @class(['d-none' => old('address_mode', $addressMode) !== 'new'])>
                                <div id="location-error" class="alert alert-danger d-none" role="alert"></div>
                                <div class="checkout-address-fields">
                                    <div>
                                        <label class="checkout-label form-label" for="shipping-recipient">Nama lengkap</label>
                                        <input id="shipping-recipient" name="shipping_recipient" type="text"
                                            value="{{ old('shipping_recipient', $customer->name) }}"
                                            class="form-control" autocomplete="name">
                                    </div>
                                    <div>
                                        <label class="checkout-label form-label" for="shipping-phone">Nomor telepon</label>
                                        <input id="shipping-phone" name="shipping_phone" type="tel"
                                            value="{{ old('shipping_phone', $customer->phone) }}"
                                            class="form-control" autocomplete="tel">
                                    </div>
                                    <div>
                                        <label class="checkout-label form-label" for="shipping-province">Provinsi</label>
                                        <select id="shipping-province" name="shipping_province" class="form-select"
                                            data-selected="{{ old('shipping_province') }}">
                                            <option value="">Memuat provinsi...</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="checkout-label form-label" for="shipping-city">Kota/Kabupaten</label>
                                        <select id="shipping-city" name="shipping_city" class="form-select"
                                            data-selected="{{ old('shipping_city') }}" disabled>
                                            <option value="">Pilih provinsi terlebih dahulu</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="checkout-label form-label" for="shipping-district">Kecamatan</label>
                                        <select id="shipping-district" name="shipping_district" class="form-select"
                                            data-selected="{{ old('shipping_district') }}"
                                            disabled>
                                            <option value="">Pilih kota terlebih dahulu</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="checkout-label form-label" for="shipping-postal-code">Kode pos</label>
                                        <input id="shipping-postal-code" name="shipping_postal_code" type="text"
                                            inputmode="numeric" pattern="[0-9]{5,10}"
                                            value="{{ old('shipping_postal_code') }}"
                                            class="form-control" autocomplete="postal-code">
                                    </div>
                                    <div class="full-width">
                                        <label class="checkout-label form-label" for="shipping-street">
                                            Nama jalan, gedung, nomor rumah
                                        </label>
                                        <textarea id="shipping-street" name="shipping_street" rows="2" class="form-control"
                                            autocomplete="street-address">{{ old('shipping_street') }}</textarea>
                                    </div>
                                    <div class="full-width">
                                        <label class="checkout-label form-label" for="shipping-address-details">
                                            Detail lainnya (blok/unit/patokan)
                                        </label>
                                        <input id="shipping-address-details" name="shipping_address_details" type="text"
                                            value="{{ old('shipping_address_details') }}"
                                            class="form-control">
                                    </div>
                                    <div>
                                        <label class="checkout-label form-label" for="shipping-label">Tandai sebagai</label>
                                        <select id="shipping-label" name="shipping_label" class="form-select">
                                            <option value="home" @selected(old('shipping_label', 'home') === 'home')>Rumah</option>
                                            <option value="office" @selected(old('shipping_label') === 'office')>Kantor</option>
                                            <option value="other" @selected(old('shipping_label') === 'other')>Lainnya</option>
                                        </select>
                                    </div>
                                    @if ($addresses->isNotEmpty())
                                        <label class="form-check align-self-end">
                                            <input class="form-check-input" type="checkbox" name="make_default" value="1"
                                                @checked(old('make_default') === '1')>
                                            <span class="form-check-label">Jadikan alamat utama</span>
                                        </label>
                                    @endif
                                </div>
                                <p class="checkout-help small mt-2 mb-0">
                                    Daftar wilayah dimuat dari API wilayah Indonesia Emsifa.
                                </p>
                            </div>
                        </div>
                    </section>

                    @if (! $isPartner)
                        <section class="card border-0 shadow-sm mt-4" aria-labelledby="distance-title">
                            <div class="card-body p-3 p-md-4">
                                <h2 id="distance-title" class="checkout-section-title h5 fw-bold mb-2">
                                    Jarak pengantaran
                                </h2>
                                <p class="checkout-help small mb-3">
                                    Ongkir dihitung dari jarak alamat tujuan: 0–4 km Rp10.000, 5–6 km Rp15.000, dan 7–10 km Rp22.000.
                                </p>
                                <label class="checkout-label form-label" for="distance_km">Jarak dari Toko (km)</label>
                                <input id="distance_km" name="distance_km" type="number"
                                    value="{{ old('distance_km', '') }}" min="0" max="10" step="0.1"
                                    inputmode="decimal" class="form-control" required>
                                @error('distance_km')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </section>
                    @else
                        <div class="alert alert-light border mt-4 mb-0" role="status">
                            Akun mitra tidak dikenakan biaya pengantaran.
                        </div>
                    @endif

                    <section class="card border-0 shadow-sm mt-4" aria-labelledby="payment-title">
                        <div class="card-body p-3 p-md-4">
                            <h2 id="payment-title" class="checkout-section-title h5 fw-bold mb-3">
                                Metode pembayaran
                            </h2>
                            @error('payment_method')
                                <div class="alert alert-danger py-2" role="alert">{{ $message }}</div>
                            @enderror
                            <label class="checkout-payment-option mb-3">
                                <input class="form-check-input mt-1" type="radio" name="payment_method" value="cod"
                                    @checked(old('payment_method', 'cod') === 'cod') required>
                                <span>
                                    <strong class="d-block">COD (Bayar di tempat)</strong>
                                    <span class="checkout-help small">Pesanan dapat langsung diproses.</span>
                                </span>
                            </label>
                            <label class="checkout-payment-option{{ $qrisImagePath === null ? ' checkout-payment-option--disabled' : '' }}">
                                <input class="form-check-input mt-1" type="radio" name="payment_method" value="qris"
                                    @checked($qrisImagePath !== null && old('payment_method') === 'qris')
                                    @disabled($qrisImagePath === null)>
                                <span>
                                    <strong class="d-block">QRIS</strong>
                                    @if ($qrisImagePath)
                                        <span class="checkout-help small">
                                            Bayar dengan QRIS dan unggah bukti pembayaran untuk diverifikasi admin.
                                        </span>
                                    @else
                                        <span class="checkout-help small">
                                            QRIS sementara tidak tersedia karena QR merchant belum dikonfigurasi.
                                        </span>
                                    @endif
                                </span>
                            </label>
                        </div>
                    </section>
                    @if ($orderType === 'bulk')
                        <section class="card border-0 shadow-sm mt-4" aria-labelledby="bulk-title">
                            <div class="card-body p-3 p-md-4">
                                <h2 id="bulk-title" class="checkout-section-title h5 fw-bold mb-2">
                                    Detail pesanan jumlah besar
                                </h2>
                                <p class="checkout-help small mb-3">
                                    Pesanan ini ditandai sebagai kebutuhan jumlah besar. Admin dapat meninjau tanggal permintaan sebelum diproses.
                                </p>
                                <div class="row g-3">
                                    <div class="col-md-5">
                                        <label class="checkout-label form-label" for="bulk_requested_date">Tanggal yang diinginkan</label>
                                        <input id="bulk_requested_date" name="bulk_requested_date" type="date"
                                            value="{{ old('bulk_requested_date', $bulkRequestedDate) }}"
                                            min="{{ now()->toDateString() }}" class="form-control">
                                    </div>
                                    <div class="col-md-7">
                                        <label class="checkout-label form-label" for="bulk_notes">Catatan kebutuhan</label>
                                        <textarea id="bulk_notes" name="bulk_notes" rows="2" maxlength="1000"
                                            class="form-control"
                                            placeholder="Contoh: untuk acara desa atau pembelian toko">{{ old('bulk_notes', $bulkNotes) }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </section>
                    @endif

                </div>

                <div class="col-12 col-lg-5">
                    <section class="card border-0 shadow-sm checkout-summary">
                        <div class="card-body p-3 p-md-4">
                            <h2 class="checkout-section-title h5 fw-bold mb-3">Ringkasan pesanan</h2>
                            @foreach ($items as $item)
                                <div class="d-flex justify-content-between gap-3 mb-2">
                                    <span>
                                        {{ $item['product']->name }} × {{ $item['quantity'] }}
                                        <span class="checkout-help small d-block">
                                            Rp{{ number_format($item['product']->price, 0, ',', '.') }} per unit
                                        </span>
                                        @if ($item['quantity'] > $item['product']->stock)
                                            <span class="text-danger small d-block">
                                                Stok tersedia {{ $item['product']->stock }} unit.
                                            </span>
                                        @endif
                                    </span>
                                    <span>Rp{{ number_format($item['line_total'], 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                            <hr>
                            <div class="d-flex justify-content-between gap-3 mb-2">
                                <span>Subtotal</span>
                                <span>Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                            @if (! $isPartner)
                                <div class="d-flex justify-content-between gap-3 mb-2">
                                    <span>Biaya pengantaran</span>
                                    <span id="delivery-fee">Rp0</span>
                                </div>
                            @endif
                            <div class="d-flex justify-content-between gap-3 fw-bold">
                                <span>Total</span>
                                <span id="checkout-total">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                            <button id="checkout-submit" class="btn btn-primary w-100 mt-4 checkout-submit"
                                type="submit" @disabled($cartStockIssues->isNotEmpty())>
                                Buat pesanan
                            </button>
                            <a class="btn btn-link w-100 mt-2" href="{{ $backUrl }}">
                                {{ $isCart ? 'Kembali ke keranjang' : 'Kembali ke produk' }}
                            </a>
                        </div>
                    </section>
                </div>
            </div>
        </form>
    </main>

    @include('tahu.partials.site-footer')

    <script>
        const addressFields = document.querySelector('#address-fields');
        const addressModeOptions = document.querySelectorAll('input[name="address_mode"]');
        const addressIdOptions = document.querySelectorAll('input[name="address_id"]');
        const savedAddressMode = document.querySelector('input[name="address_mode"][value="saved"]');
        const locationError = document.querySelector('#location-error');
        const checkoutSubmit = document.querySelector('#checkout-submit');
        const provinceSelect = document.querySelector('#shipping-province');
        const citySelect = document.querySelector('#shipping-city');
        const districtSelect = document.querySelector('#shipping-district');
        const locationEndpoint = 'https://www.emsifa.com/api-wilayah-indonesia/api';
        let locationsLoaded = false;
        let locationsLoading = false;
        const checkoutSubtotal = {{ (int) $subtotal }};

        @if (! $isPartner)
        const distanceInput = document.querySelector('#distance_km');
        const deliveryFeeElement = document.querySelector('#delivery-fee');
        const checkoutTotalElement = document.querySelector('#checkout-total');

        function formatRupiah(amount) {
            return `Rp${amount.toLocaleString('id-ID')}`;
        }

        function calculateDeliveryFee(distance) {
            if (distance <= 4) return 10000;
            if (distance <= 6) return 15000;
            if (distance <= 10) return 22000;
            return 0;
        }

        function updateDeliverySummary() {
            const distance = Number.parseFloat(distanceInput.value);
            const deliveryFee = Number.isFinite(distance) && distance >= 0
                ? calculateDeliveryFee(distance)
                : 0;
            deliveryFeeElement.textContent = formatRupiah(deliveryFee);
            checkoutTotalElement.textContent = formatRupiah(checkoutSubtotal + deliveryFee);
        }

        distanceInput.addEventListener('input', updateDeliverySummary);
        updateDeliverySummary();
        @endif

        function setOptions(select, rows, selectedValue, placeholder) {
            select.replaceChildren(new Option(placeholder, ''));

            rows.forEach((region) => {
                const option = new Option(region.name, region.name);
                option.dataset.regionId = region.id;
                select.add(option);
            });

            select.value = selectedValue || '';
        }

        async function fetchRegions(select, url, selectedValue, placeholder) {
            const response = await fetch(url, { headers: { Accept: 'application/json' } });

            if (!response.ok) {
                throw new Error('Daftar wilayah tidak dapat dimuat. Coba muat ulang halaman.');
            }

            const regions = await response.json();
            setOptions(select, regions, selectedValue, placeholder);
        }

        async function loadLocations() {
            if (locationsLoaded || locationsLoading) {
                return;
            }

            locationsLoading = true;
            locationError.classList.add('d-none');

            try {
                const selectedProvince = provinceSelect.dataset.selected;
                const selectedCity = citySelect.dataset.selected;
                const selectedDistrict = districtSelect.dataset.selected;
                await fetchRegions(provinceSelect, `${locationEndpoint}/provinces.json`, selectedProvince,
                    'Pilih provinsi');

                if (provinceSelect.value) {
                    await loadCities(selectedCity, selectedDistrict);
                }

                locationsLoaded = true;
            } catch (error) {
                locationError.textContent = error.message;
                locationError.classList.remove('d-none');
            } finally {
                locationsLoading = false;
            }
        }

        async function loadCities(selectedCity = '', selectedDistrict = '') {
            const provinceOption = provinceSelect.selectedOptions[0];
            citySelect.disabled = true;
            districtSelect.disabled = true;
            setOptions(citySelect, [], '', 'Memuat kota/kabupaten...');
            setOptions(districtSelect, [], '', 'Pilih kota terlebih dahulu');

            if (!provinceOption?.dataset.regionId) {
                return;
            }

            await fetchRegions(
                citySelect,
                `${locationEndpoint}/regencies/${provinceOption.dataset.regionId}.json`,
                selectedCity,
                'Pilih kota/kabupaten',
            );
            citySelect.disabled = false;

            if (citySelect.value) {
                await loadDistricts(selectedDistrict);
            }
        }

        async function loadDistricts(selectedDistrict = '') {
            const cityOption = citySelect.selectedOptions[0];
            districtSelect.disabled = true;
            setOptions(districtSelect, [], '', 'Memuat kecamatan...');

            if (!cityOption?.dataset.regionId) {
                return;
            }

            await fetchRegions(
                districtSelect,
                `${locationEndpoint}/districts/${cityOption.dataset.regionId}.json`,
                selectedDistrict,
                'Pilih kecamatan',
            );
            districtSelect.disabled = false;
        }

        function toggleAddressFields() {
            const useNewAddress = document.querySelector('input[name="address_mode"]:checked')?.value === 'new';
            addressFields.classList.toggle('d-none', !useNewAddress);
            addressIdOptions.forEach((field) => {
                field.disabled = useNewAddress;
                field.required = !useNewAddress;
            });
            addressFields.querySelectorAll('input, select, textarea').forEach((field) => {
                field.disabled = !useNewAddress;
                field.required = useNewAddress && field.id !== 'shipping-address-details';
            });

            if (useNewAddress) {
                loadLocations();
            }
        }

        provinceSelect.addEventListener('change', () => {
            citySelect.dataset.selected = '';
            districtSelect.dataset.selected = '';
            loadCities().catch((error) => {
                locationError.textContent = error.message;
                locationError.classList.remove('d-none');
            });
        });

        citySelect.addEventListener('change', () => {
            districtSelect.dataset.selected = '';
            loadDistricts().catch((error) => {
                locationError.textContent = error.message;
                locationError.classList.remove('d-none');
            });
        });

        addressModeOptions.forEach((option) => {
            option.addEventListener('change', toggleAddressFields);
        });
        addressIdOptions.forEach((option) => {
            option.addEventListener('change', () => {
                if (savedAddressMode) {
                    savedAddressMode.checked = true;
                }
                toggleAddressFields();
            });
        });
        toggleAddressFields();
    </script>
</body>

</html>
