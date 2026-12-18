<?php

use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Courier\DeliveryController as CourierDeliveryController;
use App\Http\Controllers\Customer\CartController as CustomerCartController;
use App\Http\Controllers\Customer\OrderCheckoutController;
use App\Http\Controllers\Customer\ProfileController as CustomerProfileController;
use App\Http\Controllers\Customer\TransactionController as CustomerTransactionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product}', [ProductController::class, 'show'])->name('products.show');
Route::middleware(['auth', 'can:purchase-products'])->group(function (): void {
    Route::get('/keranjang', [CustomerCartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/produk/{product}', [CustomerCartController::class, 'store'])->name('cart.store');
    Route::patch('/keranjang/produk/{product}', [CustomerCartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/produk/{product}', [CustomerCartController::class, 'destroy'])->name('cart.destroy');
    Route::get('/keranjang/checkout', [OrderCheckoutController::class, 'checkoutCart'])
        ->name('cart.checkout');
    Route::post('/keranjang/checkout', [OrderCheckoutController::class, 'storeCart'])
        ->name('cart.checkout.store');
    Route::get('/produk/{product}/checkout', [OrderCheckoutController::class, 'checkout'])
        ->name('transactions.checkout');
    Route::post('/produk/{product}/purchase', [OrderCheckoutController::class, 'store'])
        ->name('transactions.store');
});
Route::middleware(['auth', 'can:view-own-transactions'])->group(function (): void {
    Route::get('/pesanan-saya', [CustomerTransactionController::class, 'index'])->name('transactions.mine');
    Route::get('/pesanan-saya/{transaction}', [CustomerTransactionController::class, 'show'])
        ->name('transactions.show');
    Route::get('/pesanan-saya/{transaction}/bukti-pembayaran', [CustomerTransactionController::class, 'paymentProof'])
        ->name('transactions.payment-proof');
    Route::post('/pesanan-saya/{transaction}/bukti-pembayaran', [CustomerTransactionController::class, 'uploadPaymentProof'])
        ->name('transactions.upload-payment-proof');
    Route::post('/pesanan-saya/{transaction}/batalkan', [CustomerTransactionController::class, 'cancel'])
        ->name('transactions.cancel');
    Route::post('/pesanan-saya/{transaction}/konfirmasi-diterima', [CustomerTransactionController::class, 'confirmReceipt'])
        ->name('transactions.confirm-receipt');
    Route::post('/pesanan-saya/{transaction}/pengembalian', [CustomerTransactionController::class, 'storeReturnRequest'])
        ->name('transactions.return-requests.store');
    Route::post('/pesanan-saya/{transaction}/laporkan-penjualan-titipan', [CustomerTransactionController::class, 'reportConsignmentSales'])
        ->name('transactions.consignment.report');
});
Route::middleware(['auth', 'can:manage-customer-profile'])->group(function (): void {
    Route::get('/akun-saya', [CustomerProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/akun-saya', [CustomerProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['auth', 'can:manage-deliveries'])
    ->prefix('kurir')
    ->name('courier.')
    ->group(function (): void {
        Route::get('/pengantaran', [CourierDeliveryController::class, 'index'])->name('deliveries.index');
        Route::patch('/pengantaran/{deliveryAssignment}/terima', [CourierDeliveryController::class, 'accept'])
            ->name('deliveries.accept');
        Route::patch('/pengantaran/{deliveryAssignment}/tolak', [CourierDeliveryController::class, 'reject'])
            ->name('deliveries.reject');
        Route::post('/pengantaran/{deliveryAssignment}/selesai', [CourierDeliveryController::class, 'complete'])
            ->name('deliveries.complete');
    });

// Halaman Login
Route::resource('login', UserController::class)->only(['index', 'create', 'store']);

Route::post('/login/authenticate', [UserController::class, 'authenticate'])->name('login.authenticate');
Route::post('/logout', [UserController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'can:manage-users'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::resource('users', AdminUserController::class)->except(['show']);
        Route::patch('/users/{user}/approve-partner', [AdminUserController::class, 'approvePartner'])
            ->name('users.approve-partner');
        Route::patch('/users/{user}/reject-partner', [AdminUserController::class, 'rejectPartner'])
            ->name('users.reject-partner');
    });

Route::middleware(['auth', 'can:manage-products'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::resource('products', AdminProductController::class)->except(['show']);
    });

Route::middleware(['auth', 'can:manage-transactions'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');
        Route::patch('/notifications/{notification}/read', [AdminNotificationController::class, 'markAsRead'])
            ->name('notifications.read');
        Route::patch('/notifications/read-all', [AdminNotificationController::class, 'markAllAsRead'])
            ->name('notifications.read-all');
        Route::delete('/notifications/{notification}', [AdminNotificationController::class, 'destroy'])
            ->name('notifications.destroy');
        Route::delete('/notifications', [AdminNotificationController::class, 'destroyAll'])
            ->name('notifications.destroy-all');
        Route::get(
            '/transactions/return-requests/{transactionReturnRequest}/proof',
            [AdminTransactionController::class, 'returnRequestProof'],
        )->name('transactions.return-requests.proof');
        Route::patch(
            '/transactions/return-requests/{transactionReturnRequest}/approve',
            [AdminTransactionController::class, 'approveReturnRequest'],
        )->name('transactions.return-requests.approve');
        Route::patch(
            '/transactions/return-requests/{transactionReturnRequest}/reject',
            [AdminTransactionController::class, 'rejectReturnRequest'],
        )->name('transactions.return-requests.reject');
        Route::get('/transactions/{transaction}/payment-proof', [AdminTransactionController::class, 'paymentProof'])
            ->name('transactions.payment-proof');
        Route::get('/transactions/delivery-assignments/{deliveryAssignment}/proof', [AdminTransactionController::class, 'deliveryProof'])
            ->name('transactions.delivery-proof');
        Route::post('/transactions/{transaction}/assign-courier', [AdminTransactionController::class, 'assignCourier'])
            ->name('transactions.assign-courier');
        Route::patch('/transactions/{transaction}/verify-payment', [AdminTransactionController::class, 'verifyPayment'])
            ->name('transactions.verify-payment');
        Route::patch('/transactions/{transaction}/reject-payment', [AdminTransactionController::class, 'rejectPayment'])
            ->name('transactions.reject-payment');
        Route::patch('/transactions/{transaction}/settle-consignment', [AdminTransactionController::class, 'settleConsignment'])
            ->name('transactions.settle-consignment');
        Route::patch('/transactions/{transaction}/advance', [AdminTransactionController::class, 'advance'])
            ->name('transactions.advance');
    });
