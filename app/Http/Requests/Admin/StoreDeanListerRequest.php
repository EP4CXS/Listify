<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreDeanListerRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'student_name' => ['required', 'string', 'max:255'],
            'student_number' => ['required', 'string', 'max:100', 'unique:dean_listers,student_number'],
            'email' => ['nullable', 'email'],
            'department_id' => ['required', 'exists:departments,id'],
            'course' => ['required', 'string', 'max:255'],
            'year_level' => ['required', 'string', 'max:100'],
            'semester' => ['required', 'string', 'max:100'],
            'school_year' => ['required', 'string', 'max:100'],
            'gpa' => ['nullable', 'numeric', 'min:1', 'max:5'],
            'remarks' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:draft,published,archived'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
