
@extends('layouts.welcome')

@section('content')

<link rel="stylesheet"
    href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">

<link rel="stylesheet"
    href="https://cdn.datatables.net/buttons/3.2.5/css/buttons.dataTables.min.css">

{{ html()->div()->class('container-fluid pt-4')->open() }}

    {{ html()->div()->class('flex justify-between items-center mb-3 ml-3')->open() }}

        <h2 class="text-2xl font-bold">Attendance</h2>

        {{ html()->a(route('attendances.create'),'New Attendance')
            ->class('inline-flex items-center px-4 py-2 mr-3 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-md shadow-sm') }}

    {{ html()->div()->close() }}

    @if(session('success'))
        {{ html()->div(session('success'))
            ->class('bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4') }}
    @endif

    {{ html()->div()->class('bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden') }}

        {{ html()->div()->class('p-0')->open() }}

            <table id="attendanceTable"
                class="w-full border-collapse border border-gray-200 mb-0">

                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th>ID</th>
                        <th>Enrollments</th>
                        <th>Subjects</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

            </table>

        {{ html()->div()->close() }}

    {{ html()->div()->close() }}

{{ html()->div()->close() }}

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>

<script src="https://cdn.datatables.net/buttons/3.2.5/js/dataTables.buttons.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

<script src="https://cdn.datatables.net/buttons/3.2.5/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.5/js/buttons.print.min.js"></script>

<script>

    $(document).ready(function () {

        $('#attendanceTable').DataTable({

            processing: true,
            serverSide: true,

            ajax: "{{ route('attendances.data') }}",
            pageLength: 10,

    lengthMenu: [10, 25, 50, 100],

    searching: true,

    ordering: true,

    stateSave: true,

            layout: {
                topStart: {
                    buttons: [
                        {
                            extend: 'copyHtml5',
                            text: 'Copy'
                            
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV'
                        },
                        {
    text: 'Refresh',
    action: function (e, dt) {
        dt.ajax.reload(null, false);
    }
},
                        {
                            extend: 'excelHtml5',
                            text: 'Excel'
                        },
                        {
                            extend: 'pdfHtml5',
                            text: 'PDF'
                        },
                        {
                            extend: 'print',
                            text: 'Print'
                        }
                    ]
                }
            },

            columns: [
                { data: 'id', name: 'id' },
                { data: 'enrollment_name', name: 'enrollment' },
                {
                    data: 'subject_names',
                    name: 'subjects',
                    orderable: false,
                    searchable: false
                },
                { data: 'date', name: 'date' },
                { data: 'status', name: 'status' }
            ]

        });

    });

</script>

@endsection