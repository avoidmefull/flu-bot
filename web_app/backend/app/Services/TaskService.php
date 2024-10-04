<?php

namespace App\Services;

use App\Models\Game;
use App\Models\Task;
use App\Models\User;
use App\Models\UserTask;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection as BaseCollection;

class TaskService
{

    protected BaseCollection $progressData;

    public function __construct()
    {
        $this->progressData = collect();
    }

    public function indexResponse(User $user): JsonResponse
    {
        $rawUserTasks = $this->getRawUserTasks($user);

        $userTasks = $rawUserTasks->filter(function (UserTask $userTask) use ($user) {
            return $this->buildUserTask($user, $userTask);
        })
            ->values();

        return response()->json([
            'status' => true,
            'tasks' => $userTasks
        ], 200);
    }

    public function startResponse(User $user, string $taskId): JsonResponse
    {
        $rawUserTasks = $this->getRawUserTasks($user);

        $userTask = $rawUserTasks->first(fn($rawUserTask) => $rawUserTask->id === $taskId);

        if ($userTask) {

            if ($this->buildUserTask($user, $userTask)) {

                if ($userTask->kind === Task::KIND_INITIAL) {

                    if ($userTask->status === Task::STATUS_NOT_STARTED) {

                        $userTask->status = Task::STATUS_STARTED;

                        $this->updateUserTaskStatus(
                            $user,
                            $userTask,
                            $userTask->type === Task::TYPE_SOCAIL_SUBSCRIPTION ? Task::STATUS_READY_FOR_CLAIM : $userTask->status
                        );

                        return response()->json([
                            'status' => true,
                            'task' => $userTask
                        ], 200);
                    }

                    return response()->json([
                        'status' => false,
                        'message' => 'Task is already started, ready or finished'
                    ], 400);
                }

                return response()->json([
                    'status' => false,
                    'message' => 'Only initial task can be started'
                ], 400);
            }
        }

        return response()->json([
            'status' => false,
            'message' => 'Task is not found'
        ], 400);
    }

    public function claimResponse(User $user, string $taskId): JsonResponse
    {
        $rawUserTasks = $this->getRawUserTasks($user);

        $userTask = $rawUserTasks->first(fn($rawUserTask) => $rawUserTask->id === $taskId);

        if ($userTask) {

            if ($this->buildUserTask($user, $userTask)) {

                if ($userTask->status === Task::STATUS_READY_FOR_CLAIM) {

                    $userTask->status = Task::STATUS_FINISHED;

                    $this->updateUserTaskStatus($user, $userTask, Task::STATUS_FINISHED);

                    (new BalanceService)->addEarnings($user, $userTask->reward);

                    return response()->json([
                        'status' => true,
                        'task' => $userTask
                    ], 200);
                }

                return response()->json([
                    'status' => false,
                    'message' => 'Task can not be claimed'
                ], 400);
            }
        }

        return response()->json([
            'status' => false,
            'message' => 'Task is not found'
        ], 400);
    }

    public function getRawUserTasks(User $user): Collection
    {
        return UserTask::rightJoin('tasks', function (JoinClause $join) use ($user) {
            $join->on('tasks.id', '=', 'user_tasks.task_id')->where('user_tasks.user_id', $user->id);
        })
            ->select(['tasks.*', 'user_tasks.status'])
            ->orderBy('tasks.type')
            ->orderBy('tasks.id')
            ->get();
    }

    /**
     * Get user progress value for progressTarget() to avoid repeated queries
     */
    public function getUserProgress(User $user, string $subject): int|float|null
    {

        $userProgressData = $this->progressData->getOrPut($user->id, collect());

        if ($subject === 'earnings') {
            return
                $userProgressData->has('earnings')
                ? (float) $userProgressData->get('earnings')
                : (float) $userProgressData->put('earnings', $user->balance()->first()->amount)->last();
        }

        if ($subject === 'earnings.farming') {
            return
                $userProgressData->has('earnings.farming')
                ? (float) $userProgressData->get('earnings.farming')
                : (float) $userProgressData->put('earnings.farming', $user->farming()->first()->total_earnings)->last();
        }

        if ($subject === 'earnings.game') {
            return
                $userProgressData->has('earnings.game')
                ? (float) $userProgressData->get('earnings.game')
                : (float) $userProgressData->put(
                    'earnings.game',
                    $user->games()
                        ->where('status', Game::STATUS_FINISHED)
                        ->sum('score')
                )->last();
        }

        if ($subject === 'games') {
            return
                $userProgressData->has('games')
                ? (int) $userProgressData->get('games')
                : (int) $userProgressData->put(
                    'games',
                    $user->games()
                        ->where('status', Game::STATUS_FINISHED)
                        ->count()
                )->last();
        }

        if ($subject === 'games.score') {
            return
                $userProgressData->has('games.score')
                ? (int) $userProgressData->get('games.score')
                : (int) $userProgressData->put(
                    'games.score',
                    $user->games()
                        ->where('status', Game::STATUS_FINISHED)
                        ->max('score')
                )->last();
        }

        if ($subject === 'invitations') {
            return
                $userProgressData->has('invitations')
                ? (int) $userProgressData->get('invitations')
                : (int) $userProgressData->put('invitations', $user->friends()->count())->last();
        }

        return null;
    }

    public function buildUserTask(User $user, UserTask $userTask): bool
    {
        $specs = $userTask->specs;

        if (!$specs) {
            return false;
        }

        switch ($userTask->type) {

            case Task::TYPE_SOCAIL_SUBSCRIPTION:

                if ($url = $specs->get('url')) {

                    $attributeValue = [
                        'open_in_telegram' => (bool) $specs->get('open_in_telegram') ?? false,
                        'url' => $url
                    ];

                    $userTask->setAttribute('social_subscription', $attributeValue);

                    return true;
                }

                break;

            case Task::TYPE_PROGRESS_TARGET:

                if (($subject = $specs->get('subject')) && ($target = $specs->get('target')) !== null) {

                    if (is_string($subject) && is_numeric($target)) {

                        $attributeValue = $this->progressTarget($user, $userTask, $subject, $target);

                        if ($attributeValue) {

                            $userTask->setAttribute('progress_target', $attributeValue);

                            return true;
                        }
                    }
                }

                break;
        }

        return false;
    }

    public function progressTarget(User $user, UserTask $userTask, string $subject, int|float $target): ?array
    {
        $target = round($target, 3);

        $progress = $this->getUserProgress($user, $subject);

        if ($progress !== null) {

            if ($progress >= $target) {

                $progress = $target;

                if ($userTask->status !== Task::STATUS_FINISHED) {
                    $userTask->status = Task::STATUS_READY_FOR_CLAIM;
                }
            } else {
                $userTask->status = Task::STATUS_STARTED;
            }

            return [
                'target' => $target,
                'progress' => $progress
            ];
        }

        return null;
    }

    public function updateUserTaskStatus(User $user, UserTask $userTask, string $status): void
    {
        UserTask::updateOrCreate(
            ['user_id' => $user->id, 'task_id' => $userTask->id],
            ['status' => $status]
        );
    }
}
