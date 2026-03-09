<?php

namespace App\Http\Controllers;
use App\Models\StudentLesson;
use App\Models\Lesson;
use Illuminate\Http\Request;

class StudentLessonController extends Controller
{
    public function markViewed($lessonId)
    {
        $studentId = auth()->id();

        Lesson::findOrFail($lessonId);

        $record = StudentLesson::updateOrCreate(
            [
                'student_id' => $studentId,
                'lesson_id'  => $lessonId
            ],
            [
                'is_viewed' => 1
            ]
        );

        return response()->json([
            'message' => 'Lesson marked as viewed',
            'data'    => $record
        ]);
    }

    public function myViewedLessons()
    {
        $studentId = auth()->id();

        $data = StudentLesson::where('student_id', $studentId)->get();

        return response()->json($data);
    }
}
