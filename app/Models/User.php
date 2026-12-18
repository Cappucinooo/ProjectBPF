<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'username',
    'email',
    'password',
    'role',
    'partner_status',
    'phone',
    'profile_photo_path',
    'gender',
    'birth_date',
    'address_recipient',
    'address_phone',
    'address_province',
    'address_city',
    'address_district',
    'address_postal_code',
    'address_street',
    'address_details',
    'address_label',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    public const ROLE_ADMINISTRATOR = 'Administrator';

    public const ROLE_CUSTOMER = 'Pelanggan';

    public const ROLE_COURIER = 'Kurir';

    public const ROLE_PARTNER = 'Mitra';

    public const PARTNER_STATUS_PENDING = 'pending';

    public const PARTNER_STATUS_APPROVED = 'approved';

    public const PARTNER_STATUS_REJECTED = 'rejected';

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'user';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'username_changed_at' => 'datetime',
            'birth_date' => 'date',
            'password' => 'hashed',
        ];
    }

    public function isAdministrator(): bool
    {
        return $this->role === self::ROLE_ADMINISTRATOR;
    }

    public function isCourier(): bool
    {
        return $this->role === self::ROLE_COURIER;
    }

    public function isPartner(): bool
    {
        return $this->role === self::ROLE_PARTNER;
    }

    public function isApprovedPartner(): bool
    {
        return $this->isPartner()
            && $this->partner_status === self::PARTNER_STATUS_APPROVED;
    }

    public function isCustomerOrPartner(): bool
    {
        return $this->role === self::ROLE_CUSTOMER
            || $this->isApprovedPartner();
    }

    /**
     * Get the transactions placed by the user.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Get the saved shipping addresses owned by the user.
     */
    public function addresses(): HasMany
    {
        return $this->hasMany(CustomerAddress::class);
    }

    /**
     * Get the delivery assignments handled by the user as a courier.
     */
    public function deliveryAssignments(): HasMany
    {
        return $this->hasMany(DeliveryAssignment::class, 'courier_user_id');
    }

    public function hasShippingAddress(): bool
    {
        return filled($this->address_recipient)
            && filled($this->address_phone)
            && filled($this->address_province)
            && filled($this->address_city)
            && filled($this->address_district)
            && filled($this->address_postal_code)
            && filled($this->address_street);
    }
}
