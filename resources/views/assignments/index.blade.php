@extends('layouts.welcome')
@section('content')
    <link rel="stylesheet"
    href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">
    {{ html()->div()->class('container-fluid pt-4')->open() }}

    {{ html()->div()->class('flex justify-between items-center mb-3 ml-3')->open() }}

<h2 class="text-2xl font-bold">
    Assignment
</h2>
    {{ html()->a(route('assignments.create'),'New Assignment')->class('inline-flex items-center px-4 py-2 mr-3 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-md shadow-sm') }}

    {{ html()->div()->close() }}

    @if (session('success'))
        {{ html()->div(session('success'))->class('bg-green-100 border-green-400 text-green-700 px-4 py-3 rounded mb-4') }}
    @endif

    {{ html()->div()->class('bg-white shadow-sm rounded-lg border border-grey-200 overflow-hidden') }}

    {{ html()->div()->class('p-0')->open() }}

    <table id="assignmentTable" class="w-full border-collapse border border-grey-200 mb-0">

        <thead class="bg-gray-800 text-white">
            <tr>
                <th>ID</th>
                <th>Subject</th>
                <th>Teacher</th>
                <th>Title</th>
                <th>Description</th>
                <th>Due Date</th>
                <th>Total Marks</th>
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

    $('#assignmentTable').DataTable({

        processing: true,
        serverSide: true,

        ajax: "{{ route('assignments.data') }}",

        columns: [

            { data: 'id', name: 'id' },

            { data: 'subject_name', name: 'subject.name' },

            { data: 'teacher_name', name: 'teacher.name' },

            { data: 'title', name: 'title' },

            { data: 'description', name: 'description' },

            { data: 'due_date', name: 'due_date' },

            { data: 'total_marks', name: 'total_marks' },

            {
                data: 'edit',
                name: 'edit',
                render: function (data) {
                    return `<a href="${data}"
                        class="bg-blue-600 text-white px-3 py-2 rounded-lg">
                        Edit
                    </a>`;
                },
                orderable: false,
                searchable: false
            },

            {
                data: 'delete',
                name: 'delete',
                render: function (data) {
                    return `
                        <form action="${data}" method="POST"
                            onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="bg-red-600 text-white px-3 py-2 rounded-lg">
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