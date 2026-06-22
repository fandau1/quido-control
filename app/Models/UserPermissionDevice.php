<?php

namespace App\Models;

use App\Enums\Role;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property int $device_id
 * @property Role $role
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDevice newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDevice newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDevice query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDevice whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDevice whereDeviceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDevice whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDevice whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDevice whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDevice whereUserId($value)
 * @mixin \Eloquent
 */
#[Table('user_permission_devices')]
class UserPermissionDevice extends Model
{
    protected $fillable = [
        'user_id',
        'device_id',
        'role',
    ];

    public function ioPermissions()
    {
        return $this->hasMany(UserPermissionDeviceIO::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function device()
    {
        return $this->belongsTo(Device::class);
    }
}
