@extends('layouts.layout')
@section('content_header')
Employee Absence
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
            
            <form action="{{ route('employee_absence.index') }}" method="GET">
                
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
        @if($employee_absences)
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
                            <th>Absence Date</th>
                           <th>Action</th>
                          
                        </tr>
                    </thead>
                    <tbody>

                        
                        @foreach ($employee_absences as $index => $absence)


                        <tr>
                            <td>{{ $index + 1 + ($employee_absences->currentPage() - 1) * $employee_absences->perPage() }}</td>
                            <td>
                                {{ $absence->employee->name }}
                                
                            </td>
                            
                            
                            <td>
                                {{ $absence->employee->employeeHistory->positionHistory->office->office_name }}
                            </td>
                            <td>{{ $absence->employee->employeeHistory->positionHistory->department->department_name }}</td>
                            <td>{{ $absence->employee->employeeHistory->positionHistory->position->position_name}}</td>

                            
                            <td>{{ $absence->absence_date }}</td>
                            
                            @if($absence->is_replacement == "0")
                                <td>
                                    <!-- Change to Leave Button -->
                                    <a href="#" class="btn btn-sm btn-secondary change-to-leave" data-id="{{ $absence->id }}">
                                        <i class="fas fa-sign-in-alt"></i> Change to Leave
                                    </a>
                                
                                    <!-- Change to Shift Replacement Button -->
                                    <a href="#" class="btn btn-sm btn-primary change-to-shift" data-id="{{ $absence->id }}">
                                        <i class="fas fa-exchange-alt"></i> Change to Shift Replacement
                                    </a>
                                    
                                    <!-- Form for Changing Absence to Leave -->
                                    <form action="{{ route('leave_management.change_absence_to_leave', $absence->id) }}" method="POST"
                                          id="move-to-leave-{{ $absence->id }}">
                                        @csrf
                                    </form>
                                    
                                    <!-- Form for Changing Absence to Shift Replacement -->
                                    <form action="{{ route('leave_management.change_absence_to_shift', $absence->id) }}" method="POST"
                                          id="move-to-shift-{{ $absence->id }}">
                                        @csrf
                                    </form>
                                </td>
                            
                            @else
                                <td><button class="btn btn-success" readonly>It is replaced</button></td>
                            @endif
                            
                           
                            
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="d-flex justify-content-end">
                    {{ $employee_absences->appends(request()->query())->links('pagination::bootstrap-4') }}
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

    $('.change-to-leave').on('click', function(e) {
            e.preventDefault();
            let absenceId = $(this).data('id');
            
            if (confirm("Are you sure you want to change this absence to leave?")) {
                $('#move-to-leave-' + absenceId).submit();
            }
        });

        // Confirmation for Change to Shift Replacement
        $('.change-to-shift').on('click', function(e) {
            e.preventDefault();
            let absenceId = $(this).data('id');
            
            if (confirm("Are you sure you want to change this absence to shift replacement?")) {
                $('#move-to-shift-' + absenceId).submit();
            }
        });
});

//end doc row
</script>
@endsection