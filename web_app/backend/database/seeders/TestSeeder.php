<?php

namespace Database\Seeders;

use App\Models\Balance;
use App\Models\Farming;
use App\Models\Friend;
use App\Models\Login;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestSeeder extends Seeder
{
    public function run(): void
    {
        User::factory(1)
            ->create()
            ->each(function (User $user) {
                Friend::factory(10)->create(['inviter_id' => $user->id])
                    ->each(function (Friend $friend) {
                        Balance::factory(1)->create(['user_id' => $friend->user_id]);
                        Farming::factory(1)->create(['user_id' => $friend->user_id]);
                        Login::factory(1)->create(['user_id' => $friend->user_id]);
                    });
            });

        Task::factory(15)->create();
    }
}
