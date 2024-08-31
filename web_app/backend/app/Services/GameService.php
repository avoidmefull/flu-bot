<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\JsonResponse;

class GameService
{
    public function startResponse(User $user): JsonResponse
    {
        $game = $user->game()->first();

        if ($game->tickets < 1) {
            return response()->json([
                'status' => false,
                'message' => 'No tickets available'
            ], 400);
        }

        $now = now();

        $game->update([
            'count' => $game->count + 1,
            'tickets' => $game->tickets - 1,
            'start_time' => $now
        ]);

        return response()->json([
            'status' => true,
            'timestamp' => $now->timestamp
        ], 200);
    }

    public function claimResponse(User $user, float $score): JsonResponse
    {
        $game = $user->game()->first();

        if (!$game->start_time) {
            return response()->json([
                'status' => false,
                'message' => 'Game is not started'
            ], 400);
        }

        $game->update([
            'total_earnings' => $game->total_earnings + $score,
            'start_time' => null
        ]);

        (new BalanceService)->addBalance($user, $score);

        return response()->json([
            'status' => true
        ], 200);
    }
}
