<?php

namespace Database\Factories;

use App\Models\Receipt;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReceiptFactory extends Factory
{
    protected $model = Receipt::class;

    public function definition()
    {
        return [
            'user_id' => 1,
            'vendor' => $this->faker->company,
            'date' => $this->faker->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
            'currency' => 'USD',
            'total_amount' => $this->faker->randomFloat(2, 1, 1000),
            'tax_amount' => $this->faker->randomFloat(2, 0, 50),
            'notes' => $this->faker->sentence,
            'category' => $this->faker->randomElement(['groceries', 'transport', 'utilities', 'others']),
        ];
    }
}
