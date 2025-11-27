@extends('layouts.layout')
@section('content_header')
Calculate Overtime
@endsection
@section('custom-css')
<link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
@endsection
@section('content')
<div class="container-fluid">
    {{-- @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif --}}
    @if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif

    @if(session('has_null_attendance'))
    <div class="alert alert-danger">
        
        <a href="{{ url('/download-excel') }}" target="_blank" style="color: black">Download Excel</a>

    </div>
    @endif
    
    <div class="col-12">
        <div class="card card-primary">
            
            <form action="{{ route('monthly_overtime.calculate') }}" method="GET">
                <div class="card-body">

                    <div class="row">

                        {{-- <div class="col-3">
                            <div class="form-group">
                                <label for="employee_name">Employee Name</label>
                                <select class="form-select select2bs4" name="employee_card_no" id="" >
                                    <option value="" selected>Select Employee</option>
                                    <option value="all" selected>အားလုံးကိုရွေးချယ်မည်</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->employee_card_no }}">
                                            {{ $employee->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div> --}}

                        <div class="col-lg-3">

                            <div class="col form-group">
                                <label>Date Arrange</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="far fa-calendar-alt"></i>
                                        </span>
                                    </div>
                                    <input type="text" name="date_range" class="form-control float-right" id="date_range"
                                        required>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card-footer bg-light">
                    <button type="submit" class="btn btn-primary float-left text-white">Calculate</button>
                </div> 
            </form>
        </div>
         
    </div>
</div>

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
$('#date_range').daterangepicker();

//end doc row
</script>
@endsection