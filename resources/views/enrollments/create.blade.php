
@extends('layouts.welcome')

@section('content')

{{ html()->div()->class('container-fluid pt-4')->open() }}

    {{ html()->div()->class('max-w-7xl mx-auto bg-white p-6 rounded-xl shadow-sm')->open() }}

        <h2 class="text-xl font-bold mb-4">Enroll Student</h2>


        {{ html()->form('POST', route('enrollments.store'))->open() }}

            {{ html()->div()->class('grid grid-cols-1 md:grid-cols-2 gap-6')->open() }}

                {{-- Program --}}
                {{ html()->div()->open() }}

                    {{ html()->label('Program', 'program_id') }}

                    {{ html()->select(
                        'program_id',
                        $programs->pluck('name', 'id')->toArray(),
                        old('program_id')
                    )->placeholder('Select Program')
                     ->class('w-full rounded-lg border px-3 py-2') }}

                    @error('program_id')
                        {{ html()->p($message)->class('text-red-600') }}
                    @enderror

                {{ html()->div()->close() }}

                {{-- Student --}}
                {{ html()->div()->open() }}

                    {{ html()->label('Student', 'student_id') }}

                    {{ html()->select(
                        'student_id',
                        $students->pluck('name', 'id')->toArray(),
                        old('student_id')
                    )->placeholder('Select Student')
                     ->class('w-full rounded-lg border px-3 py-2') }}

                    @error('student_id')
                        {{ html()->p($message)->class('text-red-600') }}
                    @enderror

                {{ html()->div()->close() }}

                {{-- Semester --}}
                {{ html()->div()->open() }}

                    {{ html()->label('Semester', 'semester_id') }}

                    {{ html()->select(
                        'semester_id',
                        $semesters->pluck('semester_number', 'id')->toArray(),
                        old('semester_id')
                    )->placeholder('Select Semester')
                     ->class('w-full rounded-lg border px-3 py-2') }}

                    @error('semester_id')
                        {{ html()->p($message)->class('text-red-600') }}
                    @enderror

                {{ html()->div()->close() }}

                {{-- Subjects --}}
                {{ html()->div()->open() }}

                    {{ html()->label('Select Subjects')->class('block mb-2') }}

                    @forelse($subjects as $subject)

                        {{ html()->div()->class('flex items-center gap-2 mb-2')->open() }}

                            {{ html()->checkbox(
                                'subject_ids[]',
                                in_array($subject->id, old('subject_ids', [])),
                                $subject->id
                            )->id('subject_'.$subject->id) }}

                            {{ html()->label(
                                $subject->name,
                                'subject_'.$subject->id
                            ) }}

                        {{ html()->div()->close() }}

                    @empty

                        {{ html()->p('No subjects found.')->class('text-red-600') }}

                    @endforelse

                    @error('subject_ids')
                        {{ html()->p($message)->class('text-red-600') }}
                    @enderror

                    @error('subject_ids.*')
                        {{ html()->p($message)->class('text-red-600') }}
                    @enderror

                {{ html()->div()->close() }}

                {{-- Session --}}
                {{ html()->div()->open() }}

                    {{ html()->label('Session', 'session') }}

                    {{ html()->text('session', old('session'))
                        ->placeholder('Fall 2026')
                        ->class('w-full rounded-lg border px-3 py-2') }}

                    @error('session')
                        {{ html()->p($message)->class('text-red-600') }}
                    @enderror

                {{ html()->div()->close() }}

                {{-- Status --}}
                {{ html()->div()->open() }}

                    {{ html()->label('Status', 'status') }}

                    {{ html()->select('status', [
                        'active' => 'Active',
                        'inactive' => 'Inactive'
                    ], old('status', 'active'))
                        ->class('w-full rounded-lg border px-3 py-2') }}

                    @error('status')
                        {{ html()->p($message)->class('text-red-600') }}
                    @enderror

                {{ html()->div()->close() }}

            {{ html()->div()->close() }}

            {{-- Buttons --}}
            {{ html()->div()->class('mt-6 flex gap-2')->open() }}

                {{ html()->submit('Save Enrollment')
                    ->class('px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg') }}

                {{ html()->a(route('enrollments.index'), 'Cancel')
                    ->class('px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg') }}

            {{ html()->div()->close() }}

        {{ html()->form()->close() }}

    {{ html()->div()->close() }}

{{ html()->div()->close() }}

@endsection
