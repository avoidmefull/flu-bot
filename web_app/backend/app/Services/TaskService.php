<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use App\Models\UserTask;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection as BaseCollection;

class TaskService
{

    public function indexResponse(User $user): JsonResponse
    {

        $rawUserTasks = $this->getRawUserTasks($user);

        $userComparisonData = $this->getUserComparisonData($user);

        $userTasks = $rawUserTasks->filter(function (UserTask $userTask) use ($userComparisonData) {
            return $this->buildUserTask($userTask, $userComparisonData);
        })
            ->values();

        return response()->json([
            'status' => true,
            'tasks' => $userTasks
        ], 200);
    }

    public function startResponse(User $user, string $task_id): JsonResponse
    {

        $rawUserTasks = $this->getRawUserTasks($user);

        $userTask = $rawUserTasks->filter(function (UserTask $userTask) use ($task_id) {
            if ($userTask->id === $task_id) {
                return true;
            }

            return false;
        })
            ->values();

        if ($userTask = $userTask->first()) {

            $userComparisonData = $this->getUserComparisonData($user);

            if ($this->buildUserTask($userTask, $userComparisonData)) {

                if ($userTask->kind === Task::KIND_INITIAL && $userTask->status === Task::STATUS_NOT_STARTED) {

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
                    'message' => 'Task can not be started'
                ], 400);
            }
        }

        return response()->json([
            'status' => false,
            'message' => 'Task not found'
        ], 400);
    }

    public function claimResponse(User $user, string $task_id): JsonResponse
    {

        $rawUserTasks = $this->getRawUserTasks($user);

        $userTask = $rawUserTasks->filter(function (UserTask $userTask) use ($task_id) {
            if ($userTask->id === $task_id) {
                return true;
            }

            return false;
        })
            ->values();

        if ($userTask = $userTask->first()) {

            $userComparisonData = $this->getUserComparisonData($user);

            if ($this->buildUserTask($userTask, $userComparisonData)) {

                if ($userTask->status === Task::STATUS_READY_FOR_CLAIM) {

                    $userTask->status = Task::STATUS_FINISHED;

                    $this->updateUserTaskStatus($user, $userTask, $userTask->status);

                    (new BalanceService)->addBalance($user, $userTask->reward);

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
            'message' => 'Task not found'
        ], 400);
    }

    public function getRawUserTasks(User $user): Collection
    {
        return UserTask::rightJoin('tasks', function (JoinClause $join) use ($user) {
            $join->on('tasks.id', '=', 'user_tasks.task_id')->where('user_tasks.user_id', $user->id);
        })
            ->select(['tasks.*', 'user_tasks.status'])
            ->get();
    }

    public function getUserComparisonData(User $user): BaseCollection
    {
        /**
         * Comparison data for progressTarget() to avoid queries reiteration
         */
        return new BaseCollection([
            'id' => $user->id,
            'comparisons' => new BaseCollection([
                'earnings' => $user->balance()->first()->amount,
                'earnings.farming' => $user->farming()->first()->total_earnings,
                'earnings.game' => ($game = $user->game()->first())->total_earnings,
                'games' => $game->count,
                'invitations' => $user->friends()->count()
            ])
        ]);
    }

    public function buildUserTask(UserTask $userTask, BaseCollection $userComparisonData): bool
    {

        $specs = $userTask->specs;

        if (!$specs) {
            return false;
        }

        switch ($userTask->type) {

            case Task::TYPE_SOCAIL_SUBSCRIPTION:

                if ($url = $specs->get('url')) {

                    $attributeValue = ['url' => $url];

                    $userTask->setAttribute('social_subscription', $attributeValue);

                    return true;
                }

                break;

            case Task::TYPE_PROGRESS_TARGET:

                if (($subject = $specs->get('subject')) && ($target = $specs->get('target')) !== null) {

                    if (is_string($subject) && is_numeric($target)) {

                        $attributeValue = $this->progressTarget($userTask, $userComparisonData, $subject, round($target, 3));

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

    public function progressTarget(UserTask $userTask, BaseCollection $userComparisonData, string $subject, int|float $target): ?array
    {

        $user_id = $userComparisonData->get('id');

        $comparisons = $userComparisonData->get('comparisons');

        if (($progress = $comparisons->get($subject)) !== null) {

            if ($progress >= $target) {

                $progress = $target;

                $userTask->updateOrCreate(
                    ['user_id' => $user_id, 'task_id' => $userTask->id],
                    ['status' => Task::STATUS_READY_FOR_CLAIM]
                );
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
        $userTask->updateOrCreate(
            ['user_id' => $user->id, 'task_id' => $userTask->id],
            ['status' => $status]
        );
    }
}
