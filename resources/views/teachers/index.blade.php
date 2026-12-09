
@extends('layouts.welcome')

@section('content')

<link rel="stylesheet"
    href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">

{{ html()->div()->class('container-fluid pt-4')->open() }}

    {{-- Heading and Add Button --}}
    {{ html()->div()->class('flex justify-between items-center mb-3 ml-3')->open() }}

        {{ html()->element('h2', 'Teacher Management')
            ->class('text-2xl font-bold') }}

        <a href="{{ route('teachers.create') }}"
            class="inline-flex items-center px-4 py-2 mr-3 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-md shadow-sm transition-colors">

            <i class="fas fa-plus mr-2"></i> Add New Teacher

        </a>

    {{ html()->div()->close() }}

    {{-- Success Message --}}
    @if(session('success'))

        {{ html()->div(session('success'))
            ->class('bg-green-100 text-green-800 p-3 rounded mb-4') }}

    @endif

    {{-- Table Container --}}
    {{ html()->div()->class('bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden')->open() }}

        {{ html()->div()->class('p-0')->open() }}

            <table id="teachersTable"
                class="w-full border-collapse border border-gray-200 mb-0">

                <thead class="bg-gray-800 text-white">

                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone No</th>
                        <th>Department</th>
                        <th>Education</th>
                        <th>Upload Image</th>
                        <th>Subjects</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </tr>

                </thead>

                <tbody></tbody>

            </table>

        {{ html()->div()->close() }}

    {{ html()->div()->close() }}

{{ html()->div()->close() }}


{{-- jQuery --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

{{-- DataTables --}}
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>

<script>

    $(document).ready(function(){

        $('#teachersTable').DataTable({

            processing: true,

            serverSide: true,

            ajax: "{{ route('teachers.data') }}",

            columns: [

                { data: 'id', name: 'id' },

                { data: 'name', name: 'name' },

                { data: 'email', name: 'email' },

                { data: 'phone', name: 'phone' },

                { data: 'department', name: 'department' },

                { data: 'education', name: 'education' },

                {{-- Teacher Image --}}
                {
                    data: 'image',
                    name: 'path',

                    render: function(data) {

                        return data
                            ? `<img src="${data}" class="w-16 h-16 rounded-full object-cover">`
                            : 'No image';
                    },

                    orderable: false,
                    searchable: false
                },

                {{-- Subjects --}}
                {
                    data: 'subjects',
                    name: 'subjects',
                    orderable: false,
                    searchable: true
                },

                {{-- Edit --}}
                {
                    data: 'edit',
                    name: 'edit',

                    render: function(data) {

                        return `
                            <a href="${data}"
                                class="bg-slate-600 text-white px-3 py-2 rounded-lg">
                                Edit
                            </a>
                        `;
                    },

                    orderable: false,
                    searchable: false
                },

                {{-- Delete --}}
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
