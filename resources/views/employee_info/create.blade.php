@extends('layouts.layout')
@section('content_header')
Employee / Add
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
        <form action="{{ route('employee.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="row">

                    <div class="form-group col-md-3">
                        <label for="office_name">Office Name <span class="text-red">
                                *</span></label>
                        
                        <select class="form-select select2bs4" name="office" id="officeName" data-toggle="office"
                            required>
                            <option value="" selected disabled>Select Office</option>
                            @foreach ($offices as $office)
                                <option value="{{ $office->id }}">{{ $office->office_name }}</option>
                            @endforeach
                        </select>
                        
                    </div>

                    <div class="form-group col-md-3">
                        <label for="department_name">Department Name <span class="text-red">
                                *</span></label>
                        
                        <select class="form-select select2bs4" name="department" id="departmentName" data-toggle="department"
                            required>
                            <option value="" selected disabled>Select Department</option>
                            
                        </select>
                        
                    </div>

                    <div class="form-group col-md-3" >
                        <label for="position_name">Position</label>
                        <div class="input-group">
                            <select class="form-select select2bs4" name="position" id="positionName" required>
                                <option value="">Select Position</option>
                                
                            </select>
                        </div>
                    </div>

                    {{-- <div class="form-group col-md-3" >
                        <label for="">Default Salary</label>
                        <input type="text" class="form-control" name="default_salary" id="employeeDefaultSalary"
                        placeholder="Default Salary" readonly>
                    </div> --}}



                </div>
                <div class="row">

                    

                    <div class="form-group col-md-3" >
                        <label for="">Default Salary</label>
                        <input type="text" class="form-control" name="default_salary" id="employeeDefaultSalary"
                        placeholder="Default Salary" readonly required>
                    </div>

                    <div class="form-group col-md-3 addiSalary d-none" >
                        <label for="">Additional Salary</label>
                        <input type="text" class="form-control" name="additional_salary" id="employeeAdditionalSalary"
                        placeholder="Additional Salary" required>
                    </div>



                </div>
                
                
                <div class="row">
                   
                <div class="form-group col-md-3">
                    <label for="name">Employee Name<span class="text-red"> *</span></label>
                    <input type="text" class="form-control" name="name" id="name"
                        placeholder="Please enter employee name" required>
                </div>
                <div class="form-group col-md-3">
                    <label for="name">Date of Birth</label>
                    <input type="date" class="form-control" name="date_of_birth"
                        placeholder="Please select employee's date of birth" required>
                </div>
                <div class="form-group col-md-3">
                    <label for="name">Father Name<span class="text-red"> *</span></label>
                    <input type="text" class="form-control" name="father_name"
                        placeholder="Please enter employee's father name" required>
                </div>
                {{-- <div class="form-group col-md-3">
                    <label for="name">Employee Photo</label>
                    <div class="input-group">
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="employee_photo" name="employee_photo">
                            <label class="custom-file-label" for="employee_photo">Choose file</label>
                        </div>
                    </div>
                </div> --}}
            </div>
            <div class="row">
                <div class="form-group col">
                    
                    <label for="">NRC Information </label>

                    <div class="form-inline newNrc">
                        
                        <select id="first_nrc" class="form-select select2bs4 col mr-1 " name="first_nrc" required>
                            <option value="" selected disabled>
                               Select No
                            </option>
                            @foreach (config('nrc.regions_states') as $nrc_region)
                            <option value="{{ $nrc_region['id'] }}">{{ $nrc_region['region_mm'] }}
                            </option>
                            @endforeach
                        </select>
                        <select class="form-select select2bs4 col mr-1" name="second_nrc" id="second_nrc" required>
                            <option value="" selected disabled>
                                Select Township
                            </option>
                            
                        </select>
                        <select class="form-select select2bs4 col mr-1" name="third_nrc" id="third_nrc" required>
                            <option value="" selected disabled>
                                Select Citizenship
                            </option>
                            @foreach (config('nrc.citizens') as $citizen)
                            <option value="{{ $citizen['citizen_mm'] }}">
                                {{ $citizen['citizen_mm'] }}
                            </option>
                            @endforeach
                        </select>
                        <input type="number" inputmode="numeric" pattern="[0-9]*" step="any" class="form-control"
                            id="nrc_number" name="nrc_number" placeholder="Enter nrc number"
                            oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                            maxlength="6" required>
                    </div>
                    
                </div>
                {{-- <div class="form-group col-md-3">
                    <label for="name">NRC Front Image</label>
                    <div class="input-group">
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="nrc_front" name="nrc_front">
                            <label class="custom-file-label" for="nrc_front">Choose file</label>
                        </div>
                    </div>
                </div>
                <div class="form-group col-md-3">
                    <label for="name">NRC Back Image</label>
                    <div class="input-group">
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="nrc_back" name="nrc_back">
                            <label class="custom-file-label" for="nrc_back">Choose file</label>
                        </div>
                    </div>
                </div> --}}
            </div>
            <div class="row">
                
                <div class="form-group col-md-4">
                    <label for="name">Employee Education</label>
                    <div class="input-group">
                        <select name="education" id="" class="form-select select2bs4" required>
                            <option value="" selected disabled>Select Education</option>
                            @foreach ($educations as $education)
                            <option value="{{ $education->id }}">{{ $education->education_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="form-group col-md-4">
                    <label for="name">Employee Join Date</label>
                    <input type="date" class="form-control" name="join_date"
                        placeholder="Please select employee's join date" required>
                </div>
            </div>
            
            <div class="row">
               
                <div class="form-group col-md-4">
                    <label for="name">Phone Number</label>
                    <input type="number" class="form-control" name="phone" placeholder="Please enter phone" required>
                </div>
                
                <div class="col-md-4">
                    <label for="ph_no" class="mr-2">
                        Gender
                    </label>
                    <br>
                    <div class="form-check form-check-inline">
                        <input type="radio" class="form-check-input mt-1" id="" name="gender" value="male" checked>
                        <label for="male" class="form-check-label">Male</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="radio" class="form-check-input mt-1" id="" name="gender" value="female">
                        <label for="female" class="form-check-label">Female</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="radio" class="form-check-input mt-1" id="" name="gender" value="other">
                        <label for="female" class="form-check-label">Other</label>
                    </div>
                </div>
            </div>

            <div class="row">
               
                <div class="form-group col-md-4">
                    <label for="name">Working Shift</label>
                    <div class="input-group">
                        <select name="shift" id="" class="form-select select2bs4" required>
                            <option value="" selected disabled>Select Shift</option>
                            @foreach ($shifts as $shift)
                                @php
                                    // Convert check-in and check-out times to 12-hour format with am/pm
                                    $check_in_time = date('g:i a', strtotime($shift->check_in_time));
                                    $check_out_time = date('g:i a', strtotime($shift->check_out_time));
                                
                                    // Replace 'morning' with 'Morning'
                                    $shift_name = ucfirst($shift->shift_name);
                                
                                    // Concatenate the shift name and formatted times
                                    $text = $shift_name . ' - ' . $check_in_time . ' - ' . $check_out_time;

                                @endphp
                                
                                <option value="{{ $shift->id }}" >{{ $text }}</option>
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                

                <div class="form-group col-md-4">
                    <label for="name">Deposit Amount</label>
                    <input type="number" class="form-control" name="deposit_amount" placeholder="Please enter employee depositi amount" value="0" required>
                </div>

            </div>
            {{-- Vouch Person Section --}}

          
            <div class="row @if($employees->count() < 2) d-none  @endif" >
                <div class="col-md-6">
                    {{-- Vouch Person 1 --}}
                    <div class="card">
                        <div class="card-header">
                            <strong>
                                <span>Approved Person 1</span>
                                <span class="text-red"> *</span>
                            </strong>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-12" id="" data-toggle="">
                                    <label for="departmentId">Employee Name</label>
                                    <div class="input-group">
                                        <select class="form-select select2bs4" name="vp1_name" id="vp1_name" {{ $employees->count() >= 2 ? 'required' : '' }}>

                                            <option value="">Select Name</option>
                                            @foreach ($employees as $employee)
                                                <option value="{{ $employee->id }}"
                                                        data-position="{{ $employee->employeeHistory->positionHistory->position->position_name }}" 
                                                        data-nrc = "{{ formatNrc($employee->nrc_state_region, $employee->nrc_township, $employee->nrc_citizenship, $employee->nrc_number) }}">{{ $employee->name }}</option>
                                                    {{ $employee->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                
                            </div>
                            <div class="row">

                                <div class="form-group col">
                                    <label for="vp2_position">Employee Position</label>
                                    <input type="text" class="form-control" name="vp1_position" id="vp1_position"
                                        placeholder="Employee's current position" disabled>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-12">
                                    <label for="vp2_position">NRC Number</label>
                                    <input type="text" class="form-control" name="vp1_nrc" id="vp1_nrc"
                                        placeholder="Employee's NRC number" disabled>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    {{-- Vouch Person 2 --}}
                    <div class="card">
                        <div class="card-header">
                            <strong>
                                <span>Approved Person 2</span>
                                <span class="text-red"> *</span>
                            </strong>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-12" id="">
                                    <label for="departmentId">Employee Name</label>
                                    <div class="input-group">
                                        <select class="form-select select2bs4" name="vp2_name" id="vp2_name" {{ $employees->count() >= 2 ? 'required' : '' }}>
                                            <option value="">Select Name</option>

                                            @foreach ($employees as $employee)
                                                <option value="{{ $employee->id }}" 
                                                    data-position="{{ $employee->employeeHistory->positionHistory->position->position_name }}" 
                                                    data-nrc = "{{ formatNrc($employee->nrc_state_region, $employee->nrc_township, $employee->nrc_citizenship, $employee->nrc_number) }}">{{ $employee->name }}</option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                                
                            </div>
                            <div class="row">

                                <div class="form-group col">
                                    <label for="vp2_position">Employee Position</label>
                                    <input type="text" class="form-control" name="vp2_position" id="vp2_position"
                                        placeholder="Employee's current position" disabled>
                                </div>

                            </div>
                            <div class="row">

                                <div class="form-group col-md-12">
                                    <label for="vp2_position">NRC Number</label>
                                    <input type="text" class="form-control" name="vp2_nrc" id="vp2_nrc"
                                        placeholder="Employee's NRC number" disabled>
                                </div>
                                
                            </div>
                        </div>
                       
                    </div>
                </div>
            </div>
            
    </div>
   
    <div class="card-footer bg-light">
        <button type="submit"
            class="btn btn-primary float-right text-white">Save</button>
    </div>
    </form>
</div>
<!-- /.card -->
@endsection
@section('custom-js')
<!-- bs-custom-file-input -->

<script src="{{ asset('plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
<script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>

<script src="{{ asset('js/employee/create.js') }}"></script>

<script>
    bsCustomFileInput.init();
</script>
@endsection