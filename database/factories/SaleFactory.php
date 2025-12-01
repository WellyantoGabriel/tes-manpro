<?php

namespace Database\Factories;

use App\Models\Sale;
use App\Models\Sale_Detail;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Sales>
 */
class SaleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = Sale::class;
    public function definition(): array
    {
        return [
            'sales_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'sales_total' => 0, // Placeholder, will be calculated in configure()
            // 'user_id' => User::inRandomOrder()->first()->id, // Assumes you have a UserFactory
            'user_id' => 1, // Creates a user if not provided
            'accumulated_points' => 0, // Placeholder, will be calculated
        ];
    }

    /**
     * Configure the model factory.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Sale $sale) {
            // 1. Create 1 to 5 related detail records for this sale
            $details = Sale_Detail::factory()
                ->count(random_int(1, 5))
                ->create([
                    'sales_id' => $sale->id // Link details to the sale
                ]);

            // 2. Calculate the total from the created details
            $total = $details->sum('total_price');

            // 3. Update the parent sale with the correct total and points
            $sale->update([
                'sales_total' => $total,
                'accumulated_points' => floor($total / 10) // Example: 1 point per $10
            ]);
        });
    }
}
