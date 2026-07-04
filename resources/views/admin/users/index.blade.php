@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Users</h2>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">Add User</a>
</div>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Role</th>
            <th>Last login</th>
            <th>Token count</th>
            <th>Last token use</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->username }}</td>
            <td>{{ $user->role->value ?? $user->role }}</td>
            <td>{{ $user->last_login_at?->format('Y-m-d H:i:s') ?? '—' }}</td>
            <td>{{ $user->tokens_count ?? 0 }}</td>
            <td>{{ $user->latest_token_used_at?->format('Y-m-d H:i:s') ?? '—' }}</td>
            <td>
                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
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
