<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('jwt.auth'); // التأكد من أن المستخدم سجل دخوله
    }

    /**
     * إضافة أو تحديث تقييم لكورس معين
     */
    public function store(Request $request, $courseId)
    {
        // 1. التحقق من المدخلات
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $course = Course::findOrFail($courseId);
        $studentId = Auth::id();

        // 2. التحقق من أن المستخدم "طالب" وليس "المدرس" صاحب الكورس
        if ($course->instructor_id === $studentId) {
            return response()->json(['message' => 'لا يمكنك تقييم الكورس الخاص بك!'], 403);
        }

        // 3. التحقق من أن الطالب "مسجل" في الكورس (Enrollment Check)
        $isEnrolled = $course->enrollments()->where('student_id', $studentId)->exists();

        if (!$isEnrolled) {
            return response()->json(['message' => 'يجب أن تكون مشتركاً في الكورس لتتمكن من تقييمه'], 403);
        }

        // 4. استخدام updateOrCreate للسماح للطالب بتعديل تقييمه القديم بدلاً من تكراره
        $review = Review::updateOrCreate(
            [
                'course_id' => $courseId,
                'student_id' => $studentId,
            ],
            [
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]
        );

        return response()->json([
            'message' => 'تم حفظ التقييم بنجاح',
            'review' => $review
        ], 201);
    }

    /**
     * حذف تقييم
     */
    public function destroy($courseId)
    {
        $review = Review::where('course_id', $courseId)
                        ->where('student_id', Auth::id())
                        ->firstOrFail();

        $review->delete();

        return response()->json(['message' => 'تم حذف التقييم']);
    }
}
