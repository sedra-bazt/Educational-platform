<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\Submission;
use App\Notifications\AssignmentGraded;
use App\Models\Assignment;



class SubmissionController extends Controller
{
     public function __construct()
    {
        $this->middleware('jwt.auth');
    }
    public function store(Request $request)
    {
        $student = auth()->user();

        $data = $request->validate([
            'assignment_id' => 'required|exists:assignments,id',
            'file'          => 'nullable|file|max:20000'
        ]);

        $data['student_id'] = $student->id;
        $data['submitted_at'] = now();


        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('submissions', 'public');
            $data['file'] = asset('storage/'.$path);
        }

        $submission = Submission::create($data);

        return response()->json($submission, 201);
    }


    public function index($assignmentId)
    {
        $submission= Submission::where('assignment_id', $assignmentId)->get();
        return response()->json($submission,201);
    }


    public function show($id)
    {
        $submission= Submission::findOrFail($id);
        return response()->json($submission,201);
    }

    public function update(Request $request, $id)
    {
        $submission = Submission::findOrFail($id);

        $data = $request->validate([
            'grade'    => 'nullable|integer',
            'feedback' => 'nullable|string',
        ]);

        $submission->update($data);

        // إرسال إشعار للطالب إذا تم إضافة درجة أو تعليق
        if (isset($data['grade']) || isset($data['feedback'])) {

            $assignment = Assignment::find($submission->assignment_id);

            $submission->student->notify(
                new AssignmentGraded(
                    $assignment,
                    $data['grade'] ?? $submission->grade,
                    $data['feedback'] ?? $submission->feedback
                )
            );
        }

        return response()->json($submission);
    }


    public function destroy($id)
    {
        Submission::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}

