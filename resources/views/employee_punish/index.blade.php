@extends('layouts.layout')
@section('content_header')
Employee Punishment List
@endsection
@section('custom-css')
<link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
<!-- daterange picker -->
<link rel="stylesheet" href="{{ asset('plugins/daterangepicker/daterangepicker.css') }}">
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
        {{-- <div class="card card-primary card-outline">
            <form action="" method="GET">
                <div class="card-body">
                    <div class="row">
                        <div class="row">
                            <div class="form-group col-md-3" id="branch_toggle">
                                <label for="departmentName">{{ __('employee_info.office') }}</label>
                                <div class="input-group">
                                    <select class="form-select" name="branch" id="branch">
                                        <option value="" selected disabled>Select Branch</option>
                                        @foreach ($branches as $branch)
                                        <option value="{{ $branch->branch_id }}">{{ $branch->branch_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group col-md-3 d-none" id="district_toggle">
                                <label for="departmentName">&nbsp;</label>
                                <div class="input-group">
                                    <select class="form-select" name="district" id="district">
                                        <option value="" selected disabled>Select District</option>
                                        @foreach ($districts as $district)
                                        <option value="{{ $district->district_dpt_id }}">
                                            {{ $district->district_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group col-md-3 d-none" id="township_toggle">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input mt-1" type="checkbox" value="1" name="isDistOffice"
                                        id="is_dist_office">
                                    <label class="form-check-label" for="isDistOffice" style="margin-bottom: 6px;">
                                        <strong>{{ __('office.is_district_office') }}</strong>
                                    </label>
                                </div>
                                <div class="input-group">
                                    <select class="form-select" name="township" id="township">

                                    </select>
                                </div>
                            </div>
                            <div class="form-group col-md-3 d-none" id="office_toggle">
                                <label for="departmentName">{{ __('office.office_name') }}</label>
                                <div class="input-group">
                                    <select class="form-select select2bs4" name="office" id="office">

                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-3">
                                <label for="departmentName">{{ __('employee_info.department') }}</label>
                                <div class="input-group">
                                    <select class="form-select select2bs4" name="department[]" id="layer_one" disabled>
                                        <option value="">Select Department</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group col-md-3 d-none" id="layer_two_toggle">
                                <label for="departmentName">&nbsp;</label>
                                <div class="input-group">
                                    <select class="form-select select2bs4" name="department[]" id="layer_two">

                                    </select>
                                </div>
                            </div>
                            <div class="form-group col-md-3 d-none" id="layer_three_toggle">
                                <label for="departmentName">&nbsp;</label>
                                <div class="input-group">
                                    <select class="form-select select2bs4" name="department[]" id="layer_three">

                                    </select>
                                </div>
                            </div>
                            <div class="form-group col-md-3 d-none" id="layer_four_toggle">
                                <label for="departmentName">&nbsp;</label>
                                <div class="input-group">
                                    <select class="form-select select2bs4" name="department[]" id="layer_four">

                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Date range:</label>

                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="far fa-calendar-alt"></i>
                                        </span>
                                    </div>
                                    <input type="text" class="form-control float-right" id="date_range"
                                        name="date_range" value="{{ request()->get('date_range') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Punishment</label>
                                <select class="form-control select2bs4" name="punishment" id="punishment">
                                    <option selected="selected" value="">All</option>
                                    @foreach ($punishments as $punishment)
                                    <option value="{{ $punishment->punishment_id }}">
                                        {{ $punishment->punishment_name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <!-- /.form-group -->
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="staffId">Staff Id</label>
                                <input type="text" class="form-control" value="{{ request()->get('staffId') }}"
                                    name="staffId" placeholder="Enter employee staff card id">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <button type="submit"
                        class="btn btn-primary float-right text-white">{{ __('general.submit_btn_name') }}</button>
                </div>
            </form>
        </div> --}}
        <div class="card card-outline card-primary">
            <div class="card-header">
               
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive">
                <label for="">Employees</label>
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Employee Name</th>
                            <th>Punishment Name</th>
                            <th>Office Name</th>
                            <th>Department Name</th>
                            <th>Postion</th>
                            <th>Detach Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($employee_punishments as $index => $employee_punishment)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $employee_punishment->employee->name }}</td>
                            <td>{{ $employee_punishment->punishment->punishment_name }}</td>
                            <td>{{ $employee_punishment->employee->employeeHistory->positionHistory->office->office_name }}</td>
                            <td>{{ $employee_punishment->employee->employeeHistory->positionHistory->department->department_name }}</td>
                            <td>{{ $employee_punishment->employee->employeeHistory->positionHistory->position->position_name }}</td>
                            <td>{{ commaNumber($employee_punishment->detach_amount) }}</td>
                            <td>
                                <a href="{{ route('employee_punish.edit', $employee_punishment->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-edit"></i> Edit</a>
                                
                            </td>
                        </tr>
                        @endforeach

                    </tbody>
                </table>

            </div>
            <!-- /.card-body -->
        </div>

        <!-- /.card -->

        

        <!-- /.card -->
    </div>
</div>

@endsection

@section('custom-js')
<script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>
<!-- date-range-picker -->
<script src="{{ asset('plugins/moment/moment.min.js') }}"></script>
<script src="{{ asset('plugins/daterangepicker/daterangepicker.js') }}"></script>
<script>
$('.select2bs4').select2({
    theme: 'bootstrap4'
});
$('#date_range').daterangepicker();


@endsection