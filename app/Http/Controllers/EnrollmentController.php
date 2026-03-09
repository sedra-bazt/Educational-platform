<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Course;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{

    public function __construct()
    {
        $this->middleware('jwt.auth');
    }

    /**
     * عرض كل تسجيلات الطالب المسجل دخول
     */
    public function index()
    {
        $student = auth()->user();

        $enrollments = Enrollment::with('course')
            ->where('student_id', $student->id)
            ->get();

        return response()->json([
            'student' => $student->name,
            'enrollments' => $enrollments
        ]);
    }


    public function enroll(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
        ]);

        $studentId = auth()->user()->id;
        $courseId = $request->course_id;


        $existing = Enrollment::where('student_id', $studentId)
            ->where('course_id', $courseId)
            ->first();

        if ($existing) {
            return response()->json([
                'message' => 'You are already enrolled in this course.'
            ], 400);
        }

        $enrollment = Enrollment::create([
            'student_id' => $studentId,
            'course_id' => $courseId,
            'enrolled_at' => now(),
            'status' => 'active',
        ]);

        return response()->json([
            'message' => 'Enrollment successful',
            'enrollment' => $enrollment
        ], 201);
    }


    public function cancel($id)
    {
        $studentId = auth()->user()->id;

        $enrollment = Enrollment::where('id', $id)
            ->where('student_id', $studentId)
            ->first();

        if (!$enrollment) {
            return response()->json([
                'message' => 'Enrollment not found or you are not authorized.'
            ], 404);
        }

        $enrollment->delete();

        return response()->json([
            'message' => 'Enrollment canceled successfully.'
        ]);
    }

   
    public function courseEnrollments($courseId)
    {
        $course = Course::find($courseId);

        if (!$course) {
            return response()->json([
                'message' => 'Course not found.'
            ], 404);
        }

        $enrollments = Enrollment::with('student')
            ->where('course_id', $courseId)
            ->get();

        return response()->json([
            'course' => $course->title,
            'enrollments' => $enrollments
        ]);
    }
}
