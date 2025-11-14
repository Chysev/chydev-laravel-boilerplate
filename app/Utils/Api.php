<?php

namespace App\Utils;

use Illuminate\Http\JsonResponse;

class Api
{

    public static function error($ex, $data = [], $errCode = 403): JsonResponse
    {
        return response()->json([
            'status' => false,
            'message' => $ex,
            'data' => $data,
        ], $errCode);
    }

    public static function success($msg, $data = [], $errCode = 200): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => $msg,
            'data' => $data,
        ], $errCode);
    }
}
