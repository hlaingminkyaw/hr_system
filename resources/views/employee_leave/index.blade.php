@extends('layouts.layout')
@section('content_header')
Employee Leave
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
            
            <form action="{{ route('employee_leave.index') }}" method="GET">
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-3">
                            <div class="form-group">
                                <label for="employee_name">Employee Name</label>
                                <select class="form-select select2bs4" name="employee_name">
                                    <option value="" {{ request()->get('employee_name') == '' ? 'selected' : '' }}>Select Employee</option>
                                    <option value="all" {{ request()->get('employee_name') == 'all' ? 'selected' : '' }}>All</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}" {{ request()->get('employee_name') == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
            
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Date Range</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="far fa-calendar-alt"></i>
                                        </span>
                                    </div>
                                    <input type="text" name="date_range" class="form-control float-right" id="date_range" value="{{ request()->get('date_range') }}" required>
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
        @if($employee_leaves)
        <div class="card card-outline card-primary">
            
            <div class="card-body table-responsive">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Office Name</th>
                            <th>Department Name</th>
                            <th>Position</th>
                            <th>Leave Date</th>
                           <th>Action</th>
                          
                        </tr>
                    </thead>
                    <tbody>

                        
                        @foreach ($employee_leaves as $index => $leave)


                        <tr>
                            <td>{{ $index + 1 + ($employee_leaves->currentPage() - 1) * $employee_leaves->perPage() }}</td>
                            <td>
                                {{ $leave->employeeInfo->name }}
                                
                            </td>
                            
                            
                            <td>
                                {{ $leave->employeeInfo->employeeHistory->positionHistory->office->office_name }}
                            </td>
                            <td>{{ $leave->employeeInfo->employeeHistory->positionHistory->department->department_name }}</td>
                            <td>{{ $leave->employeeInfo->employeeHistory->positionHistory->position->position_name}}</td>

                            
                            <td>{{ $leave->leave_date }}</td>
                            
                            <td>
                                <a href="#" class="btn btn-sm btn-danger"
                                            onclick="event.preventDefault(); if(confirm('Are you sure you want to delete this leave?')) { document.getElementById('del-{{ $leave->id }}').submit(); }">
                                            <i class="fas fa-trash"></i> Delete</a>
                            
                                <form action="{{ route('employee_leave.destroy', $leave->id) }}" method="POST"
                                    id="del-{{ $leave->id }}">
                                    @method('DELETE')
                                    @csrf
                                </form>
                               
                            </td>
                           
                            
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="d-flex justify-content-end">
                    {{ $employee_leaves->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
            </div>
            <!-- /.card-body -->
        </div>

        @endif
        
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



$(document).ready(function() {
    // Get date_range from the URL
    const urlParams = new URLSearchParams(window.location.search);
    const dateRange = urlParams.get('date_range');

    // Set the date range input value if dateRange exists
    if (dateRange) {
        $('#date_range').val(dateRange);
    }
});

//end doc row
</script>
@endsection