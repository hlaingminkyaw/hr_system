@extends('layouts.layout')
@section('content_header')
List of Employees 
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
            <form action="{{ route('employee.index') }}" method="GET">
                <div class="card-body">
                    <div class="row">
                        {{-- <div class="col">
                            <div class="form-group">
                                <label for="employeeCardNo">Search with Employee Card No</label>
                                <input type="text" class="form-control" value="{{request()->get('employeeCardNo')}}"
                                    name="employeeCardNo" placeholder="Enter employee card no">
                            </div>
                        </div> --}}

                        
                        <div class="col-3">
                            <div class="form-group">
                                <label for="employee_name">Employee Name</label>
                                <select class="form-select select2bs4" name="employee_name" id="employee_name" >
                                    <option value="" selected>Select Employee</option>
                                    @foreach ($employeeSelects as $employee)
                                        <option value="{{ $employee->id }}" {{ request()->get('employee_name') == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    
                </div>
                <div class="card-footer bg-light">
                    <button type="submit"
                        class="btn btn-primary float-left text-white">Search</button>
                </div>
            </form>
        </div>
        <div class="card card-outline card-primary">
        
           

            <div class="card-body table-responsive">
                 <a href="{{ route('employee.export.active') }}" class="btn btn-success mb-3">
                    <i class="fas fa-file-excel"></i> Export 
                </a>
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Staff Card No</th>
                            <th>Position</th>
                            <th>Action</th>
                            <th>Office Name</th>
                            <th>Department Name</th>
                            <th>Current Salary</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $index => $employee)
                        <tr>
                            <td>{{ $index + 1 + ($employees->currentPage() - 1) * $employees->perPage() }}</td>
                            <td>
                                {{ $employee->name }}
                                
                            </td>
                            
                            <td>{{ $employee->employee_card_no }}</td>
                            <td>{{ optional(optional(optional($employee->employeeHistory)->positionHistory)->position)->position_name }}</td>

                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                <a href="{{ route('employee.edit', $employee->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            
                                @if($employee->status == "active")
                                    <a href="#" class="btn btn-sm btn-success"
                                    onclick="event.preventDefault(); if(confirm('Are you sure you want to inactive this employee?')) { document.getElementById('change-{{ $employee->id }}').submit(); }">
                                    <i class="fas fa-toggle-on"></i> Active</a>

                                    <form action="{{ route('employee.change_inactive',  $employee->id) }}" method="POST"
                                        id="change-{{ $employee->id }}">
                                       
                                        @csrf
                                    </form>
                                @else
                                    <a href="#" class="btn btn-sm btn-danger"
                                        onclick="event.preventDefault(); if(confirm('Are you sure you want to active this employee?')) { document.getElementById('change-{{ $employee->id }}').submit(); }">
                                        <i class="fas fa-toggle-off"></i> Inactive</a>

                                        <form action="{{ route('employee.change_active',  $employee->id) }}" method="POST"
                                            id="change-{{ $employee->id }}">
                                        
                                            @csrf
                                        </form>

                                @endif
                                @if($employee->blacklist == "active")
                                <a href="#" class="btn btn-sm btn-danger"
                                    onclick="event.preventDefault(); if(confirm('Are you sure you want to remove this employee from the blacklist?')) { document.getElementById('blacklist-status-{{ $employee->id }}').submit(); }">
                                    <i class="fas fa-user-slash"></i> Blacklisted
                                </a>
                                <form action="{{ route('employee.remove_blacklist',  $employee->id) }}" method="POST"
                                    id="blacklist-status-{{ $employee->id }}" class="d-none">
                                    @csrf
                                </form>
                            @else
                                <a href="#" class="btn btn-sm btn-warning"
                                    onclick="event.preventDefault(); if(confirm('Are you sure you want to blacklist this employee?')) { document.getElementById('blacklist-status-{{ $employee->id }}').submit(); }">
                                    <i class="fas fa-user-lock"></i> Not Blacklisted
                                </a>
                                <form action="{{ route('employee.blacklist',  $employee->id) }}" method="POST"
                                    id="blacklist-status-{{ $employee->id }}" class="d-none">
                                    @csrf
                                </form>
                            @endif
                            
                                </div>
                            
                                
                            </td>
                            
                            <td>{{ optional(optional(optional($employee->employeeHistory)->positionHistory)->office)->office_name }}</td>
                            
                            <td>{{ optional(optional(optional($employee->employeeHistory)->positionHistory)->department)->department_name }}</td>
                            

                            <td>{{ commaNumber($employee->employee_salary) }}</td>
                           
                            <td>{{ $employee->status }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="d-flex justify-content-end">
                    {{ $employees->links('pagination::bootstrap-4') }}
                </div>
            </div>
            <!-- /.card-body -->
        </div>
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
</script>

@endsection