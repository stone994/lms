
@extends('layouts.welcome')

@section('content')

<div class="container-fluid pt-4">

    <div class="max-w-7xl mx-auto bg-white p-6 rounded-xl shadow-sm">

        <h2 class="text-xl font-bold mb-4">
            Assignments of Student
        </h2>

        {{ html()->form('POST', route('assignments.store'))->open() }}

        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Subject --}}
            <div>
                {{ html()->label('Subject', 'subject_id') }}

                {{ html()->select(
                    'subject_id',
                    $subjects->pluck('name', 'id')->toArray(),
                    old('subject_id')
                )->placeholder('Select Subject')
                 ->class('w-full rounded-lg border px-3 py-2') }}

                @error('subject_id')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Teacher --}}
            <div>
                {{ html()->label('Teacher', 'teacher_id') }}

                {{ html()->select(
                    'teacher_id',
                    $teachers->pluck('name', 'id')->toArray(),
                    old('teacher_id')
                )->placeholder('Select Teacher')
                 ->class('w-full rounded-lg border px-3 py-2') }}

                @error('teacher_id')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Title --}}
            <div>
                {{ html()->label('Title', 'title') }}

                {{ html()->text('title', old('title'))
                    ->placeholder('Enter assignment title')
                    ->class('w-full rounded-lg border px-3 py-2') }}

                @error('title')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div>
                {{ html()->label('Description', 'description') }}

                {{ html()->textarea('description', old('description'))
                    ->rows(3)
                    ->placeholder('Enter assignment description')
                    ->class('w-full rounded-lg border px-3 py-2') }}

                @error('description')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Due Date --}}
            <div>
                {{ html()->label('Due Date', 'due_date') }}

                {{ html()->date('due_date', old('due_date'))
                    ->class('w-full rounded-lg border px-3 py-2') }}

                @error('due_date')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Total Marks --}}
            <div>
                {{ html()->label('Total Marks', 'total_marks') }}

                {{ html()->number('total_marks', old('total_marks'))
                    ->placeholder('Enter total marks')
                    ->attribute('min', 1)
                    ->class('w-full rounded-lg border px-3 py-2') }}

                @error('total_marks')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- Buttons --}}
        <div class="mt-6 flex gap-2">

            {{ html()->submit('Save Assignment')
                ->class('px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg') }}

            {{ html()->a(route('assignments.index'), 'Cancel')
                ->class('px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg') }}

        </div>

        {{ html()->form()->close() }}

    </div>

</div>

@endsection
