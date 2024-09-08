<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class DailyService
{
    public function indexResponse(User $user): JsonResponse
    {
        $activity = $user->activity()->first();

        $today = today();

        if ($activity->last_joined_at && $activity->last_joined_at >= $today->timestamp) {
            return response()->json([
                'status' => false,
                'message' => 'Daily reward is not found'
            ], 404);
        }

        if ($activity->last_joined_at) {

            $activity->days++;

            if ($activity->last_joined_at >= $today->copy()->subDay()->timestamp) {
                $activity->days_in_row++;
            } else {
                $activity->days_in_row = 1;
            }
        }

        $activity->last_joined_at = now();
        $activity->save();

        $reward = Activity::DAILY_REWARDS[$activity->days_in_row > 7 ? 7 : $activity->days_in_row];

        $user->balance()->incrementEach([
            'amount' => $reward['points'],
            'game_tickets' => $reward['tickets']
        ]);

        return response()->json([
            'status' => true,
            'days_in_row' => $activity->days_in_row,
            'reward' => $reward
        ], 200);
    }
}
