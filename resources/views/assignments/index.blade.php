
@extends('layouts.welcome')

@section('content')

<link rel="stylesheet"
    href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">

<div class="container-fluid pt-4">

    <div class="flex justify-between items-center mb-3 ml-3">
        <h2 class="text-2xl font-bold">Assignments</h2>

        <a href="{{ route('assignments.create') }}"
           class="inline-flex items-center px-4 py-2 mr-3 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-md shadow-sm">
            New Assignment
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">

        <div class="p-3">

            <table id="assignmentTable"
                class="w-full border-collapse border border-gray-200 mb-0">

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

        </div>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>

<script>
$(document).ready(function () {

    $('#assignmentTable').DataTable({

        processing: true,
        serverSide: true,

        ajax: {
            url: "{{ route('assignments.data') }}",
            type: "GET",
            error: function (xhr, error, thrown) {
                console.log("Ajax Error:", error);
                console.log("Status:", xhr.status);
                console.log("Response:", xhr.responseText);
            }
        },

        columns: [
            {
                data: 'id',
                name: 'id'
            },
            {
                data: 'subject.name',
                name: 'subject.name',
                defaultContent: '-'
            },
            {
                data: 'teacher.name',
                name: 'teacher.name',
                defaultContent: '-'
            },
            {
                data: 'title',
                name: 'title'
            },
            {
                data: 'description',
                name: 'description',
                defaultContent: '-'
            },
            {
                data: 'due_date',
                name: 'due_date',
                defaultContent: '-'
            },
            {
                data: 'total_marks',
                name: 'total_marks'
            },
            {
                data: 'edit',
                name: 'edit',
                orderable: false,
                searchable: false
            },
            {
                data: 'delete',
                name: 'delete',
                orderable: false,
                searchable: false
            }
        ]

    });

});
</script>

@endsection
