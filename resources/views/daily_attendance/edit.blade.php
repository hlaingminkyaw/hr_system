@extends('layouts.layout')
@section('content_header')
    Edit Attendance Data
@endsection
@section('custom-css')
<link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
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
            <form action="{{ route('daily_attendance.update', $employee_attendance->id) }}" method="POST">

                @csrf
                <div class="card-body">
                    <div class="row">

                        <div class="col-4">
                            <div class="form-group">
                                <label for="employee_name">Employee Name</label>
                                <input type="text" class="form-control" value="{{ $employee_attendance->employee->name }}" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4">
                            <div class="form-group">
                                <label>Attendance Date</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="far fa-calendar-alt"></i>
                                        </span>
                                    </div>
                                    <input type="date" class="form-control float-right" name="attendance_date" value="{{ $employee_attendance->attendance_date }}" disabled>
        
                                </div>
                            </div>
                        </div>

                        <div class="col-4">
                            <div class="form-group">
                                <label>Attendance Start Date & Time</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="far fa-calendar-alt"></i>
                                        </span>
                                    </div>
                                    <input type="datetime-local" class="form-control float-right" name="check_in_time" 
                                           value="{{ $employee_attendance->check_in_time ? \Carbon\Carbon::parse($employee_attendance->check_in_time)->format('Y-m-d\TH:i') : '' }}" 
                                           {{ $employee_attendance->check_in_time ? 'readonly' : '' }} required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-4">
                            <div class="form-group">
                                <label>Attendance End Date & Time</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="far fa-calendar-alt"></i>
                                        </span>
                                    </div>
                                    <input type="datetime-local" class="form-control float-right" name="check_out_time" 
                                           value="{{ $employee_attendance->check_out_time ? \Carbon\Carbon::parse($employee_attendance->check_out_time)->format('Y-m-d\TH:i') : '' }}" 
                                           {{ $employee_attendance->check_out_time ? 'readonly' : '' }} required>
                                </div>
                            </div>
                        </div>
  
                    </div>

                    <div class="col-4">
                        <div class="form-group">
                            <label for="manual_overtime_reason">Change Reason</label>
                            <textarea class="form-control" name="change_reason" placeholder="Enter reason to edit this attendance data" required rows="3" required></textarea>
                        </div>
                    </div>
                   
                </div>

                
                <!-- /.card-body -->

                <div class="card-footer bg-light">
                    <button type="submit"
                        class="btn btn-primary float-right text-white">Update</button>
                </div>
            </form>
        </div>
    </div>
    <!-- /.card -->
@endsection

@section('custom-js')
<script src="{{ asset('plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
<!-- bs-custom-file-input -->
<script src="{{ asset('plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
<script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>
<!-- date-range-picker -->
<script src="{{ asset('plugins/moment/moment.min.js') }}"></script>
<script src="{{ asset('plugins/daterangepicker/daterangepicker.js') }}"></script>
<script>
$('.select2bs4').select2({
    theme: 'bootstrap4'
});
</script>

@endsection
