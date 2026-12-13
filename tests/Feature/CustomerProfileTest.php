<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomerProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_view_their_profile_form_and_account_dropdown(): void
    {
        $customer = User::factory()->create([
            'name' => '<script>alert(1)</script>',
        ]);

        $this->actingAs($customer)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Akun Saya')
            ->assertSee('name="username"', false)
            ->assertSee('name="phone"', false)
            ->assertSee('name="profile_photo"', false)
            ->assertSee('name="gender"', false)
            ->assertSee('name="birth_date"', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('Nama Toko');

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee(route('profile.edit'), false)
            ->assertSee(route('transactions.mine'), false)
            ->assertSee('Log Out');
    }

    public function test_customer_can_update_profile_and_replace_their_photo(): void
    {
        Storage::fake('public');
        $oldPhotoPath = UploadedFile::fake()
            ->image('profile-lama.png')
            ->storePublicly('profile-photos', 'public');
        $customer = User::factory()->create([
            'profile_photo_path' => $oldPhotoPath,
        ]);

        $response = $this->actingAs($customer)->put(route('profile.update'), [
            'name' => 'Pelanggan Baru',
            'username' => 'pelanggan-baru',
            'email' => 'pelanggan.baru@example.com',
            'phone' => '081234567890',
            'gender' => 'female',
            'birth_date' => '2000-08-03',
            'current_password' => 'password',
            'profile_photo' => UploadedFile::fake()->image('profile-baru.png'),
        ]);

        $response->assertRedirect(route('profile.edit'))
            ->assertSessionHas('status', 'Profil berhasil diperbarui.');

        $updatedCustomer = $customer->fresh();
        $this->assertDatabaseHas('user', [
            'id' => $customer->id,
            'name' => 'Pelanggan Baru',
            'username' => 'pelanggan-baru',
            'email' => 'pelanggan.baru@example.com',
            'phone' => '081234567890',
            'gender' => 'female',
            'email_verified_at' => null,
        ]);
        $this->assertSame('2000-08-03', $updatedCustomer->birth_date->toDateString());
        $this->assertNotNull($updatedCustomer->username_changed_at);
        $this->assertNotSame($oldPhotoPath, $updatedCustomer->profile_photo_path);
        Storage::disk('public')->assertExists($updatedCustomer->profile_photo_path);
        Storage::disk('public')->assertMissing($oldPhotoPath);
    }

    public function test_customer_can_change_their_username_only_once(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->put(route('profile.update'), $this->profilePayload($customer, [
                'username' => 'username-perubahan-pertama',
            ]))
            ->assertRedirect(route('profile.edit'));

        $response = $this->put(route('profile.update'), $this->profilePayload($customer->fresh(), [
            'username' => 'username-perubahan-kedua',
        ]));

        $response->assertSessionHasErrors([
            'username' => 'Username hanya dapat diubah satu kali.',
        ]);
        $this->assertDatabaseHas('user', [
            'id' => $customer->id,
            'username' => 'username-perubahan-pertama',
        ]);

        $this->actingAs($customer->fresh())
            ->get(route('profile.edit'))
            ->assertSee('value="username-perubahan-pertama"', false)
            ->assertSee('readonly', false);
    }

    public function test_customer_must_confirm_their_password_to_change_email(): void
    {
        $customer = User::factory()->create();
        $payload = $this->profilePayload($customer, [
            'email' => 'email-baru@example.com',
        ]);

        $this->actingAs($customer)
            ->put(route('profile.update'), $payload)
            ->assertSessionHasErrors([
                'current_password' => 'Masukkan password saat ini untuk mengubah email.',
            ]);

        $payload['current_password'] = 'password-salah';
        $this->put(route('profile.update'), $payload)
            ->assertSessionHasErrors([
                'current_password' => 'Password saat ini tidak sesuai.',
            ]);

        $this->assertDatabaseHas('user', [
            'id' => $customer->id,
            'email' => $customer->email,
        ]);
    }

    public function test_customer_cannot_upload_a_non_image_as_their_profile_photo(): void
    {
        Storage::fake('public');
        $customer = User::factory()->create();

        $response = $this->actingAs($customer)->put(route('profile.update'), $this->profilePayload($customer, [
            'profile_photo' => UploadedFile::fake()->create('payload.txt', 10, 'text/plain'),
        ]));

        $response->assertSessionHasErrors([
            'profile_photo' => 'Foto profil harus berupa gambar JPG atau PNG.',
        ]);
        Storage::disk('public')->assertDirectoryEmpty('profile-photos');
    }

    public function test_customer_cannot_upload_a_profile_photo_with_a_gif_extension(): void
    {
        Storage::fake('public');
        $customer = User::factory()->create();

        $response = $this->actingAs($customer)->put(route('profile.update'), $this->profilePayload($customer, [
            'profile_photo' => UploadedFile::fake()->image('profile.gif'),
        ]));

        $response->assertSessionHasErrors([
            'profile_photo' => 'Foto profil hanya boleh berupa JPG atau PNG.',
        ]);
        Storage::disk('public')->assertDirectoryEmpty('profile-photos');
    }

    public function test_customer_cannot_upload_a_profile_photo_larger_than_one_megabyte(): void
    {
        Storage::fake('public');
        $customer = User::factory()->create();

        $response = $this->actingAs($customer)->put(route('profile.update'), $this->profilePayload($customer, [
            'profile_photo' => UploadedFile::fake()->image('profile-besar.png')->size(1025),
        ]));

        $response->assertSessionHasErrors([
            'profile_photo' => 'Ukuran foto profil maksimal 1 MB.',
        ]);
        Storage::disk('public')->assertDirectoryEmpty('profile-photos');
    }

    public function test_customer_cannot_set_an_invalid_gender_or_future_birth_date(): void
    {
        $customer = User::factory()->create();

        $response = $this->actingAs($customer)->put(route('profile.update'), $this->profilePayload($customer, [
            'gender' => 'invalid',
            'birth_date' => now()->addDay()->toDateString(),
        ]));

        $response->assertSessionHasErrors([
            'gender' => 'Gender yang dipilih tidak valid.',
            'birth_date' => 'Tanggal lahir tidak boleh di masa depan.',
        ]);
    }

    public function test_guest_is_redirected_and_administrator_is_forbidden_from_customer_profile(): void
    {
        $this->get(route('profile.edit'))
            ->assertRedirect(route('login.index'));

        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);

        $this->actingAs($administrator)
            ->get(route('profile.edit'))
            ->assertForbidden();

        $this->put(route('profile.update'), [])
            ->assertForbidden();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function profilePayload(User $user, array $overrides = []): array
    {
        return array_merge([
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'phone' => $user->phone,
            'gender' => $user->gender,
            'birth_date' => $user->birth_date?->toDateString(),
        ], $overrides);
    }
}
