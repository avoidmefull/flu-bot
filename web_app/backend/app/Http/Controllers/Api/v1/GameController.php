<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\ClaimGameRequest;
use App\Http\Requests\ApiRequest;
use App\Services\GameService;

class GameController extends Controller
{
    public function start(ApiRequest $request, GameService $gameService)
    {
        $user = $request->user();

        return $gameService->startResponse($user);
    }

    public function claim(ClaimGameRequest $request, GameService $gameService)
    {
        $user = $request->user();

        $gameId = $request->input('game_id');
        $score = round(abs((float) $request->input('score')), 3);

        return $gameService->claimResponse($user, $gameId, $score);
    }
}
