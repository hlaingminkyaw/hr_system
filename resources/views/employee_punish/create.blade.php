@extends('layouts.layout')
@section('content_header')
Create Employee Punishment
@endsection
@section('custom-css')
<link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
<!-- daterange picker -->
<link rel="stylesheet" href="{{ asset('plugins/daterangepicker/daterangepicker.css') }}">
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
        <form action="{{ route('employee_punish.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="row">
                  
                    
                    <div class="form-group col-md-4">
                        <label for="name">Employee Name</label>
                        <select name="employee" id="employeeSelect" class="form-select select2bs4">
                            <option value="" selected disabled>Choose Employee</option>
                            @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}"
                                data-nrc = "{{ formatNrc($employee->nrc_state_region, $employee->nrc_township, $employee->nrc_citizenship, $employee->nrc_number) }}">{{ $employee->name }} 

                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group col-md-4">
                        <label for="name">Employee NRC No</label>
                        <input type="text" class="form-control" name="" id="nrc_no_text" readonly>
                    </div>
                    <div class="form-group col">
                        <label for="profile_photo">Employee Atachment</label>
                        <div class="custom-file">
                            <input type="file" name="attachment" class="custom-file-input" id="profile_photo">
                            <label class="custom-file-label" for="profile_photo">Choose Attachment</label>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-4">
                        <label for="name">Punishment Type</label>
                        <select name="punishment" id="" class="form-select">
                            <option value="" selected disabled>Choose Punishment</option>
                            @foreach ($punishments as $punishment)
                            <option value="{{ $punishment->id }}">{{ $punishment->punishment_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Date Range</label>

                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="far fa-calendar-alt"></i>
                                </span>
                            </div>
                            <input type="text" name="date_range" class="form-control float-right" id="date_range">
                        </div>
                        <!-- /.input group -->
                    </div>
                    <div class="form-group col-md-4">
                        <label for="name">Detach Amount</label>
                        <input type="text" class="form-control" name="detach" placeholder="Please enter detach amount">
                    </div>
                </div>

                <div class="form-group">
                    <label for="name">Remark</label><span class="text-red"> *</span>
                    <textarea class="form-control" name="remark" id="" cols="30" rows="3"></textarea>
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
<script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>
<!-- date-range-picker -->
<script src="{{ asset('plugins/moment/moment.min.js') }}"></script>
<script src="{{ asset('plugins/daterangepicker/daterangepicker.js') }}"></script>
<script>

$('.select2bs4').select2({
    theme: 'bootstrap4'
});

$(function() {
    bsCustomFileInput.init();
});

$('#date_range').daterangepicker();

$('#employeeSelect').on('change', function() {
   
    var select = $(this).find('option:selected');
    
    var nrc_no = select.data('nrc');
    
    $('#nrc_no_text').val(nrc_no);
});

$('#profile_photo').on('change', function() {
                // Get the file name
    var fileName = $(this).val().split('\\').pop();
    // Update the label
    $(this).next('.custom-file-label').html(fileName);
});

</script>
@endsection