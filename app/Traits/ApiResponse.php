<?php

namespace App\Traits;

trait ApiResponse
{
    protected function success($data, $code = 200)
    {
        return response()->json(['data' => $data], $code);
    }

    protected function error($message, $errors = [], $code = 400)
    {
        return response()->json([
            'message' => $message,
            'errors' => $errors,
        ], $code);
    }
}
