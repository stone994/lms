
@extends('layouts.welcome')

@section('content')

{{ html()->div()->class('w-full max-w-7xl mx-auto bg-white p-6 rounded-xl shadow-sm')->open() }}

    {{ html()->element('h2', 'Add Faculty Member')
        ->class('text-xl font-bold mb-4') }}

    {{ html()->form('POST', route('teachers.store'))
        ->attribute('enctype', 'multipart/form-data')
        ->class('space-y-4')
        ->open() }}

        @csrf

        {{-- Validation Errors --}}
        @if ($errors->any())

            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">

                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif

        {{-- Full Name --}}
        <div>
            {{ html()->label('Full Name', 'name')
                ->class('block text-sm font-medium text-gray-700') }}

            {{ html()->text('name', old('name'))
                ->required()
                ->placeholder('Dr. Kamran Ahmed')
                ->class('w-full border p-2 rounded-lg mt-1') }}
        </div>

        {{-- Email --}}
        <div>
            {{ html()->label('Email Address', 'email')
                ->class('block text-sm font-medium text-gray-700') }}

            {{ html()->email('email', old('email'))
                ->required()
                ->placeholder('kamran@university.edu')
                ->class('w-full border p-2 rounded-lg mt-1') }}
        </div>

        {{-- Phone --}}
        <div>
            {{ html()->label('Phone', 'phone')
                ->class('block text-sm font-medium text-gray-700') }}

            {{ html()->text('phone', old('phone'))
                ->required()
                ->placeholder('+92')
                ->class('w-full border p-2 rounded-lg mt-1') }}
        </div>

        {{-- Department --}}
        <div>
            {{ html()->label('Department', 'department')
                ->class('block text-sm font-medium text-gray-700') }}

            {{ html()->text('department', old('department'))
                ->required()
                ->placeholder('Computer Science')
                ->class('w-full border p-2 rounded-lg mt-1') }}
        </div>

        {{-- Education --}}
        <div>
            {{ html()->label('Education', 'education')
                ->class('block text-sm font-medium text-gray-700') }}

            {{ html()->text('education', old('education'))
                ->required()
                ->placeholder('MSCS')
                ->class('w-full border p-2 rounded-lg mt-1') }}
        </div>

        {{-- Image Upload --}}
        {{-- Image Upload --}}
{{-- Image Upload --}}
<div class="mb-5">

    {{ html()->label('Teacher Image', 'image')
        ->class('block text-sm font-semibold text-gray-700 mb-2') }}

    <div class="border border-gray-300 rounded-xl p-4 bg-gray-50">

        {{-- Upload New Image --}}
        {{ html()->file('image')
            ->id('image')
            ->accept('image/jpeg,image/png,image/webp')
            ->class('block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-100 file:text-blue-700') }}

        {{-- Preview Selected Image --}}
        <div class="mt-4">

            <p class="text-sm font-medium text-gray-700 mb-2">
                Image Preview:
            </p>

            <img
                id="imagePreview"
                src=""
                alt="Teacher Image"
                width="120"
                class="hidden rounded-lg border shadow-sm"
            >

        </div>

        <p class="text-xs text-gray-500 mt-3">
            Please select a JPG, PNG or WEBP image.
        </p>

    </div>

    @error('image')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror

</div>
    

        {{-- Subject Checkboxes --}}
        <div>

            {{ html()->label('Select Subjects')
                ->class('block text-sm font-medium text-gray-700 mb-2') }}

            <div class="grid grid-cols-2 gap-2 border p-3 rounded-lg max-h-48 overflow-y-auto">

                @forelse($subjects as $subject)

                    <label class="flex items-center space-x-2 text-sm text-gray-700 cursor-pointer">

                        {{ html()->checkbox(
                            'subject_ids[]',
                            in_array($subject->id, old('subject_ids', [])),
                            $subject->id
                        ) }}

                        <span>
                            {{ $subject->name }} ({{ $subject->code }})
                        </span>

                    </label>

                @empty

                    <p class="text-red-600 text-sm">
                        No subjects found. Please add subjects first.
                    </p>

                @endforelse

            </div>

        </div>

        {{-- Buttons --}}
        <div class="flex justify-end space-x-2 pt-2">

            <a href="{{ route('teachers.index') }}"
                class="px-4 py-2 bg-gray-200 rounded-lg text-sm">
                Cancel
            </a>

            {{ html()->button('Save Teacher')
                ->type('submit')
                ->class('px-4 py-2 bg-green-600 text-white rounded-lg text-sm') }}

        </div>

    {{ html()->form()->close() }}

{{ html()->div()->close() }}

@endsection
