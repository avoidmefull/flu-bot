<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApiRequest;
use App\Services\TaskService;

class TaskController extends Controller
{

    public function index(ApiRequest $request, TaskService $taskService)
    {
        $user = $request->user();

        return $taskService->indexResponse($user);
    }

    public function start(string $taskId, ApiRequest $request, TaskService $taskService)
    {
        $user = $request->user();

        return $taskService->startResponse($user, $taskId);
    }

    public function claim(string $taskId, ApiRequest $request, TaskService $taskService)
    {
        $user = $request->user();

        return $taskService->claimResponse($user, $taskId);
    }
}
