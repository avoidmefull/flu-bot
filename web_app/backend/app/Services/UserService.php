<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\JsonResponse;

class UserService
{
    public function indexResponse(User $user): JsonResponse
    {
        return response()->json([
            'status' => true,
            'user' => $user
        ], 200);
    }

    public function balanceResponse(User $user): JsonResponse
    {
        $bodyResponse = [
            'status' => true,
            'balance' => ($balance = $user->balance()->first())->amount,
            'tickets' => $balance->game_tickets,
            'timestamp' => now()->timestamp
        ];

        $farming = $user->farming()->first();

        if ($farming->start_time) {
            $bodyResponse['farming'] = $farming;
        }

        return response()->json($bodyResponse, 200);
    }
}
