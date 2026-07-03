<?php

namespace App\Http\Controllers\Gateway;

use App\Models\Device;
use App\Models\UserPermissionDevice;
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

        $user = auth()->user();

        // TODO: dočasně povolen jen pulz (type=p) na jednotlivém výstupu.
        // Ostatní typy (s, r, i, c, C, S, R, A, T) jsou zakázané, dokud
        // nebude domyšlená a otestovaná permission logika i pro ně
        // (hromadné příkazy S/R/A/T a nulování čítačů C nemají jasně
        // definované mapování na jednotlivé io permissions).
        if (($params['type'] ?? null) !== 'p') {
            abort(403, 'Tento typ příkazu není povolen.');
        }

        if (!isset($params['id']) || !ctype_digit((string) $params['id'])) {
            abort(422, 'Chybí nebo je neplatný parametr id.');
        }

        $devicePermission = UserPermissionDevice::where('user_id', $user->id)
            ->where('device_id', $device->id)
            ->firstOrFail();

        $allowed = $devicePermission->ioPermissions()
            ->with('io')
            ->get()
            ->groupBy(fn($p) => $p->io->type)
            ->map(fn($group) => $group->pluck('io.external_id')->flip());

        $allowedOutIds = $allowed['dout'];

        if (!isset($allowedOutIds[(int) $params['id']])) {
            abort(403, 'Nemáte oprávnění ovládat tento výstup.');
        }

        $url = $this->url($device->ip, 'set.xml');

        $response = Http::get($url, $params);

        return response($response->body(), 200)
            ->header('Content-Type', 'application/xml');
    }
}
