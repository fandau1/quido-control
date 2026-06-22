<?php

namespace App\Models;

use App\Enums\Role;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('user_permission_devices')]
#[Fillable([
    'role', // user, admin
])]
class UserPermissionDevice extends Model
{
    protected function casts(): array
    {
        return [
            'role' => Role::class,
        ];
    }
}
