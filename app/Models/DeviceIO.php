<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('device_ios')]
#[Fillable([
    'type',
    'external_id'
])]
class DeviceIO extends Model
{
    //
}
