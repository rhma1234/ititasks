<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
         return [
            'name' => $this->faker->words(3, true),
            'grade' => $this->faker->randomElement(['A','B','C','D']),
            'description' => $this->faker->paragraph(),
            'image' => $this->faker->imageUrl(640,480,'education',true),
        ];
    }
}
