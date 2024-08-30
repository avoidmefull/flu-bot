<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\JsonResponse;

class UserService
{
    public static function indexResponse(User $user): JsonResponse
    {
        $body = [
            'status' => true,
            'user' => $user
        ];

        return response()->json($body, 200);
    }

    public static function balanceResponse(User $user): JsonResponse
    {
        $body = [
            'status' => true,
            'balance' => $user->balance()->first()->amount,
            'tickets' => $user->game()->first()->tickets,
            'timestamp' => now()->timestamp
        ];

        $farming = $user->farming()->first();

        if ($farming->start_time) {
            $body['farming'] = $farming;
        }

        return response()->json($body, 200);
    }
}
