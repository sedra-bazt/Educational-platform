<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Course;
use App\Models\Module;
use App\Models\Lesson;
use App\Models\Assignment;
use App\Models\Enrollment;
use App\Models\Submission;
use App\Models\StudentLesson;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create categories
        $categories = Category::factory(5)->create();

        // Create instructors
        $instructors = User::factory(3)
            ->state(['role' => 'instructor'])
            ->create();

        // Create students
        $students = User::factory(10)
            ->state(['role' => 'student'])
            ->create();

        // Create courses for each instructor
        $instructors->each(function ($instructor) use ($categories) {
            Course::factory(rand(2, 3))
                ->for($instructor, 'instructor')
                ->create([
                    'category_id' => $categories->random()->id
                ]);
        });

        // Fetch all courses
        $courses = Course::all();

        // Create modules for each course
        $courses->each(function ($course) {
            Module::factory(rand(2, 4))
                ->for($course)
                ->create();
        });

        // Fetch all modules
        $modules = Module::all();

        // Create lessons for each module
        $modules->each(function ($module) {
            Lesson::factory(rand(3, 5))
                ->for($module)
                ->create();
        });

        // Create assignments for each course
        $courses->each(function ($course) {
            Assignment::factory(rand(2, 3))
                ->for($course)
                ->create();
        });

        // Enroll students in random courses
        foreach ($students as $student) {
            $studentCourses = $courses->random(rand(1, 3));
            foreach ($studentCourses as $course) {
                Enrollment::factory()
                    ->for($student, 'student')
                    ->for($course)
                    ->create();
            }
        }

        // Create submissions for each assignment for each enrolled student
        $assignments = Assignment::all();

        foreach ($assignments as $assignment) {

            // تأكد أن الـ assignment مرتبط بكورس
            if (!$assignment->course) {
                continue;
            }

            // تأكد أن students collection ليست null
            $enrolledStudents = $assignment->course->students ?? collect();

            foreach ($enrolledStudents as $student) {
                Submission::factory()
                    ->for($assignment)
                    ->for($student, 'student')
                    ->create();
            }
        }

        // Create view tracking for lessons
        $lessons = Lesson::all();

        foreach ($students as $student) {
            foreach ($lessons as $lesson) {
                StudentLesson::factory()
                    ->for($student, 'student')
                    ->for($lesson)
                    ->create();
            }
        }
    }
}
