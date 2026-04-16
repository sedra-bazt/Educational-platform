<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller

{
    // جلب بيانات الملف الشخصي للمدرب
    public function profile()
    {
        $user = auth()->user();
        return response()->json($user);
    }

    // جلب الكورسات التي أنشأها هذا المدرب فقط
    public function myCourses()
    {
        $user = auth()->user();

        // التحقق مما إذا كان المستخدم مدرباً
        if ($user->role !== 'instructor') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // جلب الكورسات باستخدام العلاقة التي أنشأتها في الموديل
        $courses = $user->courses;

        return response()->json($courses);
    }
}

