<?php

namespace App\Models;

use App\Enums\Permission;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('user_permission_device_ios')]
#[Fillable([
    'device_id',
    'permission'
])]
class UserPermissionDeviceIO extends Model
{
    protected function casts(): array
    {
        return [
            'permission' => Permission::class,
        ];
    }
}
