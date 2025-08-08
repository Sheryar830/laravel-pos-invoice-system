<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = $request->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $map = ['admin' => 1, 'user' => 2];

        $want = is_numeric($role) ? (int)$role : ($map[$role] ?? null);
        $is   = (int)$user->role;

        if ($want === null) {
            return abort(500, 'Unknown role middleware parameter.');
        }

        // ✅ If role matches, continue.
        if ($is === $want) {
            return $next($request);
        }

        // ✅ If role doesn't match, send them to their own dashboard.
        return redirect()->to($is === 1 ? route('dashboard') : route('user.dashboard'));
    }
}
