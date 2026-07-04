@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Active Tokens</h2>
</div>

@if($tokens->count() === 0)
    <div class="alert alert-info">No active tokens found.</div>
@else
<div class="table-responsive">
    <table class="table table-bordered table-sm">
        <thead>
            <tr>
                <th>User</th>
                <th>Token Name</th>
                <th>Created</th>
                <th>Last Used</th>
                <th>Expires</th>
                <th>IP Address</th>
                <th>Device / Browser</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tokens as $token)
            <tr>
                <td>
                    <strong>{{ $token->tokenable?->username ?? '—' }}</strong>
                </td>
                <td>{{ $token->name }}</td>
                <td>{{ $token->created_at->format('Y-m-d H:i:s') }}</td>
                <td>
                    @if($token->last_used_at)
                        <span title="{{ $token->last_used_at->format('Y-m-d H:i:s') }}">
                            {{ $token->last_used_at->diffForHumans() }}
                        </span>
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td>
                    @if($token->expires_at)
                        <span class="badge bg-{{ $token->expires_at->isPast() ? 'danger' : 'success' }}">
                            {{ $token->expires_at->format('Y-m-d H:i:s') }}
                        </span>
                    @else
                        <span class="text-muted">Never</span>
                    @endif
                </td>
                <td>
                    <code>{{ $token->ip_address ?? '—' }}</code>
                </td>
                <td>
                    <small>{{ $token->user_agent ? Str::limit($token->user_agent, 50) : '—' }}</small>
                </td>
                <td>
                    <form action="{{ route('admin.tokens.destroy', $token) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to revoke this token?')">Revoke</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {{ $tokens->links() }}
</div>
@endif

@endsection
