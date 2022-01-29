<?php

namespace Database\Factories;

use App\Models\Lumper;
use Illuminate\Database\Eloquent\Factories\Factory;

class LumperFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Lumper::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'load_id' => $this->faker->word,
        'lumper' => $this->faker->randomDigitNotNull,
        'notes' => $this->faker->text,
        'user_created' => $this->faker->word,
        'user_modified' => $this->faker->word,
        'created_at' => $this->faker->date('Y-m-d H:i:s'),
        'updated_at' => $this->faker->date('Y-m-d H:i:s'),
        'deleted_at' => $this->faker->date('Y-m-d H:i:s')
        ];
    }
}
