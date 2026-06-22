<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Device;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DeviceController
{
    public function index()
    {
        $devices = Device::with('IOs')->get();
        return view('admin.devices.index', compact('devices'));
    }

    public function create()
    {
        return view('admin.devices.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'namespace' => 'required|alpha_dash|unique:devices,namespace',
            'ip' => 'required|unique:devices,ip',
            'type' => 'nullable',
            'serial' => 'nullable',
            'firmware' => 'nullable',
        ]);

        $data['type'] = $data['type'] ?? 'quido';
        $device = Device::create($data);

        $this->syncDeviceIOs($device, $device->ip);

        return redirect()->route('admin.devices.index')->with('success', 'Device created and IOs synced.');
    }

    public function edit(Device $device)
    {
        return view('admin.devices.edit', compact('device'));
    }

    public function update(Request $request, Device $device)
    {
        $data = $request->validate([
            'name' => 'required',
            'namespace' => 'required|alpha_dash|unique:devices,namespace,' . $device->id,
            'ip' => 'required|unique:devices,ip,' . $device->id,
            'type' => 'nullable',
            'serial' => 'nullable',
            'firmware' => 'nullable',
        ]);

        $data['type'] = $data['type'] ?? 'quido';
        $device->update($data);

        $this->syncDeviceIOs($device, $device->ip);

        return redirect()->route('admin.devices.index')->with('success', 'Device updated and IOs synced.');
    }

    public function destroy(Device $device)
    {
        $device->delete();
        return redirect()->route('admin.devices.index')->with('success', 'Device deleted.');
    }

    protected function syncDeviceIOs(Device $device, string $ip)
    {
        try {
            $url = str_starts_with($ip, 'http') ? "{$ip}/fresh.xml" : "http://{$ip}/fresh.xml";
            $response = Http::timeout(5)->get($url);

            if ($response->successful()) {
                $xml = simplexml_load_string($response->body());
                if ($xml !== false) {
                    $device->IOs()->delete();

                    foreach (['din', 'dout', 'temp'] as $type) {
                        if (isset($xml->$type)) {
                            foreach ($xml->$type as $node) {
                                $device->IOs()->create([
                                    'type' => $type,
                                    'external_id' => (int) $node['id']
                                ]);
                            }
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            Log::error("Failed to fetch fresh.xml for IP {$ip}: " . $e->getMessage());
        }
    }
}
