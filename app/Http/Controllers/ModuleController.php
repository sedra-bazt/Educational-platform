<?php

namespace App\Http\Controllers;
use App\Models\Module;
use Illuminate\Http\Request;
use App\Http\Requests\ModuleRequest;


class ModuleController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('jwt.auth');
    // }
    public function index()
    {
        return response()->json(Module::all());
    }
    public function store(ModuleRequest $request)
    {
        $module = Module::create($request->validated());
        return response()->json($module);
    }
    public function show($id)
    {
        $module = Module::findOrFail($id);
        return response()->json($module);
    }
     public function update(ModuleRequest $request, $id)
    {
        $module = Module::findOrFail($id);
        $module->update($request->validated());
        return response()->json($module);
    }

    public function destroy($id)
    {
        Module::destroy($id);
        return response()->json(['message' => 'module deleted']);
    }
    public function getModulesByCourse($courseId)
    {
        $modules = Module::where('course_id', $courseId)->get();

        return response()->json($modules);
    }

}
