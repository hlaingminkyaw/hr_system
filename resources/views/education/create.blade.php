@extends('layouts.layout')
@section('content_header')
    Creaet Education
@endsection
@section('content')
    <!-- general form elements -->
    <div class="container-fluid">
        <div class="card card-outline card-primary">
            <!-- form start -->
            <form action="{{ route('education.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="educationName">Education Name</label>
                        <input type="text" class="form-control" value="{{ old('education') }}" name="educationName"
                            placeholder="Enter Education" required>
                        @error('educationName')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <!-- /.card-body -->

                <div class="card-footer bg-light">
                    <button type="submit"
                        class="btn btn-primary float-right text-white">Save</button>
                </div>
            </form>
        </div>
    </div>
    <!-- /.card -->
@endsection
