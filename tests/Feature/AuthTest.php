<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_login_page(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Cargo Go');
        $response->assertSee('Sign in');
    }

    public function test_guest_can_view_international_home_page_at_root(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Cargo Go');
        $response->assertSee('Global Cargo Visibility Across International Corridors.');
    }

    public function test_guest_redirected_to_login_from_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'operator@cargotrace.com',
            'password' => Hash::make('password'),
            'role' => UserRole::OPERATOR,
        ]);

        $response = $this->post('/login', [
            'email' => 'operator@cargotrace.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_login_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'operator@cargotrace.com',
            'password' => Hash::make('password'),
            'role' => UserRole::OPERATOR,
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'operator@cargotrace.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_new_user_can_register_as_customer(): void
    {
        $response = $this->post('/register', [
            'name' => 'John Doe Freight',
            'email' => 'john@freight.com',
            'password' => 'securePassword123',
            'password_confirmation' => 'securePassword123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'john@freight.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals(UserRole::CUSTOMER, $user->role);
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create([
            'role' => UserRole::CUSTOMER,
        ]);

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_unauthenticated_api_request_returns_401(): void
    {
        $response = $this->getJson('/api/user');

        $response->assertStatus(401);
    }

    public function test_api_login_returns_sanctum_token(): void
    {
        User::factory()->create([
            'email' => 'api.user@cargotrace.com',
            'password' => Hash::make('apiPassword123'),
            'role' => UserRole::CUSTOMER,
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'api.user@cargotrace.com',
            'password' => 'apiPassword123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'user' => ['id', 'name', 'email', 'role'],
                'token',
            ]);
    }

    public function test_api_login_with_invalid_credentials_returns_401(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'nonexistent@cargotrace.com',
            'password' => 'invalid',
        ]);

        $response->assertStatus(401)
            ->assertJson(['message' => 'Invalid credentials.']);
    }
}
