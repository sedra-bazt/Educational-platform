<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\Course;
use App\Models\User;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Enrollment>
 */
class EnrollmentFactory extends Factory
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

            "status"=>$this->faker->randomElement(
                ['active', 'inactive', 'completed']
           ),

           "course_id"=>Course::factory(),

           "enrolled_at"=>$this->faker->dateTimeBetween('-1 month','now')->format('Y-m-d'),

        ];
    }
}
