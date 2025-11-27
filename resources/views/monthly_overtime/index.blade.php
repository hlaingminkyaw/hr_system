@extends('layouts.layout')
@section('content_header')
Monthly Overtime
@endsection
@section('custom-css')
<link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
@endsection
@section('content')
<div class="container-fluid">
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
    @if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif
    
    <div class="col-12">
        <div class="card card-primary">
            
            <form action="{{ route('monthly_overtime.report') }}" method="GET">
                <div class="card-body">

                    <div class="row">

                        <div class="col-3">
                            <div class="form-group">
                                <label for="employee_name">Employee Name</label>
                                <select class="form-select select2bs4" name="employee_card_no" id="">
                                    <option value="" {{ request()->get('employee_card_no') == '' ? 'selected' : '' }}>Select Employee</option>
                                    <option value="all" {{ request()->get('employee_card_no') == 'all' ? 'selected' : '' }}>အားလုံးကိုရွေးချယ်မည်</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->employee_card_no }}" 
                                                {{ request()->get('employee_card_no') == $employee->employee_card_no ? 'selected' : '' }}>
                                            {{ $employee->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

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
                                        value="{{ request()->get('dateRange') }}" required>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card-footer bg-light">
                    <button type="submit" class="btn btn-primary float-left text-white">Find</button>
                </div> 
            </form>
        </div>
        
        {{-- <div class="card card-outline card-primary">
            
            
            <div class="card-header">

                <div class="row">
                    <div class="col-lg-4">
                        <form action="{{ route('assign_shift.store') }}?year_month={{ request('year_month') }}" method="POST">
                            @csrf
                            <button class="btn btn-success" name="" value="">
                                <i class="fas fa-file-excel"></i> Generate Monthly Shift
                            </button>
                        </form>
                    </div>
                    
                </div>
                
                
            </div>
            
            <div class="card-body table-responsive">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Staff Card No</th>
                            <th>Office Name</th>
                            <th>Department Name</th>
                            <th>Position</th>
                            <th>Month</th>
                           <th>Shift</th>
                          
                        </tr>
                    </thead>
                    <tbody>

                        
                        @foreach ($shifts as $index => $shift)


                        <tr>
                            <td>{{ $index + 1 + ($shifts->currentPage() - 1) * $shifts->perPage() }}</td>
                            <td>
                                {{ $shift->employee->name }}
                                
                            </td>
                            
                            <td>{{ $shift->employee->employee_card_no }}</td>
                            <td>
                                {{ $shift->employee->employeeHistory->positionHistory->office->office_name }}
                            </td>
                            <td>{{ $shift->employee->employeeHistory->positionHistory->department->department_name }}</td>
                            <td>{{ $shift->employee->employeeHistory->positionHistory->position->position_name}}</td>

                            @php
                                $year_month = DateTime::createFromFormat('Ym', $shift->year_month);
                            @endphp

                            <td>{{ $year_month->format('Y-m') }}</td>
                            
                            <td>{{ optional($shift->shift)->shift_name }}</td>
                            <td>
                                
                                  <a href="{{ route('assign_shift.edit', $shift->id) }}"
                                    class="btn btn-sm btn-info">
                                    <i class="fas fa-edit"></i> Edit</a>
                               
                               
                            </td>
                           
                            
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="d-flex justify-content-end">
                    {{ $shifts->links('pagination::bootstrap-4') }}
                </div>
            </div>
            <!-- /.card-body -->
        </div> --}}
        
        <!-- /.card -->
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
$('#date_range').daterangepicker({
    startDate: moment().subtract(1, 'days'), // Set the start date to yesterday
    endDate: moment().subtract(1, 'days'), // Set the end date to yesterday as well
    maxDate: moment().subtract(1, 'days') // Restrict the selection up to yesterday's date
});

//end doc row
</script>
@endsection