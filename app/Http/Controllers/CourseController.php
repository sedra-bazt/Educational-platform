<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Http\Requests\CourseRequest;

class CourseController extends Controller
{

    public function __construct()
    {
        $this->middleware('jwt.auth');
    }

    public function index()
    {
        return response()->json(Course::with(['category', 'instructor'])->get());
    }

    public function store(CourseRequest $request)
    {
        $course = Course::create($request->validated());
        return response()->json($course);
    }

    public function show($id)
    {
        return response()->json(Course::with(['category', 'instructor'])->findOrFail($id));
    }

    public function update(CourseRequest $request, $id)
    {
        $course = Course::findOrFail($id);
        $course->update($request->validated());
        return response()->json($course);
    }

    public function destroy($id)
    {
        Course::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
