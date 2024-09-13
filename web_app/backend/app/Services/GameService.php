<?php

namespace App\Services;

use App\Models\Game;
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

        $game = $user->games()->create([
            'score' => 0,
            'status' => Game::STATUS_STARTED
        ]);

        $user->games()->where('status', Game::STATUS_STARTED)->update([
            'status' => Game::STATUS_CANCELED
        ]);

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
                'message' => 'Game is not found'
            ], 400);
        }

        if ($game->status !== Game::STATUS_STARTED) {
            return response()->json([
                'status' => false,
                'message' => 'Game is already over'
            ], 400);
        }

        $now = now();

        if (
            $score > 225
            || $game->created_at + floor($score * 1.25) > $now->timestamp
        ) {

            $game->status = Game::STATUS_CANCELED;
            $game->save();

            return response()->json([
                'status' => false,
                'message' => 'Game is cancelled'
            ], 400);
        }

        $game->status = Game::STATUS_FINISHED;
        $game->score = $score;
        $game->save();

        (new BalanceService)->addEarnings($user, $score);

        return response()->json([
            'status' => true,
            'earnings' => $game->score
        ], 200);
    }
}
