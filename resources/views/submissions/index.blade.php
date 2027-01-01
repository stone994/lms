
@extends('layouts.welcome')

@section('content')

<link rel="stylesheet"
    href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">

<div class="container-fluid pt-4">

    {{-- Page Header --}}
    <div class="flex justify-between items-center mb-3 ml-3">

        <h2 class="text-2xl font-bold">
            Assignment Submission
        </h2>

        <a href="{{ route('submissions.create') }}"
           class="inline-flex items-center px-4 py-2 mr-3 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-md shadow-sm">
            New Submission
        </a>

    </div>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Submission Table --}}
    <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">

        <div class="p-3 overflow-x-auto">

            <table id="submissionTable"
                   class="w-full border-collapse border border-gray-200 mb-0">

                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th>ID</th>
                        <th>Assignment</th>
                        <th>Student</th>
                        <th>File Path</th>
                        <th>Submitted At</th>
                        <th>Marks</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </tr>
                </thead>

            </table>

        </div>

    </div>

</div>

{{-- Scripts --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>

<script>
$(document).ready(function () {

    $('#submissionTable').DataTable({

        processing: true,
        serverSide: true,

        ajax: {
            url: "{{ route('submissions.data') }}",
            type: "GET",

            error: function (xhr, error, thrown) {

                console.log("DataTables Error:", error);

                console.log("HTTP Status:", xhr.status);

                console.log("Laravel Response:", xhr.responseText);

            }
        },

        columns: [

            { data: 'id', name: 'id' },

            {
                data: 'assignment_name',
                name: 'assignment_name',
                defaultContent: '-'
            },

            {
                data: 'student_name',
                name: 'student_name',
                defaultContent: '-'
            },

            {
                data: 'file_path',
                name: 'file_path',
                defaultContent: '-'
            },

            {
                data: 'submitted_at',
                name: 'submitted_at',
                defaultContent: '-'
            },

            {
                data: 'marks',
                name: 'marks',
                defaultContent: '-'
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
