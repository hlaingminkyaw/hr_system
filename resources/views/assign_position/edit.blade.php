@extends('layouts.layout')
@section('content_header')
Update Assign Position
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
        <form action="{{ route('assign_position.update') }}" method="POST" enctype='multipart/form-data'>
            
            @method('POST')
            @csrf
            <div class="card-body">
                <div class="row">
                    
                    {{-- <div class="col form-group">
                        <label>Department Name</label>
                        <input type="text" class="form-control" name=""
                        placeholder="" value="{{$department->department_name}}" readonly> 
                    </div> --}}

                    <div class="col form-group">
                        <label>Assign Position</label>
                        <input type="text" name="department_id" value="{{ $department_id }}" hidden>
                        <input type="text" name="office_id" value="{{ $office_id }}" hidden>
                        <select name="position_id[]" class="form-select position-select" multiple="multiple" required>
                            @foreach ($positions as $position)
                                
                                <option value="{{ $position->id }}"
                                        @foreach ($assign_positions as $assigned)
                                            @if ($assigned->position_id == $position->id) selected @endif
                                        @endforeach>
                                    {{ $position->position_name }}
                                </option>
                            @endforeach

                        </select>
                    </div>
                    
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
$('.position-select').select2({
    placeholder: "Select Position",
    allowClear: true
});

$('#date_range').daterangepicker();
$(function() {
    bsCustomFileInput.init();
});


//end doc row
</script>
@endsection