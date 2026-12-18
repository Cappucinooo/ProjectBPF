<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_stores_user_in_user_table_and_authenticates_them(): void
    {
        $response = $this->post(route('login.store'), [
            'name' => 'Tahu Tester',
            'username' => 'tahu-tester',
            'email' => 'tahu@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('user', [
            'name' => 'Tahu Tester',
            'username' => 'tahu-tester',
            'email' => 'tahu@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);
        $this->assertAuthenticated();
        $this->assertNotSame('password123', User::query()->where('email', 'tahu@example.com')->value('password'));
    }

    public function test_public_registration_can_create_a_partner_account(): void
    {
        $response = $this->post(route('login.store'), [
            'name' => 'Mitra Tahu',
            'username' => 'mitra-tahu',
            'email' => 'mitra@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => User::ROLE_PARTNER,
        ]);

        $response->assertRedirect(route('login.index'))
            ->assertSessionHas('status');
        $this->assertDatabaseHas('user', [
            'email' => 'mitra@example.com',
            'role' => User::ROLE_PARTNER,
            'partner_status' => User::PARTNER_STATUS_PENDING,
        ]);
        $this->assertGuest();
    }

    public function test_public_registration_rejects_privileged_roles(): void
    {
        $this->post(route('login.store'), [
            'name' => 'Admin Palsu',
            'username' => 'admin-palsu',
            'email' => 'admin-palsu@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => User::ROLE_ADMINISTRATOR,
        ])
            ->assertSessionHasErrors(['role']);

        $this->assertDatabaseMissing('user', [
            'email' => 'admin-palsu@example.com',
        ]);
    }

    public function test_public_registration_form_offers_customer_and_partner_roles(): void
    {
        $response = $this->get(route('login.create'));

        $response->assertOk()
            ->assertSee('name="role"', false)
            ->assertSee(User::ROLE_CUSTOMER)
            ->assertSee(User::ROLE_PARTNER)
            ->assertDontSee(User::ROLE_ADMINISTRATOR)
            ->assertDontSee(User::ROLE_COURIER);
    }

    public function test_login_and_registration_pages_render_without_site_navigation_or_footer(): void
    {
        foreach ([
            route('login.index') => 'Masuk ke akun Anda',
            route('login.create') => 'Buat akun Anda',
        ] as $url => $heading) {
            $this->get($url)
                ->assertOk()
                ->assertSee('<main class="auth-page">', false)
                ->assertSee('<section class="auth-card"', false)
                ->assertSee($heading)
                ->assertSee('Tahu <span>YR</span>', false)
                ->assertDontSee('<header class="tahu-header"', false)
                ->assertDontSee('<footer class="tahu-footer"', false);
        }
    }

    public function test_login_form_does_not_offer_role_selection(): void
    {
        $response = $this->get(route('login.index'));

        $response->assertOk()
            ->assertDontSee('name="role"', false);
    }

    public function test_navigation_shows_the_admin_panel_only_to_administrators(): void
    {
        $customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
        ]);
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);

        $this->actingAs($customer)
            ->get(route('products.index'))
            ->assertSee(route('logout'), false)
            ->assertDontSee(route('admin.users.index'), false)
            ->assertDontSee(route('admin.products.create'), false)
            ->assertSee(route('transactions.mine'), false)
            ->assertSee(route('profile.edit'), false);

        $this->actingAs($administrator)
            ->get(route('products.index'))
            ->assertSee(route('admin.users.index'), false)
            ->assertDontSee(route('admin.products.create'), false)
            ->assertDontSee(route('transactions.mine'), false)
            ->assertDontSee(route('profile.edit'), false)
            ->assertSee(route('logout'), false);
    }

    public function test_user_can_log_in_with_their_email_and_password(): void
    {
        $user = User::create([
            'name' => 'Tahu Tester',
            'username' => 'tahu-tester',
            'email' => 'tahu@example.com',
            'password' => 'password123',
        ]);

        $response = $this->post(route('login.authenticate'), [
            'email' => 'tahu@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_administrator_login_redirects_to_user_management(): void
    {
        $administrator = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'password123',
            'role' => User::ROLE_ADMINISTRATOR,
        ]);

        $response = $this->post(route('login.authenticate'), [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertAuthenticatedAs($administrator);
    }

    public function test_courier_login_redirects_to_the_delivery_portal(): void
    {
        $courier = User::factory()->create([
            'email' => 'courier@example.com',
            'password' => 'password123',
            'role' => User::ROLE_COURIER,
        ]);

        $response = $this->post(route('login.authenticate'), [
            'email' => 'courier@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('courier.deliveries.index'));
        $this->assertAuthenticatedAs($courier);
        $this->get(route('courier.deliveries.index'))->assertOk();
    }

    public function test_user_can_log_out_and_invalidate_their_session(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('products.index'));
        $this->assertGuest();
    }
}
