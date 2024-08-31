<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => $type = fake()->randomElement(['SOCIAL_SUBSCRIPTION', 'PROGRESS_TARGET']),
            'kind' => match (true) {
                $type === 'SOCIAL_SUBSCRIPTION' => 'INITIAL',
                $type === 'PROGRESS_TARGET' => 'ONGOING',
                default => 'INITIAL'
            },
            'icon' => Str::uuid(),
            'title' => fake()->sentence(),
            'reward' => rand(50, 1000),
            'specs' => match (true) {
                $type === 'SOCIAL_SUBSCRIPTION' => json_encode(['url' => 'https://youtube.com']),
                $type === 'PROGRESS_TARGET' => json_encode(
                    fake()->randomElement([
                        ['subject' => 'earnings', 'target' => rand(1, 100000)],
                        ['subject' => 'earnings.farming', 'target' => rand(1, 1000)],
                        ['subject' => 'earnings.game', 'target' => rand(1, 10000)],
                        ['subject' => 'games', 'target' => rand(1, 100)],
                        ['subject' => 'invitations', 'target' => rand(1, 100)]
                    ])
                ),
                default => '[]'
            }
        ];
    }
}
