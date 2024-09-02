<?php

namespace App\Services;

use App\Models\Farming;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class FarmingService
{
    public function startResponse(User $user): JsonResponse
    {
        $farming = $user->farming()->first();

        if ($farming->start_time) {
            return response()->json([
                'status' => false,
                'message' => 'Farming is already started'
            ], 400);
        }

        $now = now();

        $farming->count += 1;
        $farming->start_time = $now;
        $farming->end_time = $now->copy()->addSeconds($farming->duration);

        $user->farming()->save($farming);

        return response()->json([
            'status' => true,
            'farming' => $farming
        ], 200);
    }

    public function claimResponse(User $user): JsonResponse
    {
        $farming = $user->farming()->first();

        if (!$farming->start_time) {
            return response()->json([
                'status' => false,
                'message' => 'Farming is not started'
            ], 400);
        }

        if ($farming->end_time > now()->timestamp) {
            return response()->json([
                'status' => false,
                'message' => 'Farming is not over'
            ], 400);
        }

        $earnings = $farming->earnings;

        $farming->total_earnings += $earnings;
        $farming->start_time = null;
        $farming->end_time = null;

        $user->farming()->save($farming);

        (new BalanceService)->addEarnings($user, $earnings);

        return response()->json([
            'status' => true,
            'earnings' => $earnings
        ], 200);
    }
}
