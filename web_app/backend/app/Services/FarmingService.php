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

        $farming->update([
            'count' => $farming->count + 1,
            'start_time' => $now,
            'end_time' => $now->copy()->addSeconds($farming->duration)
        ]);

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

        $balance = $farming->balance;

        $farming->update([
            'total_earnings' => $farming->total_earnings + $balance,
            'start_time' => null,
            'end_time' => null
        ]);

        (new BalanceService)->addBalance($user, $balance);

        return response()->json([
            'status' => true,
            'balance' => $balance
        ], 200);
    }
}
