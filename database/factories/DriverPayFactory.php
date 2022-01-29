<?php

namespace Database\Factories;

use App\Models\DriverPay;
use Illuminate\Database\Eloquent\Factories\Factory;

class DriverPayFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = DriverPay::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'load_id' => $this->faker->word,
        'paymentMethod' => $this->faker->word,
        'amount' => $this->faker->word,
        'trailerPay' => $this->faker->randomDigitNotNull,
        'fuel' => $this->faker->randomDigitNotNull,
        'advance' => $this->faker->randomDigitNotNull,
        'user_created' => $this->faker->word,
        'user_modified' => $this->faker->word,
        'created_at' => $this->faker->date('Y-m-d H:i:s'),
        'updated_at' => $this->faker->date('Y-m-d H:i:s'),
        'deleted_at' => $this->faker->date('Y-m-d H:i:s')
        ];
    }
}
