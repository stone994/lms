
@extends('layouts.welcome')

@section('content')

<link rel="stylesheet"
    href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">

{{ html()->div()->class('container-fluid pt-4')->open() }}

{{-- Page Header --}}
{{ html()->div()->class('flex justify-between items-center mb-3 ml-3')->open() }}

<h2 class="text-2xl font-bold">
    Assignment Submission
</h2>

<a href="{{ route('submissions.create') }}"
   class="inline-flex items-center px-4 py-2 mr-3 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-md shadow-sm">
    New Submission
</a>

{{ html()->div()->close() }}

{{-- Success Message --}}
@if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

{{-- Table --}}
{{ html()->div()->class('bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden')->open() }}

{{ html()->div()->class('p-0 overflow-x-auto')->open() }}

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

{{ html()->div()->close() }}

{{ html()->div()->close() }}

{{ html()->div()->close() }}

{{-- Scripts --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>

<script>
    $(document).ready(function () {

        $('#submissionTable').DataTable({

            processing: true,
            serverSide: true,

            ajax: "{{ route('submissions.data') }}",

            columns: [
    { data: 'id', name: 'id' },
    { data: 'assignment_name', name: 'assignment_name' },
    { data: 'student_name', name: 'student_name' },
    { data: 'file_path', name: 'file_path' },
    { data: 'submitted_at', name: 'submitted_at' },
    { data: 'marks', name: 'marks' },

    {
        data: 'edit',
        name: 'edit',
        render: function(data) {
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
        render: function(data) {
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
