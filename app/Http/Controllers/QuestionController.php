<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;

class QuestionController extends Controller
{

    public function index()
    {
        return response()->json(Question::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question_text' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'correct_answer' => 'required|string',
            'quiz_id' => 'required|exists:quizzes,id',
        ]);

        $question = Question::create($validated);

        return response()->json($question, 201);
    }

    public function show($id)
    {
        $question = Question::find($id);

        if (!$question) {
            return response()->json(['message' => 'question not found'], 404);
        }

        return response()->json($question);
    }

    public function update(Request $request, $id)
    {
        $question = Question::find($id);

        if (!$question) {
            return response()->json(['message' => 'question not found'], 404);
        }
        $validated = $request->validate([
            'question_text' => 'sometimes|string',
            'option_a' => 'sometimes|string',
            'option_b' => 'sometimes|string',
            'option_c' => 'sometimes|string',
            'option_d' => 'sometimes|string',
            'correct_answer' => 'sometimes|string',
            'quiz_id' => 'sometimes|exists:quizzes,id',
        ]);

        $question->update($validated);

        return response()->json($question);
    }

    public function destroy($id)
    {
        $question = Question::find($id);

        if (!$question) {
            return response()->json(['message' => 'question not found'], 404);
        }

        $question->delete();

        return response()->json(['message' => 'question deleted successfully']);
    }

    public function getQuestionByQuiz($quiz_id)
    {
        $quiz = Quiz::find($quiz_id);

        if (!$quiz) {
            return response()->json(['message' => 'quiz not found'], 404);
        }

        return response()->json($quiz->questions);
    }


    public function showQuestionText($id)
    {
        $question = Question::where('id', $id)->value('question_text');

        if (!$question) {
            return response()->json(['message' => 'question not found'], 404);
        }

        return response()->json([
            'question_text' => $question
        ]);
    }


    public function getQuestionStudents($quiz_id)
    {
        $questions = Question::where('quiz_id', $quiz_id)
            ->get([
                'id',
                'question_text',
                'option_a',
                'option_b',
                'option_c',
                'option_d'
            ]);

        if ($questions->isEmpty()) {
            return response()->json([
                'message' => 'No questions found'
            ], 404);
        }

        return response()->json($questions);
    }

}
