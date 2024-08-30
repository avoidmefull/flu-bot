<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApiRequest;
use App\Services\UserService;

class UserController extends Controller
{
    public function index(ApiRequest $request, UserService $userService)
    {
        $user = $request->user();

        return $userService->indexResponse($user);
    }

    public function balance(ApiRequest $request, UserService $userService)
    {
        $user = $request->user();

        return $userService->balanceResponse($user);
    }
}
