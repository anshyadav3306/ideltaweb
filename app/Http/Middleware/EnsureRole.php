<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        $role = $user->role instanceof \BackedEnum ? $user->role->value : $user->role;

        abort_unless(in_array($role, $roles, true), 403);

        return $next($request);
    }
}
