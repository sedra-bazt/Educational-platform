<?php

namespace Database\Factories;

use App\Models\Lesson;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class StudentLessonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "student_id"=>User::factory()->state([
                'role'=>"student"
            ]),
            "lesson_id"=>Lesson::factory(),
            "is_viewed"=>$this->faker->boolean(50),
        ];
    }
}
