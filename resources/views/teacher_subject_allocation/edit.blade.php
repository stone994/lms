
@extends('layouts.welcome')

@section('content')

{{ html()->div()->class('w-full max-w-7xl mx-auto bg-white p-6 rounded-xl shadow-sm')->open() }}

    {{ html()->element('h2', 'Edit Teacher Subject Allocation')
        ->class('text-xl font-bold mb-4') }}

    {{ html()->form('PUT', route('teacher_subject_allocation.update', $teacher_subject_allocation->id))
        ->class('space-y-4')
        ->open() }}

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Teacher --}}
            <div>
                {{ html()->label('Teacher', 'teacher_id')
                    ->class('block text-sm font-medium mb-1') }}

                {{ html()->select(
                    'teacher_id',
                    $teachers->pluck('name', 'id')->toArray(),
                    old('teacher_id', $teacher_subject_allocation->teacher_id)
                )
                    ->placeholder('Select Teacher')
                    ->required()
                    ->class('w-full border rounded-lg px-3 py-2') }}

                @error('teacher_id')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Subject --}}
            <div>
                {{ html()->label('Subject', 'subject_id')
                    ->class('block text-sm font-medium mb-1') }}

                {{ html()->select(
                    'subject_id',
                    $subjects->pluck('name', 'id')->toArray(),
                    old('subject_id', $teacher_subject_allocation->subject_id)
                )
                    ->placeholder('Select Subject')
                    ->required()
                    ->class('w-full border rounded-lg px-3 py-2') }}

                @error('subject_id')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Semester --}}
            <div>
                {{ html()->label('Semester', 'semester_id')
                    ->class('block text-sm font-medium mb-1') }}

                {{ html()->select(
                    'semester_id',
                    $semesters->pluck('semester_number', 'id')->toArray(),
                    old('semester_id', $teacher_subject_allocation->semester_id)
                )
                    ->placeholder('Select Semester')
                    ->required()
                    ->class('w-full border rounded-lg px-3 py-2') }}

                @error('semester_id')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Section --}}
            <div>
                {{ html()->label('Section', 'section')
                    ->class('block text-sm font-medium mb-1') }}

                {{ html()->text(
                    'section',
                    old('section', $teacher_subject_allocation->section)
                )
                    ->placeholder('Group A')
                    ->required()
                    ->class('w-full border rounded-lg px-3 py-2') }}

                @error('section')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Session --}}
            <div>
                {{ html()->label('Session', 'session')
                    ->class('block text-sm font-medium mb-1') }}

                {{ html()->text(
                    'session',
                    old('session', $teacher_subject_allocation->session)
                )
                    ->placeholder('Fall 2026')
                    ->required()
                    ->class('w-full border rounded-lg px-3 py-2') }}

                @error('session')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- Buttons --}}
        <div class="flex justify-end space-x-2 pt-4">

            <a href="{{ route('teacher_subject_allocation.index') }}"
                class="px-4 py-2 bg-gray-200 rounded-lg text-sm">
                Cancel
            </a>

            {{ html()->button('Update Allocation')
                ->type('submit')
                ->class('px-4 py-2 bg-blue-600 text-white rounded-lg text-sm') }}

        </div>

    {{ html()->form()->close() }}

{{ html()->div()->close() }}

@endsection
