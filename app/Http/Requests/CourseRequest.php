<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'descreption' => 'required|string',
            'price' => 'required|numeric|min:0',
            'level' => 'required|string',
            'status' => 'required|string',
            'category_id' => 'nullable|exists:categorys,id',
            'instructor_id' => 'nullable|exists:users,id'
        ];
}
}
