<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Quiz;

class QuizController extends Controller
{
    public function index()
    {
        return response()->json(Quiz::all());
    }
public function store(Request $request){
    $validated=$request->validate([
        'title' => 'required|string|max:255',
        'course_id' => 'required|exists:courses,id',
    ]);
    $quiz=Quiz::create($validated);
    return response()->json($quiz,201);
}
public function show($id){
    $quiz = Quiz::find($id);
    if (!$quiz){
        return response()->json(['message'=>'quiz not found'],404);

    }
    return response()->json($quiz);
}
public function update(Request $request,$id){
    $quiz = Quiz::find($id);
    if (!$quiz) {
        return response()->json(['message' => 'Quiz not found'], 404);
    }
    $validated=$request->validate([
        'title' => 'required|string|max:255',
        'course_id' => 'required|exists:courses,id',
    ]);
    $quiz->update($validated);
    return response()->json($quiz);

}
public function destroy($id)
{
    $quiz = Quiz::find($id);
    if (!$quiz) {
        return response()->json(['message' => 'Quiz not found'], 404);
    }
    $quiz->delete();
    return response()->json(['message' => 'Quiz deleted successfully']);
}
public function getQuizbycourse($id){
    $course=Course::find($id);
    if (!$course) {
        return response()->json(['message' => 'Course not found'], 404);
    }
    return response()->json($course->quizzes);
}
}
