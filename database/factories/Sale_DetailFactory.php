<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Sale_Detail;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SalesDetail>
 */
class Sale_DetailFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $qty = $this->faker->numberBetween(1, 10);

        // Use a random price.
        // For a more robust factory, you could get the price
        // from the Product model.
        $price = $this->faker->randomFloat(2, 5, 200);

        return [
            'sales_id' => Sale::inRandomOrder()->first()->id, // Creates a parent sale if not provided
            'product_id' => Product::inRandomOrder()->first()->id, // Creates a product if not provided
            'qty' => $qty,
            'price' => $price,
            'total_price' => $qty * $price, // Automatically calculate total
        ];
    }
}
