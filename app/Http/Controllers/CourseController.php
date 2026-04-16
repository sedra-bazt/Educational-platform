<?php

namespace App\Http\Controllers;

use App\Models\Course;

use App\Http\Requests\CourseRequest;

use Illuminate\Http\Request;
class CourseController extends Controller
{

    public function __construct()
    {
        $this->middleware('jwt.auth');
    }
    public function getInstructorCourses()
{
    $user = auth()->user();

    // هنا نستخدم اسم الموديل مباشرة، بدون الدالة التي تسبب الخطأ
    $courses = Course::where('instructor_id', $user->id)
                     ->orderBy('created_at', 'desc')
                     ->get();

    return response()->json($courses);
}
    public function index()
    {
        return response()->json(Course::with(['category', 'instructor'])->get());
    }

// أضيفي هذا السطر في أعلى الملف إذا لم يكن موجوداً

public function store(Request $request)
{
    // 1. التحقق من البيانات
    $request->validate([
        'title'       => 'required|string|max:255',
        'descreption' => 'required', // تأكدي من مطابقتها لما ترسله React
        'level'       => 'required|in:Beginner,Intermediate,Advanced',
        'price'       => 'required|numeric',
        // 'category_id' => 'required|exists:categories,id', // يفضل تفعيله لاحقاً
    ]);

    try {
        // 2. التخزين
        $course = Course::create([
            'title'         => $request->title,
            'descreption'   => $request->descreption, // تم تصحيح الإملاء هنا
            'level'         => $request->level,
            'price'         => $request->price,
            'instructor_id' => auth()->id(),
            'category_id'   => $request->category_id ?? 1, // قيمة افتراضية لتجنب خطأ قاعدة البيانات
            'status'        => 'under review'
        ]);

        return response()->json([
            'message' => 'تم إنشاء الكورس بنجاح',
            'course'  => $course
        ], 201);

    } catch (\Exception $e) {
        // في حال حدوث خطأ في قاعدة البيانات، سيظهر لكِ السبب الحقيقي هنا
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

    public function show($id)
    {
        return response()->json(Course::with(['category', 'instructor'])->findOrFail($id));
    }

   public function update(CourseRequest $request, $id)
    {
        // البحث عن الكورس والتأكد من ملكيته في خطوة واحدة
        $course = Course::where('id', $id)
                        ->where('instructor_id', auth()->id())
                        ->firstOrFail(); // سيقوم برمي خطأ 404 تلقائياً إذا لم يجده

        $course->update($request->validated());
        return response()->json($course);
    }

    public function destroy($id)
    {
        $course = \App\Models\Course::where('id', $id)
                                ->where('instructor_id', auth()->id())
                                ->first();
        if (!$course) {
        return response()->json(['message' => 'هذا الكورس لا يخصك أو غير موجود'], 404);
            }
    $course->delete();
    return response()->json(['message' => 'تم حذف الكورس بنجاح']);    }
}
