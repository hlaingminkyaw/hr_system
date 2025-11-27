@extends('layouts.layout')
@section('content_header')
    Creaet Punishment
@endsection
@section('content')
    <!-- general form elements -->
    <div class="container-fluid">
        <div class="card card-outline card-primary">
            <!-- form start -->
            <form action="{{ route('punishment.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="punishmentName">Punishment Name</label>
                        <input type="text" class="form-control" value="{{ old('punishment') }}" name="punishmentName"
                            placeholder="Enter Punishment" required>
                        @error('punishmentName')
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
