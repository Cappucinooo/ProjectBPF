<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'transaction_id',
    'courier_user_id',
    'courier_name',
    'assigned_by_user_id',
    'status',
    'rejection_reason',
    'proof_path',
    'accepted_at',
    'rejected_at',
    'delivered_at',
    'cod_collected_at',
])]
class DeliveryAssignment extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_ACCEPTED = 'accepted';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_DELIVERED = 'delivered';

    /**
     * Get the transaction for this delivery assignment.
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Get the courier assigned to the delivery.
     */
    public function courier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'courier_user_id');
    }

    /**
     * Get the administrator who assigned the courier.
     */
    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by_user_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'accepted_at' => 'datetime',
            'rejected_at' => 'datetime',
            'delivered_at' => 'datetime',
            'cod_collected_at' => 'datetime',
        ];
    }
}
