<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SubmissionRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
          'assignment_id' => 'required|exists:assignments,id',
        'student_id' => 'required|exists:students,id',
        'file_path' => 'required|file|mimes:pdf,doc,docx|max:5120',
        'submitted_at' => 'required|date',
        'marks' => 'nullable|numeric|min:0',
        ];
    }
}
