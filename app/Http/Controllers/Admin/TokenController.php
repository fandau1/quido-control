<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class TokenController
{
    public function index()
    {
        $tokens = PersonalAccessToken::query()
            ->where(function ($query) {
                $query->where('expires_at', '>', now())
                      ->orWhereNull('expires_at');
            })
            ->with('tokenable')
            ->orderBy('last_used_at', 'desc')
            ->paginate(50);

        return view('admin.tokens.index', compact('tokens'));
    }

    public function destroy(PersonalAccessToken $token)
    {
        $username = $token->tokenable?->username ?? 'Unknown';
        $token->delete();

        return redirect()->route('admin.tokens.index')
            ->with('success', "Token for user '{$username}' has been revoked.");
    }
}
