<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_user_management(): void
    {
        $response = $this->get(route('admin.users.index'));

        $response->assertRedirect(route('login.index'));
    }

    public function test_customer_cannot_access_user_management(): void
    {
        $customer = User::factory()->create();

        $response = $this->actingAs($customer)->get(route('admin.users.index'));

        $response->assertForbidden();
    }

    public function test_administrator_can_view_and_create_users_with_a_selected_role(): void
    {
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);

        $this->actingAs($administrator)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Kelola user');

        $this->get(route('admin.users.create'))
            ->assertOk()
            ->assertSee('name="role"', false)
            ->assertSee('Admin')
            ->assertSee('Kurir')
            ->assertSee('Mitra');

        $customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->get(route('admin.users.edit', $customer))
            ->assertOk()
            ->assertSee('name="role"', false);

        $response = $this->post(route('admin.users.store'), [
            'name' => 'Admin Baru',
            'username' => 'admin-baru',
            'email' => 'admin-baru@example.com',
            'password' => 'secure-pass-123',
            'password_confirmation' => 'secure-pass-123',
            'role' => User::ROLE_ADMINISTRATOR,
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('user', [
            'email' => 'admin-baru@example.com',
            'role' => User::ROLE_ADMINISTRATOR,
        ]);

        $this->post(route('admin.users.store'), [
            'name' => 'Kurir Baru',
            'username' => 'kurir-baru',
            'email' => 'kurir-baru@example.com',
            'password' => 'secure-pass-123',
            'password_confirmation' => 'secure-pass-123',
            'role' => User::ROLE_COURIER,
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('user', [
            'email' => 'kurir-baru@example.com',
            'role' => User::ROLE_COURIER,
        ]);

        $this->post(route('admin.users.store'), [
            'name' => 'Mitra Baru',
            'username' => 'mitra-baru',
            'email' => 'mitra-baru@example.com',
            'password' => 'secure-pass-123',
            'password_confirmation' => 'secure-pass-123',
            'role' => User::ROLE_PARTNER,
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('user', [
            'email' => 'mitra-baru@example.com',
            'role' => User::ROLE_PARTNER,
            'partner_status' => User::PARTNER_STATUS_APPROVED,
        ]);
    }

    public function test_administrator_can_promote_a_customer_without_changing_their_password(): void
    {
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
        ]);
        $originalPassword = $customer->password;

        $response = $this->actingAs($administrator)->put(route('admin.users.update', $customer), [
            'name' => $customer->name,
            'username' => $customer->username,
            'email' => $customer->email,
            'role' => User::ROLE_ADMINISTRATOR,
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('user', [
            'id' => $customer->id,
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $this->assertSame($originalPassword, $customer->fresh()->password);
    }

    public function test_administrator_can_delete_a_customer(): void
    {
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
        ]);

        $response = $this->actingAs($administrator)->delete(route('admin.users.destroy', $customer));

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('user', ['id' => $customer->id]);
    }

    public function test_administrator_cannot_delete_their_own_account(): void
    {
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);

        $response = $this->actingAs($administrator)->delete(route('admin.users.destroy', $administrator));

        $response->assertForbidden();
        $this->assertModelExists($administrator);
    }

    public function test_administrator_cannot_demote_their_own_account(): void
    {
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);

        $response = $this->actingAs($administrator)->put(route('admin.users.update', $administrator), [
            'name' => $administrator->name,
            'username' => $administrator->username,
            'email' => $administrator->email,
            'role' => User::ROLE_CUSTOMER,
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertDatabaseHas('user', [
            'id' => $administrator->id,
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
    }

    public function test_admin_seeder_creates_an_administrator_from_environment_configuration(): void
    {
        config([
            'admin.initial_admin' => [
                'name' => 'Admin Seed',
                'username' => 'admin-seed',
                'email' => 'admin-seed@example.com',
                'password' => 'secure-pass-123',
            ],
        ]);

        $this->seed(AdminSeeder::class);

        $this->assertDatabaseHas('user', [
            'email' => 'admin-seed@example.com',
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
    }

    public function test_admin_seeder_promotes_the_configured_existing_user(): void
    {
        $customer = User::factory()->create([
            'email' => 'existing@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);
        $originalPassword = $customer->password;

        config([
            'admin.initial_admin' => [
                'name' => null,
                'username' => null,
                'email' => 'existing@example.com',
                'password' => null,
            ],
        ]);

        $this->seed(AdminSeeder::class);

        $this->assertDatabaseHas('user', [
            'id' => $customer->id,
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $this->assertSame($originalPassword, $customer->fresh()->password);
    }
}
