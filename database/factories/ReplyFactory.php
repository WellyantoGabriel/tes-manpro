<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Reply>
 */
class ReplyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "reply_content" => $this->faker->paragraph(),
            "user_id" => \App\Models\User::inRandomOrder()->first()->id,
            "feedback_id" => \App\Models\Feedback::inRandomOrder()->first()->id,
        ];
    }
}
