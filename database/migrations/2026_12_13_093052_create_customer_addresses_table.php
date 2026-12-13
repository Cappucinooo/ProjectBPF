<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('customer_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('user')->cascadeOnDelete();
            $table->string('label', 20)->default('home');
            $table->string('recipient');
            $table->string('phone', 30);
            $table->string('province', 100);
            $table->string('city', 100);
            $table->string('district', 100);
            $table->string('postal_code', 10);
            $table->text('street');
            $table->string('details')->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'is_default']);
        });

        DB::table('user')
            ->whereNotNull('address_recipient')
            ->whereNotNull('address_phone')
            ->whereNotNull('address_province')
            ->whereNotNull('address_city')
            ->whereNotNull('address_district')
            ->whereNotNull('address_postal_code')
            ->whereNotNull('address_street')
            ->orderBy('id')
            ->chunkById(100, function (Collection $users): void {
                $addresses = $users->map(fn (object $user): array => [
                    'user_id' => $user->id,
                    'label' => in_array($user->address_label, ['home', 'office', 'other'], true)
                        ? $user->address_label
                        : 'home',
                    'recipient' => $user->address_recipient,
                    'phone' => $user->address_phone,
                    'province' => $user->address_province,
                    'city' => $user->address_city,
                    'district' => $user->address_district,
                    'postal_code' => $user->address_postal_code,
                    'street' => $user->address_street,
                    'details' => $user->address_details,
                    'is_default' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ])->all();

                DB::table('customer_addresses')->insert($addresses);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_addresses');
    }
};
