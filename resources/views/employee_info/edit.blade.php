@extends('layouts.layout')
@section('content_header')
Update Employee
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
        <form action="{{ route('employee.update',$employee->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="row">

                    <div class="form-group col-md-3">
                        <label for="departmentName">Office Name <span class="text-red">
                                *</span></label>
                        
                        <select class="form-select select2bs4" name="office" id="officeName" data-toggle="office"
                            required>
                            <option value="" selected disabled>Select Office</option>
                            @foreach ($offices as $office)
                                <option value="{{ $office->id }}" @if($office->id == $employee->employeeHistory->positionHistory->office_id) selected @endif>{{ $office->office_name }}</option>
                            @endforeach
                        </select>
                        
                    </div>

                    <div class="form-group col-md-3">
                        <label for="departmentName">Department Name <span class="text-red">
                                *</span></label>
                        
                        <select class="form-select select2bs4" name="department" id="departmentName" data-toggle="department"
                            required>
                            <option value="" selected disabled>Select Department</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" @if($department->id == $employee->employeeHistory->positionHistory->department_id) selected @endif>
                                    {{ $department->department_name }}</option>
                            @endforeach
                        </select>
                        
                    </div>

                    <div class="form-group col-md-3" >
                        <label for="departmentName">Position</label>
                        <div class="input-group">
                            <select class="form-select select2bs4" name="position" id="positionName" required>
                                <option value="">Select Position</option>
                                @foreach ($positions as $position)
                                <option value="{{ $position->id }}" @if($position->id == $employee->employeeHistory->positionHistory->position_id) selected @endif>{{ $position->position_name }}</option>
                                @endforeach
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
                        placeholder="Default Salary" readonly required value={{ commaNumber($employee->employee_default_salary) }}>
                    </div>

                    <div class="form-group col-md-3 addiSalary" >
                        <label for="">Additional Salary</label>
                        <input type="text" class="form-control" name="additional_salary" id="employeeAdditionalSalary"
                        placeholder="Additional Salary" required value="{{ commaNumber($employee->employeeHistory->additional_salary) }}">
                    </div>



                </div>
                
                
                <div class="row">
                   
                <div class="form-group col-md-3">
                    <label for="name">Employee Name<span class="text-red"> *</span></label>
                    <input type="text" class="form-control" name="name" id="name"
                        placeholder="Please enter employee name" required value="{{ $employee->name }}">
                </div>
                <div class="form-group col-md-3">
                    <label for="name">Date of Birth</label>
                    <input type="date" class="form-control" name="date_of_birth"
                        placeholder="Please select employee's date of birth" required value="{{ $employee->date_of_birth }}">
                </div>
                <div class="form-group col-md-3">
                    <label for="name">Father Name<span class="text-red"> *</span></label>
                    <input type="text" class="form-control" name="father_name"
                        placeholder="Please enter employee's father name" required value="{{ $employee->father_name }}">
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
                                <option value="{{ $nrc_region['id'] }}" @if($employee->nrc_state_region == $nrc_region['id']) selected @endif>
                                    {{ $nrc_region['region_mm'] }}
                                </option>
                            @endforeach
                        </select>
                        <select class="form-select select2bs4 col mr-1" name="second_nrc" id="second_nrc" required>
                            <option value="" selected disabled>
                                Select Township
                            </option>
                            
                            <option value="{{ $employee->nrc_township }}" selected>
                                {{ $employee->nrc_township }}
                            </option>
                           
                        </select>
                        <select class="form-select select2bs4 col mr-1" name="third_nrc" id="third_nrc" required>
                            <option value="" selected disabled>
                                Select Citizenship
                            </option>
                            @foreach (config('nrc.citizens') as $citizen)
                            <option value="{{ $citizen['citizen_mm'] }}" @if($employee->nrc_citizenship == $citizen['citizen_mm']) selected @endif>
                                {{ $citizen['citizen_mm'] }}
                            </option>
                            @endforeach
                        </select>
                        <input type="number" inputmode="numeric" pattern="[0-9]*" step="any" class="form-control"
                            id="nrc_number" name="nrc_number" placeholder="Enter nrc number"
                            oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                            maxlength="6" required value="{{ $employee->nrc_number }}">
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
                    <label for="name">Employee Information</label>
                    <div class="input-group">
                        <select name="education" id="" class="form-select select2bs4" required>
                            <option value="" selected disabled >Select Education</option >
                            @foreach ($educations as $education)
                            <option value="{{ $education->id }}" @if($education->id == $employee->education_id) selected @endif>{{ $education->education_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="form-group col-md-4">
                    <label for="name">Employee Join Date</label>
                    <input type="date" class="form-control" name="join_date"
                        placeholder="Please select employee's join date" required value="{{ $employee->join_date }}">
                </div>
            </div>
            
            <div class="row">
               
                <div class="form-group col-md-4">
                    <label for="name">Phone Number</label>
                    <input type="number" class="form-control" name="phone" placeholder="Please enter phone" required value={{ $employee->phone }}>
                </div>
                
                <div class="col-md-4">
                    <label for="ph_no" class="mr-2">
                        Gender
                    </label>
                    <br>
                    <div class="form-check form-check-inline">
                        <input type="radio" class="form-check-input mt-1" id="" name="gender" value="male" @if($employee->gender == "male") checked @endif>
                        <label for="male" class="form-check-label">Male</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="radio" class="form-check-input mt-1" id="" name="gender" value="female" @if($employee->gender == "female") checked @endif>
                        <label for="female" class="form-check-label">Female</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="radio" class="form-check-input mt-1" id="" name="gender" value="other" @if($employee->gender == "other") checked @endif>
                        <label for="female" class="form-check-label">Other</label>
                    </div>
                </div>
            </div>

            <div class="row">
               
                
                <div class="form-group col-md-4">
                    <label for="name">Deposit Amount</label>
                    <input type="number" class="form-control" name="deposit_amount" placeholder="Please enter employee depositi amount" value="{{ optional($employee->employeeDeposit)->amount }}" required>
                </div>

            </div>

            {{-- Vouch Person Section --}}

          
            
            
    </div>
   
    <div class="card-footer bg-light">
        <button type="submit"
            class="btn btn-primary float-right text-white">Update</button>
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
<script src="{{ asset('js/employee/edit.js') }}"></script>
<script>
    bsCustomFileInput.init();
</script>
@endsection