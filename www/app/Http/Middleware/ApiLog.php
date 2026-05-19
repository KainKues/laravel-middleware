<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class AdminApiAccessLog
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        Log::channel('api_access')->info('Admin API access', [
            'email' => $user?->email ?? 'guest',
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'ip' => $request->ip(),
            'time' => now()->toDateTimeString(),
        ]);

        return $next($request);
    }
}