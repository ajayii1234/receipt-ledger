<?php

namespace Database\Factories;

use App\Models\Stock;
use Illuminate\Database\Eloquent\Factories\Factory;

class StockFactory extends Factory
{
    protected $model = Stock::class;

    public function definition()
    {
        return [
            'user_id' => null,
            'symbol' => strtoupper($this->faker->bothify('???')),
            'name' => $this->faker->company,
            'price' => $this->faker->randomFloat(6, 0.01, 1000),
            'precision' => 2,
            'last_updated_at' => now(),
        ];
    }
}
