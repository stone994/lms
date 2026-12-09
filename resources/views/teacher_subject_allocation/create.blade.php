
@extends('layouts.welcome')

@section('content')

{{ html()->div()->class('w-full max-w-7xl mx-auto bg-white p-6 rounded-xl shadow-sm')->open() }}

    {{ html()->element('h2', 'Teacher Subject Allocation')
        ->class('text-xl font-bold mb-4') }}

    {{ html()->form('POST', route('teacher_subject_allocation.store'))
        ->class('space-y-4')
        ->open() }}

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Teacher Dropdown --}}
            <div>
                {{ html()->label('Teacher', 'teacher_id') }}

                {{ html()->select(
                    'teacher_id',
                    $teachers->pluck('name', 'id')->toArray()
                )
                    ->placeholder('Select Teacher')
                    ->required()
                    ->class('w-full border p-2 rounded') }}

                @error('teacher_id')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Subject Dropdown --}}
            <div>
                {{ html()->label('Subject', 'subject_id') }}

                {{ html()->select(
                    'subject_id',
                    $subjects->pluck('name', 'id')->toArray()
                )
                    ->placeholder('Select Subject')
                    ->required()
                    ->class('w-full border p-2 rounded') }}

                @error('subject_id')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Semester Dropdown --}}
            <div>
                {{ html()->label('Semester', 'semester_id') }}

                {{ html()->select(
                    'semester_id',
                    $semesters->pluck('semester_number', 'id')->toArray()
                )
                    ->placeholder('Select Semester')
                    ->required()
                    ->class('w-full border p-2 rounded') }}

                @error('semester_id')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Section --}}
            <div>
                {{ html()->label('Section', 'section') }}

                {{ html()->text('section')
                    ->placeholder('A')
                    ->required()
                    ->class('w-full border p-2 rounded') }}

                @error('section')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Session --}}
            <div>
                {{ html()->label('Session', 'session') }}

                {{ html()->text('session')
                    ->placeholder('Fall 2026')
                    ->required()
                    ->class('w-full border p-2 rounded') }}

                @error('session')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <div class="flex justify-end">

            {{ html()->button('Create Allocation')
                ->type('submit')
                ->class('px-4 py-2 bg-green-600 text-white rounded') }}

        </div>

    {{ html()->form()->close() }}

{{ html()->div()->close() }}

@endsection
