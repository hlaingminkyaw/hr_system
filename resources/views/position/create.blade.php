@extends('layouts.layout')
@section('content_header')
    Creaet Position
@endsection
@section('content')
    <!-- general form elements -->
    <div class="container-fluid">
        <div class="card card-outline card-primary">
            <!-- form start -->
            <form action="{{ route('position.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="positionName">Position Name</label>
                        <input type="text" class="form-control" value="{{ old('position') }}" name="positionName"
                            placeholder="Enter Position" required>
                        @error('positionName')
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
