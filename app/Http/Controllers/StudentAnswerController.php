<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\StudentAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentAnswerController extends Controller
{
    public function submitAnswers(Request $request)
    {
        $validated = $request->validate([
            'answers' => 'required|array'
        ]);

        $studentId = Auth::id();

        $savedAnswers = [];

        foreach ($validated['answers'] as $answer) {
            $question = Question::find($answer['question_id']);
            if (!$question) {
                continue;
            }
            $selected = $answer['selected_option'];
            $answerText = null;
            if ($selected == 'A') $answerText = $question->option_a;
            if ($selected == 'B') $answerText = $question->option_b;
            if ($selected == 'C') $answerText = $question->option_c;
            if ($selected == 'D') $answerText = $question->option_d;

            $isCorrect = $answerText == $question->correct_answer;
            $score = $isCorrect ? 1 : 0;
            $studentAnswer = StudentAnswer::create([
                'question_id' => $question->id,
                'student_id' => $studentId,
                'answer_text' => $answerText,
                'is_correct' => $isCorrect,
                'score' => $score
            ]);

            $savedAnswers[] = $studentAnswer;
        }

        return response()->json([
            'message' => 'Answers submitted successfully',
            'answers' => $savedAnswers
        ]);
    }


    public function getStudentAnswers($quiz_id, $student_id)
    {
        $answers = StudentAnswer::with('question')
            ->where('student_id', $student_id)
            ->whereHas('question', function ($query) use ($quiz_id) {
                $query->where('quiz_id', $quiz_id);
            })
            ->get();

        return response()->json($answers);
    }

}
