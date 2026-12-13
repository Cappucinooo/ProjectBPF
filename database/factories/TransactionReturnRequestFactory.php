<?php

namespace Database\Factories;

use App\Models\Transaction;
use App\Models\TransactionReturnRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TransactionReturnRequest>
 */
class TransactionReturnRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'transaction_id' => Transaction::factory(),
            'status' => TransactionReturnRequest::STATUS_PENDING,
            'reason' => fake()->sentence(),
            'evidence_path' => null,
            'admin_response' => null,
            'reviewed_by_user_id' => null,
            'reviewed_at' => null,
        ];
    }
}
