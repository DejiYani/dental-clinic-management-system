<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Treatment>
 */
class TreatmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Cosmetic', 'Endodontic', 'Orthodontic', 'Preventive', 'Restorative'];
        $units = ['Package', 'Per session', 'Per extraction', 'Per tooth'];
        $statuses = ['Available', 'Unavailable'];

        return [
            'name' => $this->faker->unique()->randomElement([
                'Wisdom Tooth Extraction',
                'Dental Cleaning',
                'Root Canal Treatment',
                'Teeth Whitening',
                'Dental Filling',
                'Braces Installation',
                'Tooth Extraction',
                'Veneer Application',
                'Dental Crown',
                'Oral Prophylaxis',
            ]),
            'description' => $this->faker->sentence(10),
            'category' => $this->faker->randomElement($categories),
            'price' => $this->faker->numberBetween(1000, 10000),
            'unit' => $this->faker->randomElement($units),
            'status' => $this->faker->randomElement($statuses),
        ];
    }
}
