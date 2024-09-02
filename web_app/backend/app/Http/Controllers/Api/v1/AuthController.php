<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\AuthRequest;
use App\Services\AuthService;

class AuthController extends Controller
{
    public function login(AuthRequest $request, AuthService $authService)
    {
        $initData = $request->input('init_data');

        return $authService->loginResponse($initData);
    }
}
