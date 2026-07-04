<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;
use Tests\TestCase;

class TokenRevocationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_revoke_token(): void
    {
        $admin = User::factory()->create()->forceFill([
            'username' => 'admin-user',
            'password' => 'secret123',
            'role' => Role::ADMIN,
        ]);
        $admin->save();

        $user = User::factory()->create()->forceFill([
            'username' => 'token-user',
            'password' => 'secret123',
            'role' => Role::USER,
        ]);
        $user->save();

        // Create a token
        $tokenResponse = $this->postJson('/api/login', [
            'username' => 'token-user',
            'password' => 'secret123',
        ]);

        $token = PersonalAccessToken::query()
            ->where('tokenable_id', $user->id)
            ->first();

        if (!$token) {
            throw new \RuntimeException('Token not created');
        }

        $tokenId = $token->id;

        // Revoke the token via admin
        $response = $this->actingAs($admin)->delete(
            route('admin.tokens.destroy', $token)
        );

        $response->assertRedirect(route('admin.tokens.index'))
            ->assertSessionHas('success');

        // Verify token is deleted
        if (PersonalAccessToken::find($tokenId)) {
            throw new \RuntimeException('Token was not deleted');
        }
    }

    public function test_password_change_revokes_all_tokens(): void
    {
        $user = User::factory()->create()->forceFill([
            'username' => 'token-user',
            'password' => 'secret123',
            'role' => Role::USER,
        ]);
        $user->save();

        // Create a token
        $this->postJson('/api/login', [
            'username' => 'token-user',
            'password' => 'secret123',
        ]);

        $tokenCount = PersonalAccessToken::where('tokenable_id', $user->id)->count();

        if ($tokenCount !== 1) {
            throw new \RuntimeException("Expected 1 token, got {$tokenCount}");
        }

        // Change password via admin (using PUT)
        $admin = User::factory()->create()->forceFill([
            'username' => 'admin-user',
            'password' => 'secret123',
            'role' => Role::ADMIN,
        ]);
        $admin->save();

        $response = $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'username' => 'token-user',
            'password' => 'newpassword123',
            'role' => 'user',
        ]);

        $response->assertRedirect();

        // Verify all tokens are deleted
        $tokenCountAfter = PersonalAccessToken::where('tokenable_id', $user->id)->count();

        if ($tokenCountAfter !== 0) {
            throw new \RuntimeException("Expected 0 tokens after password change, got {$tokenCountAfter}");
        }
    }

    public function test_user_cannot_login_with_old_token_after_password_change(): void
    {
        $user = User::factory()->create()->forceFill([
            'username' => 'token-user',
            'password' => 'secret123',
            'role' => Role::USER,
        ]);
        $user->save();

        // Login and get token
        $loginResponse = $this->postJson('/api/login', [
            'username' => 'token-user',
            'password' => 'secret123',
        ]);

        $oldToken = $loginResponse->json('token');

        // Change password
        $user->forceFill(['password' => Hash::make('newpassword123')])->save();

        // Try to use old token
        $response = $this->withHeader('Authorization', "Bearer {$oldToken}")
            ->getJson('/api/me');

        $response->assertStatus(401);
    }
}
