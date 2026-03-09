<?php

namespace App\Http\Controllers;

use App\Models\QuizResult;
use App\Models\StudentAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizResultController extends Controller
{

    public function calculateResult($quiz_id)
    {
        $studentId = Auth::id();

        $answers = StudentAnswer::where('student_id', $studentId)
            ->whereHas('question', function ($query) use ($quiz_id) {
                $query->where('quiz_id', $quiz_id);
            })
            ->get();
        if ($answers->isEmpty()) {
            return response()->json([
                'message' => 'No answers found'
            ], 404);
        }
        $totalScore = $answers->sum('score');
        $result = QuizResult::create([
            'quiz_id' => $quiz_id,
            'student_id' => $studentId,
            'total_score' => $totalScore,
            'graded_by' => null
        ]);

        return response()->json([
            'message' => 'Quiz graded successfully',
            'result' => $result
        ]);
    }


    public function getStudentResult($quiz_id)
    {
        $studentId = Auth::id();

        $result = QuizResult::where('quiz_id', $quiz_id)
            ->where('student_id', $studentId)
            ->first();

        if (!$result) {
            return response()->json([
                'message' => 'Result not found'
            ], 404);
        }
        return response()->json($result);
    }

    public function getQuizResults($quiz_id)
    {
        $results = QuizResult::with('student')
            ->where('quiz_id', $quiz_id)
            ->get();

        if ($results->isEmpty()) {
            return response()->json([
                'message' => 'No results found'
            ], 404);
        }

        return response()->json($results);
    }

}
