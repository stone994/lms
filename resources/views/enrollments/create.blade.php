@extends('layouts.welcome')

@section('content')

<div class="w-full max-w-7xl mx-auto bg-white p-6 rounded-xl shadow-sm">

    <h2 class="text-xl font-bold mb-4">Enroll Student</h2>

    <form action="{{ route('enrollments.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Program --}}
            <div>
                <label for="program_id">Program</label>

                <select name="program_id" id="program_id"
                    class="w-full rounded-lg border px-3 py-2">

                    <option value="">Select Program</option>

                    @foreach($programs as $program)
                        <option value="{{ $program->id }}"
                            {{ old('program_id') == $program->id ? 'selected' : '' }}>
                            {{ $program->name }}
                        </option>
                    @endforeach

                </select>

                @error('program_id')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Student --}}
            <div>
                <label for="student_id">Student</label>

                <select name="student_id" id="student_id"
                    class="w-full rounded-lg border px-3 py-2">

                    <option value="">Select Student</option>

                    @foreach($students as $student)
                        <option value="{{ $student->id }}"
                            {{ old('student_id') == $student->id ? 'selected' : '' }}>
                            {{ $student->name }}
                        </option>
                    @endforeach

                </select>

                @error('student_id')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Semester --}}
            <div>
                <label for="semester_id">Semester</label>

                <select name="semester_id" id="semester_id"
                    class="w-full rounded-lg border px-3 py-2">

                    <option value="">Select Semester</option>

                    @foreach($semesters as $semester)
                        <option value="{{ $semester->id }}"
                            {{ old('semester_id') == $semester->id ? 'selected' : '' }}>
                            {{ $semester->semester_number }}
                        </option>
                    @endforeach

                </select>

                @error('semester_id')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Subjects --}}
            <div>
                <label class="block mb-2">Select Subjects</label>

                @forelse($subjects as $subject)

                    <div class="flex items-center gap-2 mb-2">

                        <input type="checkbox"
                            name="subject_ids[]"
                            value="{{ $subject->id }}"
                            id="subject_{{ $subject->id }}"
                            {{ in_array($subject->id, old('subject_ids', [])) ? 'checked' : '' }}>

                        <label for="subject_{{ $subject->id }}">
                            {{ $subject->name }}
                        </label>

                    </div>

                @empty
                    <p class="text-red-600">
                        No subjects found.
                    </p>
                @endforelse
            </div>

            {{-- Session --}}
            <div>
                <label for="session">Session</label>

                <input type="text"
                    name="session"
                    id="session"
                    value="{{ old('session') }}"
                    placeholder="Fall 2026"
                    class="w-full rounded-lg border px-3 py-2">

                @error('session')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status --}}
            <div>
                <label for="status">Status</label>

                <select name="status" id="status"
                    class="w-full rounded-lg border px-3 py-2">

                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>

                </select>

                @error('status')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <div class="mt-6 flex gap-2">

            <button type="submit"
                class="px-4 py-2 bg-green-600 text-white rounded-lg">
                Save Enrollment
            </button>

            <a href="{{ route('enrollments.index') }}"
                class="px-4 py-2 bg-gray-200 rounded-lg">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection
