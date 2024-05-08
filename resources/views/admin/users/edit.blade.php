@extends('admin.layouts.app')

@section('css')
@endsection

@section('navbar')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
            <li class="breadcrumb-item text-sm" aria-current="page">
                <a class="opacity-5 text-dark" href="{{ route('admin.dashboard') }}">Dashboard</a>
            </li>
            <li class="breadcrumb-item text-sm text-dark" aria-current="page">
                <a class="opacity-5 text-dark" href="{{ route('admin.users.index') }}">News</a>
            </li>
            <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Edit news</li>
        </ol>
        <h6 class="font-weight-bolder mb-0">News</h6>
    </nav>
@endsection

@section('content')
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Users</h1>
        </div>
        <div class="content-wrapper">
            <div class="row">
                <div class="col-md-6 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <form class="customForm forms-sample" action="{{ route('admin.users.update', $data->id) }}"
                                method="POST" enctype="multipart/form-data" redirectUrl="{{ route('admin.users.index') }}">
                                @csrf
                                @method('put')
                                <input type="hidden" name="id" value="{{ $data->id }}">
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        value="{{ $data->name }}">
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="text" class="form-control" id="email" name="email"
                                        value="{{ $data->email }}">
                                </div>
                                <div class="form-group">
                                    <label for="mobile">Mobile</label>
                                    <input type="text" class="form-control" id="mobile" name="mobile"
                                        value="{{ $data->mobile }}">
                                </div>
                                <div class="form-group">
                                    <label for="location">Location</label>
                                    <textarea name="location" id="location" class="form-control" name="location">{{ $data->location }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <input type="text" class="form-control" id="password" name="password"
                                        value="">
                                </div>
                                <div class="form-group">
                                    <label for="password">Is Active</label>
                                    <input type="checkbox" class="mt-2 ml-2" value="true" name="is_active"
                                        @if ($data->is_active) {{ 'checked' }} @endif>
                                </div>
                                <button type="submit" class="btn btn-primary mr-2">Submit</button>
                                <a href="{{ route('admin.users.index') }}" class="btn btn-light">Cancel</a>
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
