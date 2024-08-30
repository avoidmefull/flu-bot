<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApiRequest;
use App\Services\FarmingService;

class FarmingController extends Controller
{
    public function start(ApiRequest $request, FarmingService $farmingService)
    {
        $user = $request->user();

        return $farmingService->startResponse($user);
    }

    public function claim(ApiRequest $request, FarmingService $farmingService)
    {
        $user = $request->user();

        return $farmingService->claimResponse($user);
    }
}
