<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthBlackBoxTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::query()->create([
            'name' => 'Admin Irakic',
            'email' => 'admin@irakicbakery.com',
            'password' => Hash::make('Secret123!'),
        ]);
    }

    public function test_guest_cannot_access_admin_dashboard_and_is_redirected_to_login(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/login');
    }

    public function test_admin_can_login_with_valid_credentials_and_access_dashboard(): void
    {
        $admin = $this->createAdmin();

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'Secret123!',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Ringkasan Dashboard');
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $admin = $this->createAdmin();

        $response = $this->from('/login')->post('/login', [
            'email' => $admin->email,
            'password' => 'WrongPassword',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_fails_with_unregistered_email(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'unknown@irakicbakery.com',
            'password' => 'Secret123!',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_attempts_are_rate_limited_after_five_failures(): void
    {
        $admin = $this->createAdmin();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => $admin->email,
                'password' => 'WrongPassword',
            ]);
        }

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'WrongPassword',
        ]);

        $response->assertStatus(429);
    }

    public function test_admin_can_logout(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        $response = $this->post('/logout');

        $response->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_public_registration_and_forgot_password_routes_are_disabled(): void
    {
        $this->get('/register')->assertNotFound();
        $this->get('/forgot-password')->assertNotFound();
    }
}
