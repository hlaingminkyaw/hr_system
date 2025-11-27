@extends('layouts.layout')
@section('content_header')
Assign Department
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
        <form action="{{ route('assign_department.update',$office_id) }}" method="POST" enctype='multipart/form-data'>
            
            @method('PUT')
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col form-group">
                        <label>Assign Department</label>
                        <select name="department_name[]" class="form-select position-select select2" multiple="multiple" required>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}"
                                    @if (in_array($department->id, $unique_departments)) selected @endif>
                                    {{ $department->department_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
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


    $(document).ready(function() {
        $('.select2').select2({
            placeholder: "Select Departments",
            allowClear: true
        });
    });



//end doc row
</script>
@endsection