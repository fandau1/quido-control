<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Device;
use App\Models\User;
use App\Models\UserPermissionDevice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class UserAuthenticationMetadataTest extends TestCase
{
    use RefreshDatabase;

    public function test_token_login_sets_last_login_at(): void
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

        $response->assertOk()->assertJsonStructure([
            'token',
            'user' => [
                'id',
                'username',
                'last_login_at',
            ],
        ]);

        $user->refresh();

        if ($user->last_login_at === null) {
            throw new \RuntimeException('Token login did not set last_login_at.');
        }
    }

    public function test_admin_login_sets_last_login_at(): void
    {
        $user = User::factory()->create()->forceFill([
            'username' => 'admin-user',
            'password' => 'secret123',
            'role' => Role::ADMIN,
        ]);
        $user->save();

        $response = $this->post('/admin/login', [
            'username' => 'admin-user',
            'password' => 'secret123',
        ]);

        $response->assertRedirect('/admin/devices');

        $user->refresh();

        if ($user->last_login_at === null) {
            throw new \RuntimeException('Admin login did not set last_login_at.');
        }
    }

    public function test_admin_users_index_shows_login_and_token_metadata(): void
    {
        Carbon::setTestNow('2026-07-04 10:00:00');

        $admin = User::factory()->create()->forceFill([
            'username' => 'admin-user',
            'password' => 'secret123',
            'role' => Role::ADMIN,
        ]);
        $admin->save();

        $tokenUser = User::factory()->create()->forceFill([
            'username' => 'token-user',
            'password' => 'secret123',
            'role' => Role::USER,
            'last_login_at' => Carbon::parse('2026-07-03 08:00:00'),
        ]);
        $tokenUser->save();

        $device = Device::query()->forceCreate([
            'name' => 'Main device',
            'namespace' => 'demo-main',
            'ip' => '192.168.1.10',
            'type' => 'quido',
        ]);

        UserPermissionDevice::query()->forceCreate([
            'user_id' => $tokenUser->id,
            'device_id' => $device->id,
            'role' => Role::USER,
        ]);

        $token = $tokenUser->createToken('spa');

        DB::table('personal_access_tokens')
            ->where('id', $token->accessToken->id)
            ->update([
                'last_used_at' => Carbon::parse('2026-07-03 09:15:00'),
            ]);

        $response = $this->actingAs($admin)->get('/admin/users');

        $response->assertOk()
            ->assertSee('Last login')
            ->assertSee('Token count')
            ->assertSee('Last token use')
            ->assertSee('2026-07-03 08:00:00')
            ->assertSee('2026-07-03 09:15:00')
            ->assertSee('1');

        Carbon::setTestNow();
    }
}



