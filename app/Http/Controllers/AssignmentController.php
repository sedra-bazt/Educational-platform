<?php

namespace App\Http\Controllers;
use App\Models\Assignment;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index($courseId)
    {
        return Assignment::where('course_id', $courseId)->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date'    => 'nullable|date',
            'course_id'   => 'required|exists:courses,id',
        ]);

        $assignment = Assignment::create($data);

        return response()->json($assignment, 201);
    }

    public function show($id)
    {
        return Assignment::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $assignment = Assignment::findOrFail($id);

        $data = $request->validate([
            'title'       => 'string|max:255',
            'description' => 'nullable|string',
            'due_date'    => 'nullable|date',
        ]);

        $assignment->update($data);

        return response()->json($assignment);
    }

    public function destroy($id)
    {
        Assignment::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }

}
