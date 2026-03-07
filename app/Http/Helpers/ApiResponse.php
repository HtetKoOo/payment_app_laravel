<?php

namespace App\Http\Helpers;

trait ApiResponse
{
    protected function success($data = null, $message = 'Success', $status = 200)
    {
        return response()->json([
            'success'=> true,
            'status' => $status,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    protected function error($message = 'Bad Request', $status = 400)
    {
        return response()->json([
            'success'=> false,
            'message' => $message,
            'status' => $status,
        ], $status);
    }
}
