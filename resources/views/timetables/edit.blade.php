@extends('layouts.welcome') 

@section('content')


    {{ html->div()->class('w-full max-w-7xl mx-auto bg-white p-6 rounded-xl shadow-sm')->open() }}

    <h2 class="text-xl font-bold mb-4">Time Table</h2>
            {{ html()->form('PUT', route('timetables.update', $timetable->id))->open() }}
            {{ html()->div()->class('grid grid-cols-1 md:grid-cols-2 gap-6')->open() }}
            
    {{ html()->div()->open() }}

        {{ html()->label('Teacher', 'teacher_id')
                ->class('block text-sm font-medium text-gray-700 mb-1') }}

       {{ html()->select(
                'teacher_id',
                $teachers->pluck('name', 'id')->toArray(),
                old('teacher_id', $timetable->teacher_id)
            )
            ->placeholder('Select Teacher')
            ->class('w-full rounded-lg border-gray-300 border px-3 py-2 text-sm text-gray-700 bg-white shadow-sm') }}
{{ html()->div()->close() }}

        <div>
        {{ html()->label('Day','day') }}
        {{ html()->select('day',[
             'Monday' => 'Monday',
                'Tuesday' => 'Tuesday',
                'Wednesday' => 'Wednesday',
                'Thursday' => 'Thursday',
                'Friday' => 'Friday',
                'Saturday' => 'Saturday',
                'Sunday' => 'Sunday'
        ])
        ->placeholder('Select Day')
        ->class('w-full rounded-lg border px-3 py-2') }}
    </div>

   {{html()->div()->open()}}

        {{ html()->label('Start Date', 'start_date')
                ->class('block text-sm font-medium text-gray-700 mb-1') }}

            
            ->class('w-full rounded-lg border-gray-300 border px-3 py-2 text-sm text-gray-700 bg-white shadow-sm') }}

   {{html()->div()->close()}}
   
        {{ html()->label('End Date', 'end_date')
                ->class('block text-sm font-medium text-gray-700 mb-1') }}

            
            ->class('w-full rounded-lg border-gray-300 border px-3 py-2 text-sm text-gray-700 bg-white shadow-sm') }}

   {{html()->div()->close()}}
   
        {{ html()->label('Room', 'room')
                ->class('block text-sm font-medium text-gray-700 mb-1') }}

            
            ->class('w-full rounded-lg border-gray-300 border px-3 py-2 text-sm text-gray-700 bg-white shadow-sm') }}

   {{html()->div()->close()}}

   {{html()->div()->close()}}


                {{ html()->div()->class('flex justify-end space-x-2 pt-2') }}
                {{ html()->a(
            route('timetables.index'),
            'Cancel'
        )->class('px-4 py-2 bg-gray-200 rounded-lg text-sm') }}

        {{ html()->submit('Update TimeTable')
            ->class('px-4 py-2 bg-green-600 text-white rounded-lg text-sm') }}
   {{html()->div()->close()}}
    {{ html()->form()->close() }}
   {{html()->div()->close()}}
@endsection