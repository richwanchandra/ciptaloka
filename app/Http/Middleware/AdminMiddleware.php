<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            return redirect()->route('admin.login');
        }

        $user = auth()->user();

        if (! in_array($user->role, ['super_admin', 'admin', 'staff'])) {
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}
