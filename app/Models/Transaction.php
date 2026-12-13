<?php

namespace App\Models;

use Database\Factories\TransactionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'user_id',
    'customer_name',
    'customer_email',
    'product_id',
    'product_name',
    'quantity',
    'unit_price',
    'total_amount',
    'status',
    'payment_method',
    'payment_status',
    'payment_proof_path',
    'payment_verified_at',
    'shipping_recipient',
    'shipping_phone',
    'shipping_province',
    'shipping_city',
    'shipping_district',
    'shipping_postal_code',
    'shipping_street',
    'shipping_address_details',
    'shipping_label',
    'shipping_courier',
    'tracking_number',
    'shipped_at',
    'delivered_at',
    'received_at',
    'funds_released_at',
])]
class Transaction extends Model
{
    public const STATUS_AWAITING_PAYMENT = 'awaiting_payment';

    public const STATUS_PENDING = 'pending';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_SHIPPED = 'shipped';

    public const STATUS_DELIVERED = 'delivered';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    public const PAYMENT_METHOD_COD = 'cod';

    public const PAYMENT_METHOD_QRIS = 'qris';

    public const PAYMENT_STATUS_AWAITING = 'awaiting_payment';

    public const PAYMENT_STATUS_DUE_ON_DELIVERY = 'due_on_delivery';

    public const PAYMENT_STATUS_PAID = 'paid';

    /** @use HasFactory<TransactionFactory> */
    use HasFactory;

    /**
     * Get the customer who placed the transaction.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the product recorded on the transaction.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the products included in the transaction.
     */
    public function items(): HasMany
    {
        $items = $this->hasMany(TransactionItem::class);
        $items->orderBy('id');

        return $items;
    }

    /**
     * Get the status history for the transaction.
     */
    public function histories(): HasMany
    {
        $histories = $this->hasMany(TransactionStatusHistory::class);
        $histories->orderBy('created_at')->orderBy('id');

        return $histories;
    }

    /**
     * Get all courier assignments for the transaction.
     */
    public function deliveryAssignments(): HasMany
    {
        return $this->hasMany(DeliveryAssignment::class);
    }

    /**
     * Get the most recent courier assignment.
     */
    public function latestDeliveryAssignment(): HasOne
    {
        return $this->hasOne(DeliveryAssignment::class)->latestOfMany();
    }

    /**
     * Get the return request associated with the transaction.
     */
    public function returnRequest(): HasOne
    {
        return $this->hasOne(TransactionReturnRequest::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'integer',
            'total_amount' => 'integer',
            'payment_verified_at' => 'datetime',
            'shipped_at' => 'datetime',
            'delivered_at' => 'datetime',
            'received_at' => 'datetime',
            'funds_released_at' => 'datetime',
        ];
    }
}
