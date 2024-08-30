<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\JsonResponse;

class FarmingService
{
    public static function startResponse(User $user): JsonResponse
    {

        $farming = $user->farming()->first();

        if ($farming->start_time) {
            return response()->json([
                'status' => false,
                'message' => 'Farming is already started'
            ], 400);
        }

        $now = now();

        $farming->update([
            'count' => $farming->count + 1,
            'start_time' => $now->timestamp,
            'end_time' => $now->addSeconds($farming->duration)->timestamp
        ]);

        return response()->json([
            'status' => true,
            'farming' => $farming
        ], 200);
    }

    public static function claimResponse(User $user): JsonResponse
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

        $farming->update([
            'total_earnings' => $farming->total_earnings + $farming->balance,
            'start_time' => null,
            'end_time' => null
        ]);

        BalanceService::addBalance($user, $farming->balance);

        return response()->json([
            'status' => true,
            'balance' => $farming->balance
        ], 200);
    }
}
