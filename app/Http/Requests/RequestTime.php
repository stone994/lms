<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class RequestTime extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'allocation_id' => 'required|exists:teacher_subject_allocations,id',

            'day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',

            'start_time' => 'required|date_format:H:i',

            'end_time' => 'required|date_format:H:i|after:start_time',

            'room' => 'required|string|max:100',
        ];
    }
}
