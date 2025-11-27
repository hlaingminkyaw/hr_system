@extends('layouts.layout')
@section('content_header')
    Create Manual Overtime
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
            <form action="{{ route('manual_overtime.store') }}" method="POST">
                @csrf
                <div class="card-body">

                    <div class="row">

                        <div class="col-4">
                            <div class="form-group">
                                <label for="employee_name">Employee Name</label>
                                <select class="form-select select2bs4" name="employee_id" id="" required>
                                    <option value="" selected>Select Employee</option>
        
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}">
                                            {{ $employee->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4">
                            <div class="form-group">
                                <label>Overtime Date</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="far fa-calendar-alt"></i>
                                        </span>
                                    </div>
                                    <input type="date" class="form-control float-right" name="manual_overtime_date" value="" required>
        
                                </div>
                            </div>
                        </div>

                        <div class="col-4">
                            <div class="form-group">
                                <label>Overtime Start Time</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="far fa-calendar-alt"></i>
                                        </span>
                                    </div>
                                    <input type="time" class="form-control float-right" name="manual_overtime_start_time" value="" required>
        
                                </div>
                            </div>
                        </div>

                        <div class="col-4">
                            <div class="form-group">
                                <label>Overtime End Time</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="far fa-calendar-alt"></i>
                                        </span>
                                    </div>
                                    <input type="time" class="form-control float-right" name="manual_overtime_end_time" value="" required>
        
                                </div>
                            </div>
                        </div>

                        
                        
                    </div>

                    <div class="col-4">
                        <div class="form-group">
                            <label for="manual_overtime_reason">Overtime Reason</label>
                            <textarea class="form-control" name="manual_overtime_reason" placeholder="Enter overtime reason" required rows="3" required></textarea>
                        </div>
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
