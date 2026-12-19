<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'enrollment_id' => 'required|exists:enrollments,id',

            'subject_ids' => 'required|array|min:1',

            'subject_ids.*' => 'required|exists:subjects,id',

            'date' => 'required|date',

            'status' => 'required|in:P,A,L',
        ];
    }
}
