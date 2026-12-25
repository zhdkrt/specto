<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RestrictAdminToPanel
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isAdmin() || $request->routeIs('admin.*', 'logout')) {
            return $next($request);
        }

        if ($request->isMethod('GET') && ! $request->expectsJson()) {
            return redirect()->route('admin.dashboard');
        }

        abort(403, 'Администратору доступны только функции административной панели.');
    }
}
