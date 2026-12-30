
@extends('layouts.welcome')

@section('content')

<div class="container-fluid pt-4">

    <div class="max-w-7xl mx-auto bg-white p-6 rounded-xl shadow-sm">

        <h2 class="text-xl font-bold mb-4">
            Assignment Submission
        </h2>

        {{ html()->form('POST', route('submissions.store'))
            ->attribute('enctype', 'multipart/form-data')
            ->open() }}

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Assignment --}}
            <div>
                {{ html()->label('Assignment', 'assignment_id')
                    ->class('block text-sm font-semibold text-gray-700 mb-2') }}

                {{ html()->select(
                    'assignment_id',
                    $assignments->pluck('title', 'id')->toArray(),
                    old('assignment_id')
                )->placeholder('Select Assignment')
                 ->class('w-full rounded-lg border px-3 py-2') }}

                @error('assignment_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Student --}}
            <div>
                {{ html()->label('Student', 'student_id')
                    ->class('block text-sm font-semibold text-gray-700 mb-2') }}

                {{ html()->select(
                    'student_id',
                    $students->pluck('name', 'id')->toArray(),
                    old('student_id')
                )->placeholder('Select Student')
                 ->class('w-full rounded-lg border px-3 py-2') }}

                @error('student_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- File Upload --}}
            <div>
                {{ html()->label('Upload Assignment File', 'file_path')
                    ->class('block text-sm font-semibold text-gray-700 mb-2') }}

                <div class="border border-gray-300 rounded-xl p-4 bg-gray-50">

                    {{ html()->file('file_path')
                        ->accept('.pdf,.doc,.docx')
                        ->class('block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-100 file:text-blue-700 file:font-semibold hover:file:bg-blue-200') }}

                    <p class="text-xs text-gray-500 mt-3">
                        Please select a PDF, DOC or DOCX file.
                    </p>

                    @error('file_path')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror

                </div>
            </div>

            {{-- Submitted At --}}
            <div>
                {{ html()->label('Submitted At', 'submitted_at')
                    ->class('block text-sm font-semibold text-gray-700 mb-2') }}

                {{ html()->date('submitted_at', old('submitted_at', date('Y-m-d')))
                    ->class('w-full rounded-lg border px-3 py-2') }}

                @error('submitted_at')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Marks --}}
            <div>
                {{ html()->label('Marks', 'marks')
                    ->class('block text-sm font-semibold text-gray-700 mb-2') }}

                {{ html()->number('marks', old('marks'))
                    ->placeholder('Enter marks')
                    ->attribute('min', 0)
                    ->class('w-full rounded-lg border px-3 py-2') }}

                @error('marks')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- Buttons --}}
        <div class="mt-6 flex gap-2">

            {{ html()->submit('Save Assignment')
                ->class('px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg') }}

            {{ html()->a(route('submissions.index'), 'Cancel')
                ->class('px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg') }}

        </div>

        {{ html()->form()->close() }}

    </div>

</div>

@endsection
