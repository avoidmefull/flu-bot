<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApiRequest;
use App\Services\FriendService;

class FriendController extends Controller
{
    public function index(ApiRequest $request, FriendService $friendService)
    {
        $user = $request->user();

        return $friendService->indexResponse($user);
    }

    public function balance(ApiRequest $request, FriendService $friendService)
    {
        $user = $request->user();

        return $friendService->balanceResponse($user);
    }

    public function claim(ApiRequest $request, FriendService $friendService)
    {
        $user = $request->user();

        return $friendService->claimResponse($user);
    }
}
