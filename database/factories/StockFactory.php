<?php

namespace Database\Factories;

use App\Models\Stock;
use Illuminate\Database\Eloquent\Factories\Factory;

class StockFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Stock::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'loadType' => $this->faker->word,
        'loadNumber' => $this->faker->word,
        'driver_id' => $this->faker->word,
        'shipper_id' => $this->faker->word,
        'timeIn' => $this->faker->word,
        'pickFrom_id' => $this->faker->word,
        'destination_id' => $this->faker->word,
        'pickDate' => $this->faker->word,
        'state' => $this->faker->word,
        'user_created' => $this->faker->word,
        'user_modified' => $this->faker->word,
        'created_at' => $this->faker->date('Y-m-d H:i:s'),
        'updated_at' => $this->faker->date('Y-m-d H:i:s'),
        'deleted_at' => $this->faker->date('Y-m-d H:i:s')
        ];
    }
}
