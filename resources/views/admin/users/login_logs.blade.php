@extends('admin.layouts.app')

@section('css')
    <link href="{{ asset('public/admin/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ asset('public/admin/css/dataTables.bootstrap4.min.css') }}" rel="styleshe">
    <style>
        .table td,
        .table th {
            white-space: inherit !important;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">User <b>{{ $user->uq_number }}</b>'s Login Logs</h1>
        </div>

        <div class="content-wrapper">
            <div class="card">
                <div class="card-head px-4 pt-3">
                    <a class="btn btn-success" href="{{ route('admin.users.loginLogCSV', $user->id) }}">Export CSV</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped text-center align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Location</th>
                                    <th>Latitude</th>
                                    <th>Longitude</th>
                                    <th>Create Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        // $(function() {
        var table = $('.table').DataTable({
            deferRender: true,
            processing: true,
            serverSide: true,
            retrieve: true,
            order: [
                [4, 'asc']
            ],
            ajax: "{{ route('admin.users.loginLogList', $user->id) }}",
            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'location',
                    name: 'location',
                },
                {
                    data: 'latitude',
                    name: 'latitude',
                },
                {
                    data: 'longitude',
                    name: 'longitude',
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                    width: '100px'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                },
            ],
            fixedColumns: true
        });

        function deleteData(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ url('admin/users/login-logs') }}/" + id,
                        type: 'DELETE',
                        data: {
                            '_token': "{{ csrf_token() }}",
                            'id': id
                        },
                        success: function(data) {
                            table.ajax.reload();
                        },
                        error: function(error) {
                            console.log(error);
                        }
                    })
                }
            })
        }
    </script>
@endsection
