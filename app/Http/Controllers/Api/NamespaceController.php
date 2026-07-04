<?php

namespace App\Http\Controllers\Api;

use App\Models\Device;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

class NamespaceController extends Controller
{
    public function index(): JsonResponse
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([]);
        }

        $deviceIds = $user->devicePermissions()
            ->distinct()
            ->pluck('device_id');

        $namespaces = Device::query()
            ->when($deviceIds, fn ($query) => $query->whereIn('id', $deviceIds))
            ->orderBy('name')
            ->get(['id', 'name', 'namespace']);

        return response()->json($namespaces);
    }
}


