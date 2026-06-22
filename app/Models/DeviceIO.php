<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $device_id
 * @property string $type
 * @property int $external_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserPermissionDeviceIO> $permissions
 * @property-read int|null $permissions_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeviceIO newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeviceIO newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeviceIO query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeviceIO whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeviceIO whereDeviceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeviceIO whereExternalId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeviceIO whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeviceIO whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeviceIO whereUpdatedAt($value)
 * @mixin \Eloquent
 */
#[Table('device_ios')]
#[Fillable([
    'type',
    'external_id'
])]
class DeviceIO extends Model
{
    public function permissions()
    {
        return $this->hasMany(UserPermissionDeviceIO::class);
    }
}
