@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Devices</h2>
    <a href="{{ route('admin.devices.create') }}" class="btn btn-primary">Add Device</a>
</div>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>IP</th>
            <th>Parsed IOs</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($devices as $device)
        <tr>
            <td>{{ $device->id }}</td>
            <td>{{ $device->name }}</td>
            <td>{{ $device->ip }}</td>
            <td>
                @if($device->IOs->isEmpty())
                    <span class="text-muted">No IOs</span>
                @else
                    <ul class="list-unstyled mb-0">
                        @foreach($device->IOs->groupBy('type') as $type => $ios)
                            <li>
                                <span class="badge bg-secondary">{{ strtoupper($type) }}</span>
                                {{ $ios->pluck('external_id')->join(', ') }}
                            </li>
                        @endforeach
                    </ul>
                @endif
            </td>
            <td>
                <a href="{{ route('admin.devices.edit', $device) }}" class="btn btn-sm btn-warning">Edit</a>
                <a href="{{ route('admin.devices.permissions', $device) }}"
                   class="btn btn-sm btn-info">
                    Permissions
                </a>
                <form action="{{ route('admin.devices.destroy', $device) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
