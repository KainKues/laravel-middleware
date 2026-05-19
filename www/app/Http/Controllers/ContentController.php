<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class ContentController extends Controller
{
    public function dashboard(): JsonResponse
    {
        return response()->json([
            'message' => 'dashboard',
        ]);
    }

    public function video(): JsonResponse
    {
        return response()->json([
            'message' => 'premium video',
        ]);
    }
}