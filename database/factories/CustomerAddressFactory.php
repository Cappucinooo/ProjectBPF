<?php

namespace Database\Factories;

use App\Models\CustomerAddress;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CustomerAddress>
 */
class CustomerAddressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'label' => fake()->randomElement(['home', 'office', 'other']),
            'recipient' => fake()->name(),
            'phone' => fake()->numerify('08##########'),
            'province' => 'JAWA BARAT',
            'city' => 'KOTA BANDUNG',
            'district' => 'COBLONG',
            'postal_code' => '40132',
            'street' => fake()->streetAddress(),
            'details' => null,
            'is_default' => false,
        ];
    }
}
