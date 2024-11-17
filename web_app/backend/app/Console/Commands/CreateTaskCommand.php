<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

use function Laravel\Prompts\confirm;
use function Laravel\Prompts\select;
use function Laravel\Prompts\text;

class CreateTaskCommand extends Command
{
    protected $signature = 'task:create';

    protected $description = 'Create a new task';

    protected $iconUuids = [
        'currency' => '986b8483-693b-43cf-874b-02e253335b7c',
        'discord' => '6189ad46-e1fe-400a-a89f-5f178de40e60',
        'facebook' => '566311ef-1a03-42f6-aeb2-a30fee6066f9',
        'flappy' => 'ceade1a9-8600-49e7-a389-b83af2bb2a34',
        'flappy_cup' => '6071c8b8-292e-481e-a879-ddaffa8a40a0',
        'flappy_currency' => '0a50bc69-15dc-411c-b82a-3ec0f38cfb8c',
        'inst' => '1a9e15f8-42ba-4349-b482-fde79ef34af3',
        'invitation' => '69325ee3-8b11-4fa0-82bd-f3dac4895def',
        'telegram' => '46f1776e-8f64-4bac-99bf-60849a40dee7',
        'x' => '95b87904-3ce3-41ae-b72d-52f4759c5faf',
        'youtube' => '889deff1-01ee-41ce-93cc-48d25bbfd7ba'
    ];

    protected function getTaskData(): array
    {
        return [
            'kind' => $kind = select(
                label: 'Kind',
                options: [
                    Task::KIND_INITIAL,
                    Task::KIND_ONGOING
                ]
            ),

            'type' => $type = select(
                label: 'Type',
                options: match (true) {
                    $kind === Task::KIND_INITIAL => [Task::TYPE_SOCIAL_SUBSCRIPTION],
                    $kind === Task::KIND_ONGOING => [Task::TYPE_PROGRESS_TARGET]
                }
            ),

            'title' => text(
                label: 'Title',
                required: true,
                validate: ['max:255']
            ),

            'description' => text(
                label: 'Description',
                validate: ['max:65535']
            ) ?: null,

            'reward' => round((float) text(
                label: 'Reward',
                required: true,
                validate: ['numeric', 'min:0', 'max:999999999999']
            ), 3),

            'specs' => match (true) {
                $type === Task::TYPE_SOCIAL_SUBSCRIPTION => [
                    'url' => text(
                        label: 'Social URL',
                        required: true
                    ),
                    'open_in_telegram' => confirm(
                        label: 'Should the URL be opened in telegram?'
                    )
                ],
                $type === Task::TYPE_PROGRESS_TARGET => [
                    'subject' => match (select(
                        label: 'Progress subject',
                        options: [
                            'Total points',
                            'Total farming points',
                            'Total game points',
                            'Amount of games',
                            'Max game score',
                            'Amount of friends'
                        ]
                    )) {
                            'Total points' => 'earnings',
                            'Total farming points' => 'earnings.farming',
                            'Total game points' => 'earnings.game',
                            'Amount of games' => 'games',
                            'Max game score' => 'games.score',
                            'Amount of friends' => 'invitations'
                        },
                    'target' => round((float) text(
                        label: 'Progress target',
                        required: true,
                        validate: ['numeric', 'min:0', 'max:999999999']
                    ), 3)
                ]
            },

            'icon' => $this->iconUuids[select(
                label: 'Icon',
                options: array_keys($this->iconUuids)
            )],

            'hidden' => confirm(
                label: 'Should task be hidden?',
                default: false
            )
        ];
    }

    public function handle(): int
    {
        $this->options = $this->options();

        $taskData = $this->getTaskData();

        foreach ($taskData as $key => $value) {

            $value = match (true) {
                $value === null => 'NULL',
                $value === true => 'True',
                $value === false => 'False',
                is_array($value) => json_encode($value, JSON_NUMERIC_CHECK),
                default => $value
            };

            $this->line(chr(9) . $key . ' => ' . $value);
        }

        $this->newLine();

        if (
            confirm(
                label: 'Are you sure you want to create a task?',
                default: false
            )
        ) {

            $task = Task::create($taskData);

            $this->components->info('Task «' . $task->title . '» is created successfully!');

            return static::SUCCESS;
        }

        $this->components->info('You canceled the task creation!');

        return static::FAILURE;
    }
}
