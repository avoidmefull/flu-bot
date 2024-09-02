<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\JsonResponse;

class GameService
{
    public function startResponse(User $user): JsonResponse
    {
        $balance = $user->balance()->first();

        if ($balance->game_tickets < 1) {
            return response()->json([
                'status' => false,
                'message' => 'No tickets available'
            ], 400);
        }

        $user->balance()->update([
            'game_tickets' => $balance->game_tickets - 1
        ]);

        $game = $user->games()->create();

        return response()->json([
            'status' => true,
            'game' => [
                'id' => $game->id
            ]
        ], 200);
    }

    public function claimResponse(User $user, string $gameId, float $score): JsonResponse
    {
        $game = $user->games()->find($gameId);

        if (!$game) {
            return response()->json([
                'status' => false,
                'message' => 'Game not found'
            ], 400);
        }

        if ($game->score) {
            return response()->json([
                'status' => false,
                'message' => 'Game is already over'
            ], 400);
        }

        $game->score = $score;

        $user->games()->save($game);

        (new BalanceService)->addEarnings($user, $score);

        return response()->json([
            'status' => true,
            'earnings' => $game->score
        ], 200);
    }
}
