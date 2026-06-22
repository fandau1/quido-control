@extends('layouts.admin')

@section('content')
<h2>Edit User</h2>
<form action="{{ route('admin.users.update', $user) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" class="form-control" value="{{ $user->username }}" required>
    </div>
    <div class="mb-3">
        <label>Password (leave blank to keep current)</label>
        <input type="password" name="password" class="form-control">
    </div>
    <div class="mb-3">
        <label>Role</label>
        <select name="role" class="form-control" required>
            <option value="user" {{ ($user->role->value ?? $user->role) === 'user' ? 'selected' : '' }}>User</option>
            <option value="admin" {{ ($user->role->value ?? $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
        </select>
    </div>
    <button class="btn btn-success" type="submit">Update</button>
</form>
@endsection
