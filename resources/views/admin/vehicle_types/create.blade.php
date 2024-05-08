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
            <h1 class="h3 mb-0 text-gray-800">Add Vehicle Type</h1>
        </div>

        <div class="content-wrapper">
            <div class="row">
                <div class="col-md-6 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <form class="customForm forms-sample" action="{{ route('admin.vehicle-types.store') }}"
                                method="POST" enctype="multipart/form-data"
                                redirectUrl="{{ route('admin.vehicle-types.index') }}">
                                @csrf
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input type="text" class="form-control" id="name" name="name">
                                </div>
                                <div class="form-group">
                                    <label for="email">Icon</label>
                                    <input type="file" class="form-control" id="icon" name="icon">
                                </div>
                                <button type="submit" class="btn btn-primary mr-2">Submit</button>
                                <a href="{{ route('admin.vehicle-types.index') }}" class="btn btn-light">Cancel</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ asset('public/admin/js/formSubmit.js') }}"></script>
@endsection
