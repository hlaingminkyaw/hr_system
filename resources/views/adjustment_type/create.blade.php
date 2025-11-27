@extends('layouts.layout')
@section('content_header')
    Create Adjustment Type
@endsection
@section('content')
    <!-- general form elements -->
    <div class="container-fluid">
        <div class="card card-outline card-primary">
            <!-- form start -->
            <form action="{{ route('adjustment_type.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="adjustment_type">Adjustment Type Name</label>
                        <input type="text" class="form-control" value="{{ old('adjustment') }}" name="adjustment_type"
                            placeholder="Enter Adjustment Type" required>
                        @error('adjustment_type')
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
