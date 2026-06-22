@extends('layouts.admin')

@section('content')
<h2>Device Permissions </h2><span>{{ $device->name }}</span>
<form method="POST" action="{{ route('admin.devices.permissions.update', $device) }}">
    @csrf
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>User \ IO</th>

            @foreach($ios as $io)
                <th>
                    {{ strtoupper($io->type) }} #{{ $io->external_id }}
                </th>
            @endforeach
        </tr>
        </thead>

        <tbody>
        @foreach($users as $user)
            <tr>
                <td>
                    {{ $user->username }}
                </td>

                @foreach($ios as $io)
                    <td>
                        <select class="form-select form-select-sm"
                                name="permissions[{{ $user->id }}][{{ $io->id }}]">

                            @php
                                $current = $user->devicePermissions
                                    ->firstWhere('device_id', $device->id)
                                    ?->ioPermissions
                                    ?->firstWhere('device_io_id', $io->id)
                                    ?->permission;

                                // normalize na string ať je to cokoliv
                                $currentValue = $current instanceof \BackedEnum
                                    ? $current->value
                                    : $current;
                            @endphp

                            <option value="" @selected($currentValue === null)> — </option>

                        @foreach(\App\Enums\Permission::cases() as $perm)
                                <option value="{{ $perm->value }}"
                                    @selected($currentValue === $perm->value)>
                                    {{ $perm->value }}
                                </option>
                            @endforeach

                        </select>
                    </td>
                @endforeach

            </tr>
        @endforeach
        </tbody>
    </table>

    <button class="btn btn-success mt-3">
        Save permissions
    </button>
</form>
@endsection
