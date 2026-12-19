
@extends('layouts.welcome')

@section('content')

<div class="w-full max-w-7xl mx-auto bg-white p-6 rounded-xl shadow-sm">

    <h2 class="text-xl font-bold mb-4">
        Student Attendance
    </h2>

    {{ html()->form('POST')->route('attendances.store')->open() }}

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Enrollment -->
        <div>
            {{ html()->label('Select Student', 'enrollment_id') }}

            <select name="enrollment_id"
                id="enrollment_id"
                class="w-full rounded-lg border px-3 py-2">

                <option value="">Select Student</option>

                @foreach($enrollments as $enrollment)
                    <option value="{{ $enrollment->id }}">
                        {{ $enrollment->student->name ?? 'N/A' }}
                        (Enrollment #{{ $enrollment->id }})
                    </option>
                @endforeach

            </select>

            @error('enrollment_id')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- Subjects -->
        <div>
            <label class="block mb-2 font-medium">
                Select Subjects
            </label>

            @foreach($subjects as $subject)

                <div class="flex items-center space-x-2 mb-2">

                    <input type="checkbox"
                        name="subject_ids[]"
                        value="{{ $subject->id }}"
                        id="subject_{{ $subject->id }}">

                    <label for="subject_{{ $subject->id }}">
                        {{ $subject->name }}
                    </label>

                </div>

            @endforeach

            @error('subject_ids')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror

            @error('subject_ids.*')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- Date -->
        <div>
            {{ html()->label('Date', 'date') }}

            {{ html()->date('date')
                ->class('w-full rounded-lg border px-3 py-2') }}

            @error('date')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- Status -->
        <div>
            {{ html()->label('Status', 'status') }}

            {{ html()->select('status', [
                'P' => 'Present',
                'A' => 'Absent',
                'L' => 'Leave',
            ])
            ->placeholder('Select status')
            ->class('w-full rounded-lg border px-3 py-2') }}

            @error('status')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

    </div>

    <div class="mt-6">

        {{ html()->submit('Save Attendance')
            ->class('bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700') }}

    </div>

    {{ html()->form()->close() }}

</div>

@endsection
