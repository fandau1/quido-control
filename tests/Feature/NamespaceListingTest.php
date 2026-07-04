<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Device;
use App\Models\User;
use App\Models\UserPermissionDevice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NamespaceListingTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_list_assigned_namespaces(): void
    {
        $user = User::factory()->create()->forceFill([
            'username' => 'token-user',
            'password' => 'secret123',
            'role' => Role::USER,
        ]);
        $user->save();

        $device = Device::query()->forceCreate([
            'name' => 'Main device',
            'namespace' => 'emko-main',
            'ip' => '192.168.1.10',
            'type' => 'quido',
        ]);

        UserPermissionDevice::query()->forceCreate([
            'user_id' => $user->id,
            'device_id' => $device->id,
            'role' => Role::USER,
        ]);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/namespaces');

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment([
                'name' => 'Main device',
                'namespace' => 'emko-main',
            ]);
    }
}



