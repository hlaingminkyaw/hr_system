@extends('layouts.layout')
@section('content_header')
Monthly Overtime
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
    
    <div class="col-6">
        <div class="card card-primary">
            
            <form action="{{ route('setting.sync_attendance') }}" method="GET">
                <div class="card-body">

                    <div class="col form-group">
                        <label>Sync Attendance</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="far fa-calendar-alt"></i>
                                </span>
                            </div>
                            <input type="text" name="date_range" class="form-control float-right date_range" 
                                 required>
                        </div>
                    </div>

                    
                </div>

                <div class="card-footer bg-light">
                    <button type="submit" class="btn btn-primary float-left text-white">Sync Attendance</button>
                </div> 
            </form>
        </div>
        
        
    </div>

    <div class="col-6">
        <div class="card card-warning">
            
            <form action="{{ route('setting.sync_absence') }}" method="GET">
                <div class="card-body">

                    <div class="col form-group">
                        <label>Sync Absence</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="far fa-calendar-alt"></i>
                                </span>
                            </div>
                            <input type="text" name="date_range" class="form-control float-right date_range" 
                                 required>
                        </div>
                    </div>

                    
                </div>

                <div class="card-footer bg-light">
                    <button type="submit" class="btn btn-warning float-left text-white">Sync Absence</button>
                </div> 
            </form>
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
$('.date_range').daterangepicker({
    
    maxDate: moment()
});

//end doc row
</script>
@endsection