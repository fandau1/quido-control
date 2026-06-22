@extends('layouts.admin')

@section('content')
<h2>Add Device</h2>
<form action="{{ route('admin.devices.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Namespace (URL prefix)</label>
        <input type="text" name="namespace" class="form-control" pattern="[a-zA-Z0-9\-_]+" title="Only alphanumeric characters, dashes, and underscores are allowed" required>
    </div>
    <div class="mb-3">
        <label>IP Address</label>
        <input type="text" name="ip" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Type</label>
        <select name="type" class="form-control" required>
            <option value="quido" selected>Quido</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Serial</label>
        <input type="text" name="serial" class="form-control">
    </div>
    <div class="mb-3">
        <label>Firmware</label>
        <input type="text" name="firmware" class="form-control">
    </div>
    <button class="btn btn-success" type="submit">Save</button>
</form>
@endsection
