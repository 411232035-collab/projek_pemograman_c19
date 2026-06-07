<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isAdmin()) {
            return redirect()->route('user.dashboard')->withErrors([
                'email' => 'Akun user tidak bisa masuk ke halaman admin.',
            ]);
        }

        return $next($request);
    }
}
