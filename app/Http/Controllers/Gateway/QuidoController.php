<?php

namespace App\Http\Controllers\Gateway;

use App\Models\Device;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Http;

class QuidoController extends Controller
{

    private function url($basePath, $path): string
    {
        return rtrim($basePath, '/') . '/' . ltrim($path, '/');
    }

    public function fresh(Device $device)
    {
        // TODO check for auth

        return response(
            Http::get($this->url($device->ip, 'fresh.xml'))->body(),
            200
        )->header('Content-Type', 'application/xml');
    }

    public function heartbeat(Device $device) {
        return response(
            Http::get($this->url($device->ip, 'is.xml'))->body(),
            200
        )->header('Content-Type', 'application/xml');
    }

    public function set(Device $device, $params): string
    {
        return response(
            Http::get($this->url($device->ip, 'set.xml'))->body(),
            200
        )->header('Content-Type', 'application/xml');    }
}
