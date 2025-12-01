<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Feedback>
 */
class FeedbackFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'feedback_date' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'subject' => $this->faker->sentence(6),
            'category' => $this->faker->randomElement([
                'Bug Report',
                'Feature Request',
                'General Inquiry',
                'Complaint',
                'Compliment'
            ]),
            'details' => $this->faker->paragraph(3),
            'status' => $this->faker->randomElement(['baru', 'sedang diproses', 'selesai', 'batal']),
            'user_id' => User::factory(), // Assumes you have a UserFactory
        ];
    }
}
