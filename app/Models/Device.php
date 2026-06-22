<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Enums\DeviceType;

/**
 * @property int $id
 * @property string $name
 * @property string $namespace
 * @property string $ip
 * @property DeviceType $type
 * @property string|null $serial
 * @property string|null $firmware
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DeviceIO> $IOs
 * @property-read int|null $i_os_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device whereFirmware($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device whereIp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device whereNamespace($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device whereSerial($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device whereUpdatedAt($value)
 * @mixin \Eloquent
 */
#[Table('devices')]
#[Fillable([
    'name',
    'namespace',
    'ip',
    'type',
    'serial',
    'firmware',
])]
class Device extends Model
{
    protected function casts(): array
    {
        return [
            'type' => DeviceType::class,
        ];
    }

    # IoT body (DIN / DOUT / TEMP)
    public function IOs()
    {
        return $this->hasMany(DeviceIO::class);
    }

    # uživatelé s přístupem
    public function users()
    {
        return $this->belongsToMany(User::class, 'permission_device')
            ->withPivot(['can_read', 'can_write']);
    }

}
