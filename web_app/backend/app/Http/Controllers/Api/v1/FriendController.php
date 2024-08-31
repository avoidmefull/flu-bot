<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\PaginationFriendRequest;
use App\Http\Requests\ApiRequest;
use App\Services\FriendService;

class FriendController extends Controller
{
    public function index(PaginationFriendRequest $request, FriendService $friendService)
    {
        $user = $request->user();

        $pageSize = (int) $request->input('page_size', 50);

        if ($pageSize < 10) {
            $pageSize = 10;
        }

        if ($pageSize > 100) {
            $pageSize = 100;
        }

        $cursor = $request->input('page');

        return $friendService->indexResponse($user, $pageSize, $cursor);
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
