<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->route('admin.login');
        }

        $user = $request->user();
        abort_unless($user->is_admin || $user->role === 'admin', 403, 'Akses hanya untuk admin.');

        return $next($request);
    }
}
