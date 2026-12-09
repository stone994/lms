
@extends('layouts.welcome')

@section('content')

<div class="w-full max-w-7xl mx-auto bg-white p-6 rounded-xl shadow-sm">

    <h2 class="text-xl font-bold mb-4">Create TimeTable</h2>

    {{ html()->form('POST', route('timetables.store'))->open() }}

    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div>
            {{ html()->label('Teacher Allocation', 'allocation_id') }}

            {{ html()->select(
                'allocation_id',
                $allocations->mapWithKeys(function ($allocation) {
                    return [
                        $allocation->id => $allocation->teacher->name
                            . ' - ' . $allocation->subject->name
                            . ' - ' . $allocation->semester->semester_number
                    ];
                })->toArray(),
                old('allocation_id')
            )
            ->placeholder('Select Teacher Allocation')
            ->required()
            ->class('w-full rounded-lg border px-3 py-2') }}

            @error('allocation_id')
                <p class="text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            {{ html()->label('Day', 'day') }}

            {{ html()->select('day', [
                'Monday' => 'Monday',
                'Tuesday' => 'Tuesday',
                'Wednesday' => 'Wednesday',
                'Thursday' => 'Thursday',
                'Friday' => 'Friday',
                'Saturday' => 'Saturday',
                'Sunday' => 'Sunday'
            ], old('day'))
            ->placeholder('Select Day')
            ->required()
            ->class('w-full rounded-lg border px-3 py-2') }}

            @error('day')
                <p class="text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            {{ html()->label('Start Time', 'start_time') }}

            {{ html()->time('start_time', old('start_time'))
                ->required()
                ->class('w-full rounded-lg border px-3 py-2') }}

            @error('start_time')
                <p class="text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            {{ html()->label('End Time', 'end_time') }}

            {{ html()->time('end_time', old('end_time'))
                ->required()
                ->class('w-full rounded-lg border px-3 py-2') }}

            @error('end_time')
                <p class="text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            {{ html()->label('Room', 'room') }}

            {{ html()->text('room', old('room'))
                ->placeholder('Enter room number')
                ->required()
                ->class('w-full rounded-lg border px-3 py-2') }}

            @error('room')
                <p class="text-red-500">{{ $message }}</p>
            @enderror
        </div>

    </div>

    <div class="flex justify-end space-x-2 pt-6">

        <a href="{{ route('timetables.index') }}"
           class="px-4 py-2 bg-gray-200 rounded-lg text-sm">
            Cancel
        </a>

        {{ html()->submit('Save Timetable')
            ->class('px-4 py-2 bg-green-600 text-white rounded-lg text-sm') }}

    </div>

    {{ html()->form()->close() }}

</div>

@endsection
