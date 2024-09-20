<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $tasks = [
            [
                'kind' => 'INITIAL',
                'type' => 'SOCIAL_SUBSCRIPTION',
                'icon' => 'telegram',
                'title' => 'Follow Flu',
                'specs' => [
                    'url' => 'https://t.me/flucrypto',
                    'open_in_telegram' => true
                ],
                'reward' => 100,
            ],
            [
                'kind' => 'INITIAL',
                'type' => 'SOCIAL_SUBSCRIPTION',
                'icon' => 'youtube',
                'title' => 'Follow Flu on YouTube',
                'specs' => [
                    'url' => 'https://www.youtube.com/@flucryptobot'
                ],
                'reward' => 100,
            ],
            [
                'kind' => 'INITIAL',
                'type' => 'SOCIAL_SUBSCRIPTION',
                'icon' => 'x',
                'title' => 'Follow Flu on X',
                'specs' => [
                    'url' => 'https://x.com/flucryptobot'
                ],
                'reward' => 100,
            ],
            [
                'kind' => 'INITIAL',
                'type' => 'SOCIAL_SUBSCRIPTION',
                'icon' => 'telegram',
                'title' => 'Boost Flu',
                'specs' => [
                    'url' => 'https://t.me/flucrypto?boost',
                    'open_in_telegram' => true
                ],
                'reward' => 500,
            ],
            [
                'kind' => 'ONGOING',
                'type' => 'PROGRESS_TARGET',
                'icon' => 'invitation',
                'title' => 'Invite 1 friend',
                'specs' => [
                    'subject' => 'invitations',
                    'target' => 1
                ],
                'reward' => 50,
            ],
            [
                'kind' => 'ONGOING',
                'type' => 'PROGRESS_TARGET',
                'icon' => 'invitation',
                'title' => 'Invite 10 friends',
                'specs' => [
                    'subject' => 'invitations',
                    'target' => 10
                ],
                'reward' => 200,
            ],
            [
                'kind' => 'ONGOING',
                'type' => 'PROGRESS_TARGET',
                'icon' => 'invitation',
                'title' => 'Invite 25 friends',
                'specs' => [
                    'subject' => 'invitations',
                    'target' => 25
                ],
                'reward' => 1000,
            ],
            [
                'kind' => 'ONGOING',
                'type' => 'PROGRESS_TARGET',
                'icon' => 'invitation',
                'title' => 'Invite 50 friends',
                'specs' => [
                    'subject' => 'invitations',
                    'target' => 50
                ],
                'reward' => 3000,
            ],
            [
                'kind' => 'ONGOING',
                'type' => 'PROGRESS_TARGET',
                'icon' => 'invitation',
                'title' => 'Invite 100 friends',
                'specs' => [
                    'subject' => 'invitations',
                    'target' => 100
                ],
                'reward' => 10000,
            ],
            [
                'kind' => 'ONGOING',
                'type' => 'PROGRESS_TARGET',
                'icon' => 'currency',
                'title' => 'Farm 1000 Flu Points',
                'specs' => [
                    'subject' => 'earnings.farming',
                    'target' => 1000
                ],
                'reward' => 150,
            ],
            [
                'kind' => 'ONGOING',
                'type' => 'PROGRESS_TARGET',
                'icon' => 'currency',
                'title' => 'Farm 5000 Flu Points',
                'specs' => [
                    'subject' => 'earnings.farming',
                    'target' => 5000
                ],
                'reward' => 200,
            ],
            [
                'kind' => 'ONGOING',
                'type' => 'PROGRESS_TARGET',
                'icon' => 'currency',
                'title' => 'Farm 10000 Flu Points',
                'specs' => [
                    'subject' => 'earnings.farming',
                    'target' => 10000
                ],
                'reward' => 300,
            ],
            [
                'kind' => 'ONGOING',
                'type' => 'PROGRESS_TARGET',
                'icon' => 'currency',
                'title' => 'Farm 20000 Flu Points',
                'specs' => [
                    'subject' => 'earnings.farming',
                    'target' => 20000
                ],
                'reward' => 1250,
            ],
            [
                'kind' => 'ONGOING',
                'type' => 'PROGRESS_TARGET',
                'icon' => 'flappy',
                'title' => 'Play 5 Flappy Games',
                'specs' => [
                    'subject' => 'games',
                    'target' => 5
                ],
                'reward' => 70,
            ],
            [
                'kind' => 'ONGOING',
                'type' => 'PROGRESS_TARGET',
                'icon' => 'flappy',
                'title' => 'Play 25 Flappy Games',
                'specs' => [
                    'subject' => 'games',
                    'target' => 25
                ],
                'reward' => 210,
            ],
            [
                'kind' => 'ONGOING',
                'type' => 'PROGRESS_TARGET',
                'icon' => 'flappy',
                'title' => 'Play 100 Flappy Games',
                'specs' => [
                    'subject' => 'games',
                    'target' => 100
                ],
                'reward' => 1470,
            ],
            [
                'kind' => 'ONGOING',
                'type' => 'PROGRESS_TARGET',
                'icon' => 'flappy',
                'title' => 'Play 777 Flappy Games',
                'specs' => [
                    'subject' => 'games',
                    'target' => 777
                ],
                'reward' => 7777,
            ],
            [
                'kind' => 'ONGOING',
                'type' => 'PROGRESS_TARGET',
                'icon' => 'flappy_cup',
                'title' => 'Score 100 points in Flappy Game',
                'specs' => [
                    'subject' => 'games.score',
                    'target' => 100
                ],
                'reward' => 1000,
            ],
        ];

        foreach ($tasks as &$task) {
            $task['id'] = Str::orderedUuid();
            $task['icon'] = $this->iconName2Uuid($task['icon']);
            $task['specs'] = json_encode($task['specs']);
            $task['created_at'] = now();
            $task['updated_at'] = now();
        }

        DB::table('tasks')->insert($tasks);
    }

    protected function iconName2Uuid(string $iconName): ?string
    {
        $iconUuids = [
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

        return $iconUuids[$iconName] ?? null;
    }
}
