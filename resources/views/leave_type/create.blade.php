@extends('layouts.layout')
@section('content_header')
    Create Leave Type
@endsection

@section('content')
    <!-- general form elements -->
    <div class="container-fluid">
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        <div class="card card-outline card-primary">
            <!-- form start -->
            <form action="{{ route('leave_type.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="leaveTypeName">Leave Type Name</label>
                        <input type="text" class="form-control" name="leaveTypeName" placeholder="Enter Leave Type name"
                            required>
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
