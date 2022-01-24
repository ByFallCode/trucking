<?php

namespace Database\Factories;

use App\Models\Shipper;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShipperFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Shipper::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'customerName' => $this->faker->word,
        'adresse' => $this->faker->word,
        'city' => $this->faker->word,
        'zip' => $this->faker->word,
        'state' => $this->faker->word,
        'country' => $this->faker->word,
        'telephone' => $this->faker->word,
        'email' => $this->faker->word,
        'mc' => $this->faker->word,
        'notes' => $this->faker->text,
        'user_created' => $this->faker->word,
        'user_modified' => $this->faker->word,
        'created_at' => $this->faker->date('Y-m-d H:i:s'),
        'updated_at' => $this->faker->date('Y-m-d H:i:s'),
        'deleted_at' => $this->faker->date('Y-m-d H:i:s')
        ];
    }
}
