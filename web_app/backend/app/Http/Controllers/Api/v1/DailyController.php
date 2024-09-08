<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApiRequest;
use App\Services\DailyService;

class DailyController extends Controller
{
    public function index(ApiRequest $request, DailyService $dailyService)
    {
        $user = $request->user();

        return $dailyService->indexResponse($user);
    }
}
