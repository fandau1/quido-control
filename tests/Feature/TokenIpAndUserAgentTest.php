<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\PersonalAccessToken;
use Tests\TestCase;

class TokenIpAndUserAgentTest extends TestCase
{
    use RefreshDatabase;

    public function test_token_login_stores_ip_and_user_agent(): void
    {
        $user = User::factory()->create()->forceFill([
            'username' => 'token-user',
            'password' => 'secret123',
            'role' => Role::USER,
        ]);
        $user->save();

        $response = $this->postJson('/api/login', [
            'username' => 'token-user',
            'password' => 'secret123',
        ]);

        $response->assertOk();

        $token = PersonalAccessToken::query()
            ->where('tokenable_id', $user->id)
            ->first();

        if (!$token) {
            throw new \RuntimeException('Token not found in database.');
        }

        if ($token->ip_address === null) {
            throw new \RuntimeException('Token does not have ip_address stored.');
        }

        if ($token->user_agent === null) {
            throw new \RuntimeException('Token does not have user_agent stored.');
        }
    }

    public function test_admin_tokens_index_shows_all_tokens(): void
    {
        $admin = User::factory()->create()->forceFill([
            'username' => 'admin-user',
            'password' => 'secret123',
            'role' => Role::ADMIN,
        ]);
        $admin->save();

        $user1 = User::factory()->create()->forceFill([
            'username' => 'user1',
            'password' => 'secret123',
            'role' => Role::USER,
        ]);
        $user1->save();

        $user2 = User::factory()->create()->forceFill([
            'username' => 'user2',
            'password' => 'secret123',
            'role' => Role::USER,
        ]);
        $user2->save();

        $this->postJson('/api/login', [
            'username' => 'user1',
            'password' => 'secret123',
        ]);

        $this->postJson('/api/login', [
            'username' => 'user2',
            'password' => 'secret123',
        ]);

        $response = $this->actingAs($admin)->get('/admin/tokens');

        $response->assertOk()
            ->assertSee('Active Tokens')
            ->assertSee('user1')
            ->assertSee('user2')
            ->assertSee('127.0.0.1');
    }
}

