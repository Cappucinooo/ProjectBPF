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
        ]);

        $response->assertRedirect('/');
        $this->assertDatabaseHas('user', [
            'name' => 'Tahu Tester',
            'username' => 'tahu-tester',
            'email' => 'tahu@example.com',
        ]);
        $this->assertAuthenticated();
        $this->assertNotSame('password123', User::query()->where('email', 'tahu@example.com')->value('password'));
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

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }
}
