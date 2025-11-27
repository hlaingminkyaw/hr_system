@extends('layouts.layout')
@section('content_header')
    Creaet Adjustment Type
@endsection
@section('content')
    <!-- general form elements -->
    <div class="container-fluid">
        <div class="card card-outline card-primary">
            <!-- form start -->
            <form action="{{ route('adjustment_type.update',$adjustment_type->id) }}" method="POST">
                @method('PUT')
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="adjustment_type">Adjustment Type Name</label>
                        <input type="text" class="form-control" value="{{ $adjustment_type->adjustment_type_name }}" name="adjustment_type"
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
