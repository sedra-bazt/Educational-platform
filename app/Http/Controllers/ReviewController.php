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
        $this->middleware('jwt.auth');
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'course_id' => 'required|exists:courses,id',
        'rating' => 'required|integer|min:1|max:5',
        'comment' => 'nullable|string',
    ]);

    $studentId = Auth::id();

    $isEnrolled = \App\Models\Enrollment::where('student_id', $studentId)
        ->where('course_id', $validated['course_id'])
        ->exists();

    if (!$isEnrolled) {
        return response()->json([
            'message' => 'عذراً، يمكنك فقط تقييم الكورسات التي أنت مسجل فيها.'
        ], 403);
    }

    $alreadyReviewed = \App\Models\Review::where('user_id', $studentId)
        ->where('course_id', $validated['course_id'])
        ->exists();

    if ($alreadyReviewed) {
        return response()->json([
            'message' => 'لقد قمت مسبقاً بتقييم هذا الكورس.'
        ], 400);
    }

    $review = \App\Models\Review::create([
        'user_id' => $studentId,
        'course_id' => $validated['course_id'],
        'rating' => $validated['rating'],
        'comment' => $validated['comment'],
    ]);

    return response()->json([
        'message' => 'تم إضافة تقييمك بنجاح!',
        'review' => $review
    ], 201);
}

   
    public function destroy($courseId)
    {
        $review = Review::where('course_id', $courseId)
                        ->where('student_id', Auth::id())
                        ->firstOrFail();

        $review->delete();

        return response()->json(['message' => 'تم حذف التقييم']);
    }
}
