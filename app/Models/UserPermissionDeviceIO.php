<?php

namespace App\Models;

use App\Enums\Permission;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property int $device_io_id
 * @property Permission $permission
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDeviceIO newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDeviceIO newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDeviceIO query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDeviceIO whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDeviceIO whereDeviceIoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDeviceIO whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDeviceIO wherePermission($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDeviceIO whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDeviceIO whereUserId($value)
 * @mixin \Eloquent
 */
#[Table('user_permission_device_ios')]
class UserPermissionDeviceIO extends Model
{
    public $incrementing = false;

    protected $primaryKey = null;

    protected $fillable = [
        'user_permission_device_id',
        'device_io_id',
        'permission',
    ];

    protected $casts = [
        'permission' => Permission::class,
    ];

    public function io()
    {
        return $this->belongsTo(DeviceIO::class, 'device_io_id');
    }
}
