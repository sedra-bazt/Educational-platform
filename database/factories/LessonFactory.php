<?php

namespace Database\Factories;

use App\Models\Module;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lesson>
 */
class LessonFactory extends Factory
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
            "content_type"=>$this->faker->randomElement(
                ['video', 'image', 'text']
                ),
            "content"=>$this->faker->paragraph(),
            "module_id"=>Module::factory(),
            "order"=>$this->faker->numberBetween(1,20),
        ];
    }
}
