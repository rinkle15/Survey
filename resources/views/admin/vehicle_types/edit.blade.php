@extends('admin.layouts.app')

@section('css')
@endsection


@section('content')
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Edit Vehicle Type</h1>
        </div>
        <div class="content-wrapper">
            <div class="row">
                <div class="col-md-6 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <form class="customForm forms-sample"
                                action="{{ route('admin.vehicle-types.update', $data->id) }}" method="POST"
                                enctype="multipart/form-data" redirectUrl="{{ route('admin.vehicle-types.index') }}">
                                @csrf
                                @method('put')
                                <input type="hidden" name="id" value="{{ $data->id }}">
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        value="{{ $data->name }}">
                                </div>
                                <div class="form-group">
                                    <label for="icon">Icon</label>
                                    <input type="file" class="form-control" id="icon" name="icon">
                                    @if ($data->icon_url)
                                        <img src="{{ $data->icon_url }}" class="mt-2" width="200">
                                    @endif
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
