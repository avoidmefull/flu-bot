<?php

namespace App\Services;

use App\Models\Login;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class DailyRewardService
{
    public function indexResponse(User $user): JsonResponse
    {
        $login = $user->login()->first();

        $today = today();

        if ($login->last_logged_at) {

            if ($login->last_logged_at >= $today->timestamp) {
                return response()->json([
                    'status' => false,
                    'message' => 'Daily reward is not found'
                ], 404);
            }

            $login->days++;

            if ($login->last_logged_at >= $today->copy()->subDay()->timestamp) {
                $login->days_in_row++;
            } else {
                $login->days_in_row = 1;
            }

        } else {
            $login->days = 1;
            $login->days_in_row = 1;
        }

        $login->last_logged_at = now();
        $login->save();

        $reward = Login::DAILY_REWARDS[$login->days_in_row > 7 ? 7 : $login->days_in_row];

        $user->balance()->incrementEach([
            'amount' => $reward['points'],
            'game_tickets' => $reward['tickets']
        ]);

        return response()->json([
            'status' => true,
            'days_in_row' => $login->days_in_row,
            'reward' => $reward
        ], 200);
    }
}
