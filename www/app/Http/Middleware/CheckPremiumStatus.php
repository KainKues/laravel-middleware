<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPremiumStatus
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Проверяем, авторизован ли пользователь
        // 2. Проверяем поле в базе данных
        if ($request->user() && !$request->user()->is_premium) {
            return response()->json([
                'error' => 'Upgrade required',
                'message' => 'This content is for premium members only.'
            ], 403);
        }

        // Если всё ок, пропускаем запрос дальше к контроллеру
        return $next($request);
    }
}