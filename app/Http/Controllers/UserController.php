<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller

{
    public function profile()
    {
        $user = auth()->user();
        return response()->json($user);
    }

    public function myCourses()
    {
        $user = auth()->user();

        if ($user->role !== 'instructor') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $courses = $user->courses;

        return response()->json($courses);
    }
}

