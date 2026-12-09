
@extends('layouts.welcome')

@section('content')
<link rel="stylesheet"
    href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">
{{ html()->div()->class('container-fluid pt-4')->open() }}

   
        {{ html()->div()->class('flex justify-between items-center mb-3 ml-3')->open() }}

        <h2 class="text-2xl font-bold">Time Table</h2>
{{ html()->a(route('timetables.create'),'New TimeTable')->class('inline-flex items-center px-4 py-2 mr-3 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-md shadow-sm') }}
        
  {{html()->div()->close()}}

    @if(session('success'))
        {{ html()->div(session('success'))
            ->class('bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4') }}
    @endif

{{ html()->div()->class('bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden') }}

        {{ html()->div()->class('p-0')->open() }}

            <table id="timeTable" class="w-full border-collapse border border-gray-200 mb-0">

                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th>ID</th>
                        <th>Teacher</th>
                        <th>Day</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Room</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </tr>
                </thead>

                
            </table>
         {{ html()->div()->close() }}

    {{ html()->div()->close() }}

{{ html()->div()->close() }}
      

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
<script>

$(document).ready(function () {

    $('#timeTable').DataTable({
        processing: true,
        serverSide: true,

        ajax: "{{ route('timetables.data') }}",

        columns: [
            {data: 'id'},
            {data: 'teacher'},
            {data: 'day'},
            {data: 'start_time'},
            {data: 'end_time'},
            {data: 'room'},

            {
                data: 'edit',
                name: 'edit',
                render: function(data) {
                    return `<a href="${data}" class="bg-slate-600 text-white px-3 py-2 rounded-lg">Edit</a>`;
                },
                orderable: false,
                searchable: false
            },

            {
                data: 'delete',
                name: 'delete',
                render: function(data) {
                    return `
                        <form action="${data}" method="POST"
                            onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-600 text-white px-3 py-2 rounded-lg">
                                Delete
                            </button>
                        </form>
                    `;
                },
                orderable: false,
                searchable: false
            }

        ]
    });

});

</script>
@endsection