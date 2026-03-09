<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LessonController extends Controller
{
    public function index($moduleId)
    {
        $lessons = Lesson::where('module_id', $moduleId)
                         ->orderBy('order', 'asc')
                         ->get();

        return response()->json($lessons);
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'title'        => 'required|string',
                'content_type' => 'required|in:video,image,text',
                'content'      => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov,avi|max:20000',
                'module_id'    => 'required|exists:modules,id',
                'order'        => 'integer'
            ]);

            $data = $request->all();

            if ($request->content_type === 'text') {
                return response()->json(Lesson::create($data));
            }

            if ($request->hasFile('content')) {
                $file = $request->file('content');
                $path = $file->store('lessons', 'public');
                $data['content'] = asset('storage/' . $path);
            }

            return response()->json(Lesson::create($data));

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function show($id)
    {
        return response()->json(Lesson::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $lesson = Lesson::findOrFail($id);

        $request->validate([
            'title'        => 'string',
            'content_type' => 'in:video,image,text',
            'content'      => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov,avi|max:20000',
            'order'        => 'integer',
        ]);

        $data = $request->all();

        // تحديث المحتوى النصي
        if (isset($data['content_type']) && $data['content_type'] === 'text') {
            // إذا كان نص فقط، لا نرفع ملف
            $lesson->update([
                'title'        => $data['title']        ?? $lesson->title,
                'content_type' => 'text',
                'content'      => $data['content']      ?? $lesson->content,
                'order'        => $data['order']        ?? $lesson->order,
            ]);

            return response()->json($lesson);
        }

        
        if ($request->hasFile('content')) {

            // حذف الملف القديم إن وجد
            if ($lesson->content && str_contains($lesson->content, 'storage/')) {
                $relative = str_replace(asset('storage') . '/', '', $lesson->content);
                Storage::disk('public')->delete($relative);
            }

            // رفع الملف الجديد
            $file = $request->file('content');
            $path = $file->store('lessons', 'public');
            $data['content'] = asset('storage/' . $path);
        }

        // تحديث بقية الحقول
        $lesson->update($data);

        return response()->json($lesson);
    }


    public function destroy($id)
    {
        $lesson = Lesson::findOrFail($id);

        if ($lesson->content && str_contains($lesson->content, 'storage/')) {
            $relative = str_replace(asset('storage') . '/', '', $lesson->content);
            Storage::disk('public')->delete($relative);
        }

        $lesson->delete();

        return response()->json(['message' => 'lesson deleted']);
    }
}
