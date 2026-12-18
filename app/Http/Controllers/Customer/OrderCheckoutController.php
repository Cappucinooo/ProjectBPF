<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CustomerAddress;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Services\CustomerCart;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderCheckoutController extends Controller
{
    private const MAX_TRANSACTION_QUANTITY = 4_294_967_295;

    public function checkout(Request $request, Product $product, CustomerCart $cart): View
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'order_type' => ['nullable', Rule::in([
                Transaction::ORDER_TYPE_RETAIL,
                Transaction::ORDER_TYPE_BULK,
            ])],
            'bulk_requested_date' => ['nullable', 'date', 'after_or_equal:today'],
            'bulk_notes' => ['nullable', 'string', 'max:1000'],
        ]);
        if (($validated['order_type'] ?? Transaction::ORDER_TYPE_RETAIL) === Transaction::ORDER_TYPE_BULK
            && (int) $validated['quantity'] < 10) {
            throw ValidationException::withMessages([
                'quantity' => 'Pesanan jumlah besar minimal 10 unit.',
            ]);
        }
        $items = collect([$cart->line($product, (int) $validated['quantity'])]);

        return $this->checkoutView($request, $items, false, $cart, $validated);
    }

    public function checkoutCart(Request $request, CustomerCart $cart): View|RedirectResponse
    {
        $customer = $request->user();
        abort_unless($customer instanceof User, 403);
        $items = $cart->lines($request, $customer);

        if ($items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('status', 'Keranjang kosong. Tambahkan produk sebelum checkout.');
        }

        return $this->checkoutView($request, $items, true, $cart);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $customer = $request->user();
        abort_unless($customer instanceof User, 403);
        $validated = $this->validateCheckout($request, $customer, true);
        $this->assertQrisAvailable($validated);
        $transaction = $this->createTransaction($customer, [[
            'product_id' => (int) $product->getKey(),
            'quantity' => (int) $validated['quantity'],
        ]], $validated);

        return $this->redirectToTransaction($transaction, $validated['payment_method']);
    }

    public function storeCart(Request $request, CustomerCart $cart): RedirectResponse
    {
        $customer = $request->user();
        abort_unless($customer instanceof User, 403);
        $cartLines = $cart->lines($request, $customer);

        if ($cartLines->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('status', 'Keranjang kosong. Tambahkan produk sebelum checkout.');
        }

        $validated = $this->validateCheckout($request, $customer, false);
        $this->assertQrisAvailable($validated);
        $items = $cartLines->map(fn (array $line): array => [
            'product_id' => (int) $line['product']->getKey(),
            'quantity' => $line['quantity'],
        ])->all();
        $transaction = $this->createTransaction($customer, $items, $validated);
        $cart->clear($request, $customer);

        return $this->redirectToTransaction($transaction, $validated['payment_method']);
    }

    /**
     * @param  Collection<int, array{product: Product, quantity: int, line_total: int}>  $items
     */
    private function checkoutView(
        Request $request,
        Collection $items,
        bool $isCart,
        CustomerCart $cart,
        array $orderPreferences = [],
    ): View {
        $customer = $request->user();
        abort_unless($customer instanceof User, 403);
        $addresses = $customer->addresses()
            ->orderByDesc('is_default')
            ->orderBy('id')
            ->get();
        $defaultAddress = $addresses->first(fn (CustomerAddress $address): bool => $address->is_default)
            ?? $addresses->first();
        $firstLine = $items->first();
        $firstProduct = $firstLine['product'];

        return view('tahu.customer.checkout', [
            'items' => $items,
            'subtotal' => $cart->total($items),
            'cartStockIssues' => $items->filter(
                fn (array $line): bool => $line['quantity'] > $line['product']->stock,
            )->values(),
            'checkoutAction' => $isCart
                ? route('cart.checkout.store')
                : route('transactions.store', $firstProduct),
            'backUrl' => $isCart ? route('cart.index') : route('products.show', $firstProduct),
            'isCart' => $isCart,
            'customer' => $customer,
            'addresses' => $addresses,
            'defaultAddressId' => $defaultAddress?->getKey(),
            'addressMode' => $addresses->isEmpty() ? 'new' : 'saved',
            'qrisImagePath' => $this->qrisImagePath(),
            'orderType' => $orderPreferences['order_type'] ?? Transaction::ORDER_TYPE_RETAIL,
            'bulkRequestedDate' => $orderPreferences['bulk_requested_date'] ?? null,
            'bulkNotes' => $orderPreferences['bulk_notes'] ?? null,
            'isPartner' => $customer->isPartner(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateCheckout(Request $request, User $customer, bool $includeQuantity): array
    {
        $usingNewAddress = $request->input('address_mode') === 'new';
        $rules = [
            'payment_method' => ['required', Rule::in([
                Transaction::PAYMENT_METHOD_COD,
                Transaction::PAYMENT_METHOD_QRIS,
            ])],
            'distance_km' => $customer->isPartner()
                ? ['nullable']
                : ['required', 'numeric', 'min:0', 'max:10'],
            'order_type' => ['nullable', Rule::in([
                Transaction::ORDER_TYPE_RETAIL,
                Transaction::ORDER_TYPE_BULK,
            ])],
            'bulk_requested_date' => ['nullable', 'date', 'after_or_equal:today'],
            'bulk_notes' => ['nullable', 'string', 'max:1000'],
            'address_mode' => ['required', Rule::in(['saved', 'new'])],
            'address_id' => $usingNewAddress
                ? ['nullable']
                : [
                    'required',
                    'integer',
                    Rule::exists('customer_addresses', 'id')->where('user_id', $customer->getKey()),
                ],
            'shipping_recipient' => $usingNewAddress ? ['required', 'string', 'max:255'] : [],
            'shipping_phone' => $usingNewAddress ? ['required', 'string', 'max:30'] : [],
            'shipping_province' => $usingNewAddress ? ['required', 'string', 'max:100'] : [],
            'shipping_city' => $usingNewAddress ? ['required', 'string', 'max:100'] : [],
            'shipping_district' => $usingNewAddress ? ['required', 'string', 'max:100'] : [],
            'shipping_postal_code' => $usingNewAddress ? ['required', 'regex:/^[0-9]{5,10}$/'] : [],
            'shipping_street' => $usingNewAddress ? ['required', 'string', 'max:2000'] : [],
            'shipping_address_details' => $usingNewAddress ? ['nullable', 'string', 'max:255'] : [],
            'shipping_label' => $usingNewAddress
                ? ['required', Rule::in(['home', 'office', 'other'])]
                : [],
            'make_default' => ['nullable', 'boolean'],
        ];

        if ($includeQuantity) {
            $rules['quantity'] = ['required', 'integer', 'min:1'];
        }

        $validated = $request->validate($rules, [
            'shipping_postal_code.regex' => 'Kode pos harus berisi 5 sampai 10 angka.',
            'shipping_label.in' => 'Jenis alamat yang dipilih tidak valid.',
            'address_id.exists' => 'Alamat yang dipilih tidak valid.',
        ]);
        $validated['order_type'] ??= Transaction::ORDER_TYPE_RETAIL;

        if ($validated['order_type'] === Transaction::ORDER_TYPE_BULK) {
            if (! $includeQuantity && $request->integer('quantity') < 10) {
                throw ValidationException::withMessages([
                    'quantity' => 'Pesanan jumlah besar minimal 10 unit.',
                ]);
            }
            if ($includeQuantity && (int) ($validated['quantity'] ?? 0) < 10) {
                throw ValidationException::withMessages([
                    'quantity' => 'Pesanan jumlah besar minimal 10 unit.',
                ]);
            }
        }

        return $validated;
    }

    /**
     * @param  array<int, array{product_id: int, quantity: int}>  $items
     * @param  array<string, mixed>  $validated
     */
    private function createTransaction(User $customer, array $items, array $validated): Transaction
    {
        $productIds = array_column($items, 'product_id');
        sort($productIds);

        return DB::transaction(function () use ($customer, $items, $productIds, $validated): Transaction {
            $products = Product::query()
                ->whereKey($productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== \count($productIds)) {
                throw ValidationException::withMessages([
                    'items' => 'Salah satu produk tidak lagi tersedia.',
                ]);
            }

            $orderLines = [];
            $totalQuantity = 0;
            $totalAmount = 0;

            foreach ($items as $item) {
                $product = $products->get($item['product_id']);
                $quantity = $item['quantity'];
                $stockErrorKey = \count($items) === 1 ? 'quantity' : 'items';

                if ($quantity > $product->stock) {
                    $message = \count($items) === 1
                        ? 'Stok produk tersisa '.$product->stock.' unit.'
                        : 'Stok '.$product->name.' tersisa '.$product->stock.' unit.';
                    throw ValidationException::withMessages([$stockErrorKey => $message]);
                }

                if ($quantity > self::MAX_TRANSACTION_QUANTITY - $totalQuantity) {
                    throw ValidationException::withMessages([
                        $stockErrorKey => 'Jumlah seluruh produk terlalu besar untuk diproses.',
                    ]);
                }

                $unitPrice = $product->price;

                if ($unitPrice > 0 && $quantity > intdiv(PHP_INT_MAX, $unitPrice)) {
                    throw ValidationException::withMessages([
                        $stockErrorKey => 'Jumlah pembelian menghasilkan total harga yang terlalu besar.',
                    ]);
                }

                $lineTotal = $unitPrice * $quantity;

                if ($lineTotal > PHP_INT_MAX - $totalAmount) {
                    throw ValidationException::withMessages([
                        $stockErrorKey => 'Total harga pesanan terlalu besar untuk diproses.',
                    ]);
                }

                $orderLines[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_amount' => $lineTotal,
                ];
                $totalQuantity += $quantity;
                $totalAmount += $lineTotal;
            }

            $usingNewAddress = $validated['address_mode'] === 'new';
            $currentCustomer = User::query()
                ->lockForUpdate()
                ->findOrFail($customer->getKey());

            if ($usingNewAddress) {
                $isDefault = ! $currentCustomer->addresses()->exists()
                    || (bool) ($validated['make_default'] ?? false);

                if ($isDefault) {
                    $currentCustomer->addresses()->update(['is_default' => false]);
                }

                $savedAddress = $currentCustomer->addresses()->create([
                    'label' => $validated['shipping_label'],
                    'recipient' => $validated['shipping_recipient'],
                    'phone' => $validated['shipping_phone'],
                    'province' => $validated['shipping_province'],
                    'city' => $validated['shipping_city'],
                    'district' => $validated['shipping_district'],
                    'postal_code' => $validated['shipping_postal_code'],
                    'street' => $validated['shipping_street'],
                    'details' => $validated['shipping_address_details'] ?? null,
                    'is_default' => $isDefault,
                ]);
                $address = $this->shippingAddress($savedAddress);

                if ($isDefault) {
                    $currentCustomer->fill($address);
                    $currentCustomer->save();
                }
            } else {
                $savedAddress = $currentCustomer->addresses()
                    ->lockForUpdate()
                    ->findOrFail($validated['address_id']);
                $address = $this->shippingAddress($savedAddress);
            }

            $firstLine = $orderLines[0];
            $firstProduct = $firstLine['product'];
            $isQris = $validated['payment_method'] === Transaction::PAYMENT_METHOD_QRIS;
            $distanceKm = $currentCustomer->isPartner()
                ? null
                : (float) ($validated['distance_km'] ?? 0);
            $deliveryFee = $currentCustomer->isPartner()
                ? 0
                : $this->deliveryFeeForDistance($distanceKm);
            $transaction = Transaction::query()->create([
                'user_id' => $currentCustomer->getKey(),
                'customer_name' => $currentCustomer->name,
                'customer_email' => $currentCustomer->email,
                'product_id' => $firstProduct->getKey(),
                'product_name' => \count($orderLines) === 1
                    ? $firstProduct->name
                    : 'Pesanan beberapa produk',
                'quantity' => $totalQuantity,
                'unit_price' => $firstLine['unit_price'],
                'total_amount' => $totalAmount + $deliveryFee,
                'delivery_fee' => $deliveryFee,
                'distance_km' => $distanceKm,
                'order_type' => $validated['order_type'] ?? Transaction::ORDER_TYPE_RETAIL,
                'bulk_requested_date' => $validated['bulk_requested_date'] ?? null,
                'bulk_notes' => $validated['bulk_notes'] ?? null,
                'status' => $isQris ? Transaction::STATUS_AWAITING_PAYMENT : Transaction::STATUS_PENDING,
                'payment_method' => $validated['payment_method'],
                'payment_status' => $isQris
                    ? Transaction::PAYMENT_STATUS_AWAITING
                    : Transaction::PAYMENT_STATUS_DUE_ON_DELIVERY,
                'shipping_recipient' => $address['address_recipient'],
                'shipping_phone' => $address['address_phone'],
                'shipping_province' => $address['address_province'],
                'shipping_city' => $address['address_city'],
                'shipping_district' => $address['address_district'],
                'shipping_postal_code' => $address['address_postal_code'],
                'shipping_street' => $address['address_street'],
                'shipping_address_details' => $address['address_details'],
                'shipping_label' => $address['address_label'],
            ]);

            foreach ($orderLines as $line) {
                $transaction->items()->create([
                    'product_id' => $line['product']->getKey(),
                    'product_name' => $line['product']->name,
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'total_amount' => $line['total_amount'],
                ]);
                $line['product']->decrement('stock', $line['quantity']);
            }

            $transaction->histories()->create([
                'status' => $transaction->status,
                'title' => $isQris ? 'Menunggu pembayaran QRIS' : 'Pesanan diterima',
                'description' => $isQris
                    ? 'Pesanan dibuat. Lanjutkan pembayaran dan unggah bukti pembayaran untuk diverifikasi.'
                    : 'Pesanan COD diterima dan siap diproses oleh admin.',
            ]);

            return $transaction;
        });
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function deliveryFeeForDistance(float $distanceKm): int
    {
        if ($distanceKm <= 4) {
            return 10000;
        }

        if ($distanceKm <= 6) {
            return 15000;
        }

        if ($distanceKm <= 10) {
            return 22000;
        }

        throw ValidationException::withMessages([
            'distance_km' => 'Jarak pengantaran maksimal 10 km.',
        ]);
    }

    private function assertQrisAvailable(array $validated): void
    {
        if (
            $validated['payment_method'] === Transaction::PAYMENT_METHOD_QRIS
            && $this->qrisImagePath() === null
        ) {
            throw ValidationException::withMessages([
                'payment_method' => 'Pembayaran QRIS belum tersedia karena QR merchant belum dikonfigurasi.',
            ]);
        }
    }

    private function redirectToTransaction(Transaction $transaction, string $paymentMethod): RedirectResponse
    {
        return redirect()
            ->route('transactions.show', $transaction)
            ->with('status', $paymentMethod === Transaction::PAYMENT_METHOD_QRIS
                ? 'Pesanan dibuat. Silakan bayar dengan QRIS dan unggah bukti pembayaran.'
                : 'Pesanan COD berhasil dibuat dan siap diproses.');
    }

    /**
     * @return array{
     *     address_recipient: string,
     *     address_phone: string,
     *     address_province: string,
     *     address_city: string,
     *     address_district: string,
     *     address_postal_code: string,
     *     address_street: string,
     *     address_details: ?string,
     *     address_label: string
     * }
     */
    private function shippingAddress(CustomerAddress $address): array
    {
        return [
            'address_recipient' => $address->recipient,
            'address_phone' => $address->phone,
            'address_province' => $address->province,
            'address_city' => $address->city,
            'address_district' => $address->district,
            'address_postal_code' => $address->postal_code,
            'address_street' => $address->street,
            'address_details' => $address->details,
            'address_label' => $address->label,
        ];
    }

    private function qrisImagePath(): ?string
    {
        $imagePath = config('payment.qris_image');

        if (! \is_string($imagePath) || $imagePath === '' || ! is_file(public_path($imagePath))) {
            return null;
        }

        return $imagePath;
    }
}
