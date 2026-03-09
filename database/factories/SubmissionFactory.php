<?php

namespace Database\Factories;

use App\Models\Assignment;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Submission>
 */
class SubmissionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "file"=>$this->faker->filePath(),
            "grade"=>$this->faker->numberBetween(50,100),
            "feedback"=>$this->faker->sentence(10),
            "submitted_at"=>$this->faker->dateTimeBetween('-1 month','now'),
            "student_id"=>User::factory()->state([
                'role'=>"student"
            ]),

            "assignment_id"=>Assignment::factory(),

            ];
    }
}
