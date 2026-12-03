<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_activity_log(): void
    {
        $this->get('/activity-log')->assertRedirect('/login');
    }

    public function test_normal_user_gets_403_from_activity_log(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get('/activity-log')->assertForbidden();
    }

    public function test_admin_can_view_activity_log(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/activity-log')->assertOk();
    }

    public function test_creating_a_user_logs_an_activity_entry(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post('/users', [
            'name' => 'Log Test',
            'email' => 'logtest@example.com',
            'password' => 'password123',
            'role' => 'user',
            'status' => 'active',
        ])->assertRedirect('/users');

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'created',
            'user_id' => $admin->id,
        ]);
        $this->assertStringContainsString(
            'logtest@example.com',
            ActivityLog::where('action', 'created')
                ->where('description', 'like', '%logtest@example.com%')
                ->first()->description
        );
    }

    public function test_updating_and_deleting_a_user_logs_activity_entries(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $target = User::factory()->create(['role' => 'user']);

        $this->actingAs($admin)->put("/users/{$target->id}", [
            'name' => 'Renamed User',
            'email' => $target->email,
            'role' => 'user',
            'status' => 'active',
        ])->assertRedirect('/users');

        $this->actingAs($admin)->delete("/users/{$target->id}")
            ->assertRedirect('/users');

        $this->assertDatabaseHas('activity_logs', ['action' => 'updated']);
        $this->assertDatabaseHas('activity_logs', ['action' => 'deleted']);
    }

    public function test_login_is_logged(): void
    {
        $user = User::factory()->create([
            'email' => 'loginlog@example.com',
            'password' => 'password123',
        ]);

        $this->post('/login', [
            'email' => 'loginlog@example.com',
            'password' => 'password123',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'logged-in',
            'user_id' => $user->id,
        ]);
    }
}
