
@extends('layouts.welcome')

@section('content')

{{ html()->div()->class('w-full max-w-7xl mx-auto bg-white p-6 rounded-xl shadow-sm')->open() }}

    {{ html()->element('h2', 'Edit Faculty Member')
        ->class('text-xl font-bold mb-4') }}

    {{ html()->form('PUT', route('teachers.update', $teacher->id))
        ->attribute('enctype', 'multipart/form-data')
        ->class('space-y-4')
        ->open() }}

        @csrf

        {{-- Full Name --}}
        <div>
            {{ html()->label('Full Name', 'name')
                ->class('block text-sm font-medium text-gray-700') }}

            {{ html()->text('name', old('name', $teacher->name))
                ->required()
                ->placeholder('Dr. Kamran Ahmed')
                ->class('w-full border p-2 rounded-lg mt-1') }}
        </div>

        {{-- Email --}}
        <div>
            {{ html()->label('Email Address', 'email')
                ->class('block text-sm font-medium text-gray-700') }}

            {{ html()->email('email', old('email', $teacher->email))
                ->required()
                ->placeholder('kamran@university.edu')
                ->class('w-full border p-2 rounded-lg mt-1') }}
        </div>

        {{-- Phone --}}
        <div>
            {{ html()->label('Phone', 'phone')
                ->class('block text-sm font-medium text-gray-700') }}

            {{ html()->text('phone', old('phone', $teacher->phone))
                ->required()
                ->placeholder('+92')
                ->class('w-full border p-2 rounded-lg mt-1') }}
        </div>

        {{-- Department --}}
        <div>
            {{ html()->label('Department', 'department')
                ->class('block text-sm font-medium text-gray-700') }}

            {{ html()->text('department', old('department', $teacher->department))
                ->required()
                ->placeholder('Computer Science')
                ->class('w-full border p-2 rounded-lg mt-1') }}
        </div>

        {{-- Education --}}
        <div>
            {{ html()->label('Education', 'education')
                ->class('block text-sm font-medium text-gray-700') }}

            {{ html()->text('education', old('education', $teacher->education))
                ->required()
                ->placeholder('MSCS')
                ->class('w-full border p-2 rounded-lg mt-1') }}
        </div>

        {{-- Current Image --}}
        <div>

            {{ html()->label('Current Image')
                ->class('block text-sm font-medium mb-2') }}

            @if($teacher->path)

                <img src="{{ asset('storage/' . $teacher->path) }}"
                    alt="Teacher Image"
                    class="w-24 h-24 object-cover rounded-full border mb-3">

            @else

                <p class="text-gray-500 mb-3">No image uploaded</p>

            @endif

            {{ html()->label('Choose New Image (Optional)', 'image')
                ->class('block text-sm font-medium') }}

            {{ html()->file('image')
                ->accept('image/jpeg,image/png,image/webp')
                ->class('block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-100 file:text-blue-700 file:font-semibold hover:file:bg-blue-200') }}

            <p class="text-xs text-gray-500 mt-3">
                Please select a JPG, PNG or WEBP image.
            </p>

            @error('image')
                <p class="text-red-500">{{ $message }}</p>
            @enderror

        </div>

        {{-- Select Subjects --}}
        <div>

            {{ html()->label('Select Subjects')
                ->class('block text-sm font-medium text-gray-700 mb-2') }}

            <div class="grid grid-cols-2 gap-2 border p-3 rounded-lg max-h-48 overflow-y-auto">

                @foreach($subjects as $subject)

                    <label class="flex items-center space-x-2 text-sm text-gray-700 cursor-pointer">

                        {{ html()->checkbox(
                            'subject_ids[]',
                            in_array(
                                $subject->id,
                                old('subject_ids', $teacher->subjects->pluck('id')->toArray())
                            ),
                            $subject->id
                        )->class('rounded text-blue-600') }}

                        <span>
                            {{ $subject->name }} ({{ $subject->code }})
                        </span>

                    </label>

                @endforeach

            </div>

        </div>

        {{-- Buttons --}}
        <div class="flex justify-end space-x-2 pt-2">

            <a href="{{ route('teachers.index') }}"
                class="px-4 py-2 bg-gray-200 rounded-lg text-sm">
                Cancel
            </a>

            {{ html()->button('Update Teacher')
                ->type('submit')
                ->class('px-4 py-2 bg-green-600 text-white rounded-lg text-sm') }}

        </div>

    {{ html()->form()->close() }}

{{ html()->div()->close() }}

@endsection
