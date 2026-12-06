<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Validator;

class AdminSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $configuration = config('admin.initial_admin');
        $email = $configuration['email'];

        if (blank($email)) {
            if (collect($configuration)->contains(fn (mixed $value): bool => filled($value))) {
                throw new \RuntimeException('Set INITIAL_ADMIN_EMAIL before configuring the initial administrator.');
            }

            return;
        }

        Validator::make(
            ['email' => $email],
            ['email' => ['required', 'email', 'max:255']],
        )->validate();

        $existingUser = User::query()->where('email', $email)->first();

        if ($existingUser !== null) {
            if (! $existingUser->isAdministrator()) {
                $existingUser->forceFill(['role' => User::ROLE_ADMINISTRATOR])->save();
            }

            return;
        }

        $validated = Validator::make($configuration, [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:user,username'],
            'email' => ['required', 'email', 'max:255', 'unique:user,email'],
            'password' => ['required', 'string', 'min:8'],
        ])->validate();

        User::create([
            ...$validated,
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
    }
}
