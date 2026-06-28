<?php

namespace App\Http\Controllers\Gateway;

use App\Models\Device;
use App\Models\UserPermissionDevice;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Http;
use SimpleXMLElement;

class QuidoController extends Controller
{

    private function url($basePath, $path): string
    {
        return rtrim($basePath, '/') . '/' . ltrim($path, '/');
    }

    public function fresh(Device $device): \Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\Response
    {
        $user = auth()->user();

        $devicePermission = UserPermissionDevice::where('user_id', $user->id)
            ->where('device_id', $device->id)
            ->firstOrFail();

        $allowed = $devicePermission->ioPermissions()
            ->with('io')
            ->get()
            ->groupBy(fn($p) => $p->io->type)
            ->map(fn($group) => $group->pluck('io.external_id')->flip());

        $xml = new SimpleXMLElement(
            Http::get($this->url($device->ip, 'fresh.xml'))->body()
        );

        // Sestavíme nové XML se stejným namespace jako originál
        $ns = $xml->getNamespaces()[''] ?? '';
        $out = new SimpleXMLElement(
            $ns ? "<root xmlns=\"{$ns}\"/>" : '<root/>'
        );

        foreach ($allowed as $type => $ids) {
            foreach ($xml->$type as $element) {
                if (!isset($ids[(int) $element['id']])) continue;

                // Zkopíruj element i se všemi jeho atributy
                $child = $out->addChild($type);
                foreach ($element->attributes() as $key => $value) {
                    $child->addAttribute($key, (string) $value);
                }
            }
        }

        // Status metadata vždy přidáme
        $status = $out->addChild('status');
        foreach ($xml->status->attributes() as $key => $value) {
            $status->addAttribute($key, (string) $value);
        }

        return response($out->asXML(), 200)
            ->header('Content-Type', 'application/xml');
    }

    public function heartbeat(Device $device) {
        return response(
            Http::get($this->url($device->ip, 'is.xml'))->body(),
            200
        )->header('Content-Type', 'application/xml');
    }

    public function set(Device $device): \Illuminate\Http\Response
    {
        $params = request()->query();

        $url = $this->url($device->ip, 'set.xml');

        $response = Http::get($url, $params);

        // TODO přidat permission
        return response($response->body(), 200)
            ->header('Content-Type', 'application/xml');
    }
}
