<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class QuidoService
{
    private function url($path): string
    {
        return rtrim(config('quido.base_url'), '/') . '/' . ltrim($path, '/');
    }

    public function fresh(): string
    {
        return Http::get($this->url('fresh.xml'))->body();
    }

    public function set($params): string
    {
        return Http::get($this->url('set.xml'), $params)->body();
    }

    public function heartbeat(): string
    {
        return Http::get($this->url('is.xml'))->body();
    }
}
