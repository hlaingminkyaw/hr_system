@extends('layouts.layout')
@section('content_header')
Create Employee Leave
@endsection
@section('custom-css')
<link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
<!-- daterange picker -->
<link rel="stylesheet" href="{{ asset('plugins/daterangepicker/daterangepicker.css') }}">
<style>
.bdg-size {
    font-size: 13px;
    padding-top: 8px;
    padding-bottom: 8px;
}
</style>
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
        <form action="{{ route('employee_leave.store') }}" method="POST" enctype='multipart/form-data'>
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col form-group">
                        <label for="employeeStaffId">Employee Name</label>
                        
                        
                        <select class="form-select select2bs4" name="employee" id="employee" data-toggle="employee"
                            required>
                            <option value="" selected disabled>Select Employee</option>
                            
                            @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                            @endforeach
                        </select>

                    </div>
                    <div class="col form-group">
                        <label>Leave Type</label>
                        <select name="leave_type" class="form-select" required>
                            <option value="" selected disabled>select leave type</option>
                            @foreach ($leave_types as $leave_type)
                            <option value="{{ $leave_type->id }}">{{ $leave_type->leave_type_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col form-group">
                        <label>Leave Date Arrange</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="far fa-calendar-alt"></i>
                                </span>
                            </div>
                            <input type="text" name="leave_period" class="form-control float-right" id="date_range"
                                required>
                        </div>
                    </div>
                </div>
                <div id="address">
                    <div class="mb-2">
                        <div class="row">
                            <div class="form-group col">
                            <label for="leaveAddress">Address live in leave days</label>
                            <textarea name="leave_address" id="leaveAddress" class="form-control" placeholder="Enter employee leave address"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div id="additional_doc">
                    <div class="mb-2">
                        <div class="row">
                            <div class="form-group col">
                                <label for="nrc_back">Leave Attachment</label>
                                <div class="custom-file">
                                    <input type="file" name="document[]" class="custom-file-input" id="document">
                                    <label class="custom-file-label" for="nrc_back">Choose Documents</label>
                                </div>
                            </div>
                            <div class="form-group col">
                                <label for="nrc_back">&nbsp;&nbsp;</label>
                                <div class="custom-file">
                                    <button type="button" class="btn btn-success text-white rounded-1"
                                        onclick="add_document_row()"><i class="fas fa-plus-square"></i>
                                        Add</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
                <div class="form-group">
                    <label for="leaveReason">Reason for leave</label>
                    <textarea class="form-control" rows="3" name="leaveReason" placeholder="Enter remark"
                        required></textarea>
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
<div class="mb-2 document_clone d-none" id="document_clone">
    <div class="row">
        <div class="form-group col">
            <label for="nrc_back">Attachment </label>
            <div class="custom-file">
                <input type="file" name="document[]" class="custom-file-input" id="document">
                <label class="custom-file-label" for="nrc_back">Choose Documents</label>
            </div>
        </div>
        <div class="form-group col">
            <label for="nrc_back">&nbsp;&nbsp;</label>
            <div class="custom-file">
                <button type="submit" class="btn btn-danger text-white rounded-1"
                    onclick="remove_document_row($(this))"><i class="fas fa-none-square"></i>
                    Remove</button>
            </div>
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
$(function() {
    bsCustomFileInput.init();
});


// start doc row add and remove
function add_document_row() {
    $('#additional_doc').append($('#document_clone').clone().removeClass('d-none'));
    bsCustomFileInput.init();
}

function remove_document_row(btn) {
    btn.closest('.document_clone').remove();
}
//end doc row
</script>
@endsection