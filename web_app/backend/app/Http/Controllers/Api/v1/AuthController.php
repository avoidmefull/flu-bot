<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\AuthRequest;
use App\Services\AuthService;
use App\Services\StoreService;

class AuthController extends Controller
{
    public function login(AuthRequest $request, AuthService $authService, StoreService $storeService)
    {
        $initData = $request->input('init_data');

        $telegramData = $authService->getTelegramData($initData);

        if ($telegramData) {

            $user = $authService->getUserFromTelegramData($telegramData);

            $storeService->storeUserAvatar($user);

            $user->tokens()->delete();

            $token = $user->createToken('access-token')->plainTextToken;

            return response()->json([
                'status' => true,
                'user' => $user,
                'token' => $token
            ], 200);
        }

        return response()->json([
            'status' => false,
            'message' => 'Telegram unauthorized'
        ], 401);
    }
}
