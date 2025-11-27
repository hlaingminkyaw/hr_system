@extends('layouts.layout')
@section('content_header')
    Edit Shift
@endsection
@section('content')
    <!-- general form elements -->
    <div class="container-fluid">
        <div class="card card-outline card-primary">
            <!-- form start -->
            <form action="{{ route('shift.update', $shift->id) }}" method="POST">
                @method('PUT')
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="shiftName">Shift Name</label>
                        <input type="text" class="form-control" name="shiftName"
                            placeholder="Enter Shift Name" value={{ $shift->shift_name }} required>
                        @error('shiftName')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="checkInTime">Check-in Time</label>
                        <input type="time" class="form-control" name="checkInTime" value="{{ $shift->check_in_time }}" required>
                        @error('checkInTime')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
            
                    <div class="form-group">
                        <label for="checkOutTime">Check-out Time</label>
                        <input type="time" class="form-control" name="checkOutTime" value="{{ $shift->check_out_time }}" required>
                        @error('checkOutTime')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <!-- /.card-body -->
            
                <div class="card-footer bg-light">
                    <button type="submit" class="btn btn-primary float-right text-white">Update</button>
                </div>
            </form>
            
        </div>
    </div>
    <!-- /.card -->
@endsection
