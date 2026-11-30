<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(): User
    {
        return User::create([
            'name' => 'API Test Admin',
            'email' => 'admin-' . Str::uuid() . '@test.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);
    }

    public function test_user_can_login_to_api_with_correct_credentials(): void
    {
        $user = $this->createUser();

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password123',
            'device_name' => 'CargoTrace Test',
        ]);

        $response->assertOk()
            ->assertJson([
                'message' => 'Login API berhasil.',
                'token_type' => 'Bearer',
                'user' => [
                    'id' => $user->id,
                    'email' => $user->email,
                    'role' => 'admin',
                ],
            ])
            ->assertJsonStructure([
                'message',
                'token',
                'token_type',
                'user' => ['id', 'name', 'email', 'role'],
            ]);

        $this->assertDatabaseCount('personal_access_tokens', 1);
    }

    public function test_api_login_fails_with_wrong_password(): void
    {
        $user = $this->createUser();

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertUnauthorized()
            ->assertJson([
                'message' => 'Email atau password salah.',
            ]);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_api_protected_routes_require_authentication(): void
    {
        $this->getJson('/api/user')->assertUnauthorized();

        $this->getJson('/api/shipments')->assertUnauthorized();

        $this->postJson('/api/logout')->assertUnauthorized();
    }

    public function test_authenticated_user_can_access_api_and_logout(): void
    {
        $user = $this->createUser();

        $loginResponse = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $loginResponse->assertOk();

        $token = $loginResponse->json('token');

        $this->withToken($token)
            ->getJson('/api/user')
            ->assertOk()
            ->assertJson([
                'user' => [
                    'id' => $user->id,
                    'email' => $user->email,
                    'role' => 'admin',
                ],
            ]);

        $this->withToken($token)
            ->getJson('/api/shipments')
            ->assertOk()
            ->assertJsonStructure([
                'data',
                'pagination' => [
                    'current_page',
                    'last_page',
                    'per_page',
                    'total',
                ],
            ]);

        $this->withToken($token)
            ->postJson('/api/logout')
            ->assertOk()
            ->assertJson([
                'message' => 'Token API berhasil dicabut.',
            ]);

        $this->assertDatabaseCount('personal_access_tokens', 0);

        // Muat ulang guard agar tidak menggunakan autentikasi dari request sebelumnya.
        $this->app['auth']->forgetGuards();

        $this->withToken($token)
            ->getJson('/api/user')
            ->assertUnauthorized();
    }
}
