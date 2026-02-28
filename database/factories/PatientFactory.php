<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Patient>
 */
class PatientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $fullName = fake()->name();

        return [
            'patient_name' => $fullName,
            'gender' => $this->faker->randomElement(['Male', 'Female']),
            'age' => $this->faker->numberBetween(18, 80),
            'phone_no' => '09' . $this->faker->numerify('#########'),
            'email' => strtolower(str_replace(' ', '.', $fullName)) . '@gmail.com',
            'address' => $this->faker->address(),
            'status' => $this->faker->randomElement(['Active', 'Archived']),
            'registered_by' => 'Richard Sombrio'
        ];
    }
}
