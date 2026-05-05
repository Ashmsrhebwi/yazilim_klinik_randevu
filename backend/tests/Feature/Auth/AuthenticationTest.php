<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Services\HashService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_stored_passwords_are_sha256_hex_and_login_succeeds(): void
    {
        $user = User::factory()->create([
            'password' => 'secret-login',
            'role' => 'patient',
        ]);

        $stored = $user->getRawOriginal('password');
        $this->assertIsString($stored);
        $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $stored);

        $this->assertTrue(app(HashService::class)->verify('secret-login', $stored));

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'secret-login',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('patient.dashboard', absolute: false));
    }
    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create([
            'role' => 'patient',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('patient.dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create([
            'role' => 'patient',
        ]);
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
