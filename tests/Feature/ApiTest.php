<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    private function adminToken(): string
    {
        $admin = User::factory()->create(['role' => 'admin', 'password' => 'password123']);

        return $this->postJson('/api/login', [
            'email' => $admin->email,
            'password' => 'password123',
        ])->assertOk()->json('token');
    }

    private function userToken(): string
    {
        $user = User::factory()->create(['role' => 'user', 'password' => 'password123']);

        return $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password123',
        ])->assertOk()->json('token');
    }

    public function test_login_returns_a_token_for_valid_credentials(): void
    {
        $user = User::factory()->create(['password' => 'password123']);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $response->assertOk()->assertJsonStructure(['token', 'token_type', 'user']);
    }

    public function test_login_rejects_wrong_password(): void
    {
        $user = User::factory()->create(['password' => 'password123']);

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertUnprocessable();
    }

    public function test_api_users_requires_a_token(): void
    {
        $this->getJson('/api/users')->assertUnauthorized();
    }

    public function test_api_lists_users_with_search_and_pagination(): void
    {
        User::factory()->create(['name' => 'Alice Searchable']);
        User::factory()->create(['name' => 'Bob Other']);

        $response = $this->withToken($this->userToken())
            ->getJson('/api/users?search=Alice&per_page=5');

        $response->assertOk()
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.name', 'Alice Searchable');
    }

    public function test_api_shows_one_user(): void
    {
        $target = User::factory()->create();

        $this->withToken($this->userToken())
            ->getJson("/api/users/{$target->id}")
            ->assertOk()
            ->assertJsonPath('email', $target->email);
    }

    public function test_api_create_update_delete_require_admin(): void
    {
        $token = $this->userToken();
        $target = User::factory()->create();

        $this->withToken($token)->postJson('/api/users', [
            'name' => 'Nope', 'email' => 'nope@example.com',
            'password' => 'password123', 'role' => 'user', 'status' => 'active',
        ])->assertForbidden();

        $this->withToken($token)->putJson("/api/users/{$target->id}", [
            'name' => 'Nope',
        ])->assertForbidden();

        $this->withToken($token)->deleteJson("/api/users/{$target->id}")
            ->assertForbidden();
    }

    public function test_api_admin_can_create_update_and_delete_a_user(): void
    {
        $token = $this->adminToken();

        $created = $this->withToken($token)->postJson('/api/users', [
            'name' => 'Api Created',
            'email' => 'apicreated@example.com',
            'password' => 'password123',
            'role' => 'user',
            'status' => 'active',
        ])->assertCreated()->assertJsonPath('name', 'Api Created');

        $id = $created->json('id');

        $this->withToken($token)->putJson("/api/users/{$id}", [
            'name' => 'Api Renamed',
        ])->assertOk()->assertJsonPath('name', 'Api Renamed');

        $this->withToken($token)->deleteJson("/api/users/{$id}")
            ->assertOk();

        $this->assertDatabaseMissing('users', ['id' => $id]);
    }
}
