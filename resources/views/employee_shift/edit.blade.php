@extends('layouts.layout')
@section('content_header')
Assign Shift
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
        <form action="{{ route('employee_shift.update',$current_shift->id) }}" method="POST" enctype='multipart/form-data'>
            
            @method('PUT')
            @csrf
            <div class="card-body">
                <div class="row">
                    
                    

                    <div class="col form-group">
                        <label>Assign Shift</label>
                       
                        <select name="shift" class="form-select select2bs4" required>

                            <option value="">ရွေးပါ</option>
                            @foreach($shifts as $shift)

                                @php
                                    // Convert check-in and check-out times to 12-hour format with am/pm
                                    $check_in_time = date('g:i a', strtotime($shift->check_in_time));
                                    $check_out_time = date('g:i a', strtotime($shift->check_out_time));
                                
                                    // Replace 'morning' with 'Morning'
                                    $shift_name = ucfirst($shift->shift_name);
                                
                                    // Concatenate the shift name and formatted times
                                    $text = $shift_name . ' - ' . $check_in_time . ' - ' . $check_out_time;

                                @endphp
                                
                                <option value="{{ $shift->id }}" @if($current_shift->shift_id == $shift->id)  selected @endif>{{ $text }}</option>
                            @endforeach
                        </select>
                    </div>
                
            </div>
            <!-- /.card-body -->

            <div class="card-footer bg-light">
                <button type="submit"
                    class="btn btn-primary float-right text-white">Update</button>
            </div>
        </form>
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


$('#date_range').daterangepicker();
$(function() {
    bsCustomFileInput.init();
});


$('#default_salary').on('input', function(){
    var value = $(this).val();
    $(this).val(commaNumbers(value));
});

//end doc row
</script>
@endsection