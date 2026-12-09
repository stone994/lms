
@extends('layouts.welcome')

@section('content')

{{ html()->div()->class('w-full max-w-7xl mx-auto bg-white p-6 rounded-xl shadow-sm')->open() }}

    {{ html()->element('h2', 'Edit Subject')->class('text-xl font-bold mb-4') }}

    {{ html()->form('PUT', route('subjects.update', $subject->id))
        ->class('space-y-4')
        ->open() }}

        <div>
            {{ html()->label('Name', 'name')
                ->class('block text-sm font-medium text-gray-700') }}

            {{ html()->text('name', old('name', $subject->name))
                ->required()
                ->placeholder('Intro to CS')
                ->class('w-full border p-2 rounded-lg mt-1') }}
        </div>

        <div>
            {{ html()->label('Course Code', 'code')
                ->class('block text-sm font-medium text-gray-700') }}

            {{ html()->text('code', old('code', $subject->code))
                ->required()
                ->placeholder('CS202')
                ->class('w-full border p-2 rounded-lg mt-1') }}
        </div>

        <div>
            {{ html()->label('Credit Hour', 'credit_hour')
                ->class('block text-sm font-medium text-gray-700') }}

            {{ html()->number('credit_hour', old('credit_hour', $subject->credit_hour))
                ->required()
                ->placeholder('3')
                ->class('w-full border p-2 rounded-lg mt-1') }}
        </div>

        <div class="flex justify-end space-x-2 pt-2">

            <a href="{{ route('subjects.index') }}"
                class="px-4 py-2 bg-gray-200 rounded-lg text-sm">
                Cancel
            </a>

            {{ html()->button('Update Subject')
                ->type('submit')
                ->class('px-4 py-2 bg-green-600 text-white rounded-lg text-sm') }}

        </div>

    {{ html()->closeForm() }}

{{ html()->div()->close() }}

@endsection
