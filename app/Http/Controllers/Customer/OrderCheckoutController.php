<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CustomerAddress;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderCheckoutController extends Controller
{
    public function checkout(Request $request, Product $product): View
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);
        $customer = $request->user();
        abort_unless($customer instanceof User, 403);
        $addresses = $customer->addresses()
            ->orderByDesc('is_default')
            ->orderBy('id')
            ->get();
        $defaultAddress = $addresses->first(fn (CustomerAddress $address): bool => $address->is_default)
            ?? $addresses->first();

        return view('tahu.customer.checkout', [
            'product' => $product,
            'quantity' => (int) $validated['quantity'],
            'customer' => $customer,
            'addresses' => $addresses,
            'defaultAddressId' => $defaultAddress?->getKey(),
            'addressMode' => $addresses->isEmpty() ? 'new' : 'saved',
            'qrisImagePath' => $this->qrisImagePath(),
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $customer = $request->user();
        abort_unless($customer instanceof User, 403);

        $usingNewAddress = $request->input('address_mode') === 'new';
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', Rule::in([
                Transaction::PAYMENT_METHOD_COD,
                Transaction::PAYMENT_METHOD_QRIS,
            ])],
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
        ], [
            'shipping_postal_code.regex' => 'Kode pos harus berisi 5 sampai 10 angka.',
            'shipping_label.in' => 'Jenis alamat yang dipilih tidak valid.',
            'address_id.exists' => 'Alamat yang dipilih tidak valid.',
        ]);

        if (
            $validated['payment_method'] === Transaction::PAYMENT_METHOD_QRIS
            && $this->qrisImagePath() === null
        ) {
            throw ValidationException::withMessages([
                'payment_method' => 'Pembayaran QRIS belum tersedia karena QR merchant belum dikonfigurasi.',
            ]);
        }

        $quantity = (int) $validated['quantity'];
        $paymentMethod = $validated['payment_method'];

        $transaction = DB::transaction(function () use (
            $customer,
            $product,
            $quantity,
            $paymentMethod,
            $usingNewAddress,
            $validated,
        ): Transaction {
            $currentProduct = Product::query()
                ->lockForUpdate()
                ->findOrFail($product->getKey());

            if ($quantity > $currentProduct->stock) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stok produk tersisa '.$currentProduct->stock.' unit.',
                ]);
            }

            $unitPrice = $currentProduct->price;

            if ($unitPrice > 0 && $quantity > intdiv(PHP_INT_MAX, $unitPrice)) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah pembelian menghasilkan total harga yang terlalu besar.',
                ]);
            }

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

            $isQris = $paymentMethod === Transaction::PAYMENT_METHOD_QRIS;
            $transaction = Transaction::query()->create([
                'user_id' => $currentCustomer->getKey(),
                'customer_name' => $currentCustomer->name,
                'customer_email' => $currentCustomer->email,
                'product_id' => $currentProduct->getKey(),
                'product_name' => $currentProduct->name,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_amount' => $unitPrice * $quantity,
                'status' => $isQris ? Transaction::STATUS_AWAITING_PAYMENT : Transaction::STATUS_PENDING,
                'payment_method' => $paymentMethod,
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

            $transaction->histories()->create([
                'status' => $transaction->status,
                'title' => $isQris ? 'Menunggu pembayaran QRIS' : 'Pesanan diterima',
                'description' => $isQris
                    ? 'Pesanan dibuat. Lanjutkan pembayaran dan unggah bukti pembayaran untuk diverifikasi.'
                    : 'Pesanan COD diterima dan siap diproses oleh admin.',
            ]);

            $currentProduct->decrement('stock', $quantity);

            return $transaction;
        });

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

        if (! is_string($imagePath) || $imagePath === '' || ! is_file(public_path($imagePath))) {
            return null;
        }

        return $imagePath;
    }
}
