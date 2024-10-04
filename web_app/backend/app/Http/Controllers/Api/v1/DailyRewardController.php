<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApiRequest;
use App\Services\DailyRewardService;

class DailyRewardController extends Controller
{
    public function index(ApiRequest $request, DailyRewardService $dailyRewardService)
    {
        $user = $request->user();

        return $dailyRewardService->indexResponse($user);
    }
}
