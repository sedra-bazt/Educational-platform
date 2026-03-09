<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Assignment>
 */
class AssignmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
             "title"=>$this->faker->sentence(3),
             "description" => $this->faker->paragraph(),
             "due_date"=>$this->faker->dateTimeBetween('now','+1 month'),
            "course_id"=>Course::factory(),
        ];
    }
}
