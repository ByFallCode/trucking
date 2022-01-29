<?php

namespace Database\Factories;

use App\Models\Load;
use Illuminate\Database\Eloquent\Factories\Factory;

class LoadFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Load::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'loadNumber' => $this->faker->word,
        'shipper_id' => $this->faker->word,
        'driver_id' => $this->faker->word,
        'truck_id' => $this->faker->word,
        'carrier_id' => $this->faker->word,
        'pickFrom_id' => $this->faker->word,
        'PF_timeIn' => $this->faker->word,
        'PF_timeOut' => $this->faker->word,
        'PF_pickDate' => $this->faker->word,
        'destination_id' => $this->faker->word,
        'D_timeIn' => $this->faker->word,
        'D_timeOut' => $this->faker->word,
        'D_dropDate' => $this->faker->word,
        'rate' => $this->faker->randomDigitNotNull,
        'miles' => $this->faker->randomDigitNotNull,
        'paid' => $this->faker->word,
        'notes' => $this->faker->text,
        'rateConfirmation' => $this->faker->word,
        'buildOfLoading' => $this->faker->word,
        'invoice' => $this->faker->word,
        'user_created' => $this->faker->word,
        'user_modified' => $this->faker->word,
        'created_at' => $this->faker->date('Y-m-d H:i:s'),
        'updated_at' => $this->faker->date('Y-m-d H:i:s'),
        'deleted_at' => $this->faker->date('Y-m-d H:i:s')
        ];
    }
}
