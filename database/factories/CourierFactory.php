<?php

namespace Database\Factories;

use App\Models\Courier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Courier>
 */
class CourierFactory extends Factory
{
    protected $model = Courier::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => $this->faker->unique()->numerify('CR###'),
            'name' => $this->faker->name(),
            'phone' => $this->faker->phoneNumber(),
            'level' => $this->faker->numberBetween(1, 3),
            'courier_type' => 'internal',
            'status' => 'active',
            'availability_status' => 'available',
            'joined_at' => $this->faker->date(),
        ];
    }
}
