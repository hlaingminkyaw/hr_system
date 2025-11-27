@extends('layouts.layout')
@section('content_header')
    Creaet Shift
@endsection
@section('content')
    <!-- general form elements -->
    <div class="container-fluid">
        <div class="card card-outline card-primary">
            <!-- form start -->
            <form action="{{ route('shift.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="shiftName">Shift Name</label>
                        <input type="text" class="form-control" name="shiftName"
                            placeholder="Enter Shift Name" required>
                        @error('shiftName')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="checkinTime">Check-in Time</label>
                        <input type="time" class="form-control" name="checkinTime" required>
                        @error('checkinTime')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
            
                    <div class="form-group">
                        <label for="checkoutTime">Check-out Time</label>
                        <input type="time" class="form-control" name="checkoutTime" required>
                        @error('checkoutTime')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <!-- /.card-body -->
            
                <div class="card-footer bg-light">
                    <button type="submit" class="btn btn-primary float-right text-white">Save</button>
                </div>
            </form>
            
        </div>
    </div>
    <!-- /.card -->
@endsection
