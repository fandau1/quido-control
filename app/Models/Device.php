<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Table('devices')]
#[Fillable([
    'name',
    'ip',
    'type',
    'serial',
    'firmware',
])]
class Device extends Model
{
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
