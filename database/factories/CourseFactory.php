<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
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
            "title"=>$this->faker->sentence(3),
            "descreption"=>$this->faker->paragraph(),
            "price"=>$this->faker->randomfloat(2,0,500),
            "level"=>$this->faker->randomElement(
                ['Beginner', 'Intermediate', 'Advanced']
                ),
                "status"=>$this->faker->randomElement(
                ['under review', 'published', 'suspended']
                ),
            "category_id"=>Category::factory(),
            "instructor_id"=>User::factory()->state([
                'role'=>"instructor"
            ]),
        ];
    }
}
