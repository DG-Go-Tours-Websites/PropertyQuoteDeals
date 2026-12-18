<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAccess
{
    public function handle(Request $request, Closure $next, ?string $role = null)
    {
        $user = $request->user();
        if (! $user->is_active) {
            Auth::logout();

            return redirect()->route('login');
        }
        abort_if($role === 'admin' && ! $user->hasRole('admin'), 403);
        abort_if($role === 'editor' && ! $user->canEditContent(), 403);

        $response = $next($request);
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }
}
