<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlackList
{
    // 2. Проверяем поле в базе данных
    if ($request->user() && $request->user()->is_banned) {
        return response()->json([
            'message' => 'Access denied'
        ], 403);
    }
    return $next($request);
}
