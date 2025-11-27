@extends('layouts.layout')
@section('content_header')
Manual Overtime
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
            
            <form action="{{ route('manual_overtime.index') }}" method="GET">
                <div class="card-body">

                    <div class="row">

                        {{-- <div class="col-3">
                            <div class="form-group">
                                <label for="employee_name">Shift</label>
                                <select class="form-select select2bs4" name="shift" id="">
                                    <option value="all" selected>အားလုံးကိုရွေးချယ်မည်</option>
                                    @foreach ($shifts as $shift)
                                        <option value="{{ $shift->id }}">
                                            {{ $shift->shift_name . ' - ' . date('h:i A', strtotime($shift->check_in_time)) . ' - ' . date('h:i A', strtotime($shift->check_out_time)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div> --}}
                        

                        <div class="col-lg-3">

                            <div class="form-group">
                                <label>Filter Date:</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="far fa-calendar-alt"></i>
                                        </span>
                                    </div>
                                    <input type="date" class="form-control float-right" name="overtime_date" value="{{ request()->get('overtime_date') }}">

                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card-footer bg-light">
                    <button type="submit" class="btn btn-primary float-left text-white">Find</button>
                </div> 
            </form>
        </div>
        
       
        @if($manual_overtimes)
            <div class="card card-outline card-primary">
                
                <div class="card-body table-responsive">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                
                                <th>No</th>
                                <th>Name</th>
                                <th>Overtime Date</th>
                                <th>Overtime Minute</th>
                                <th>Overtime Reason</th>
                                <th></th>
                            
                            </tr>
                        </thead>
                        <tbody>

                            
                            @foreach ($manual_overtimes as $index => $overtime)


                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $overtime->employee->name }}</td>
                                <td>{{ $overtime->overtime_date }}</td>
                                <td>{{$overtime->overtime_minutes }}</td>
                                <td>{{ $overtime->overtime_reasons }}</td>
                                
                                <td>
                                    
                                    {{-- <a href="{{ route('assign_shift.edit', $shift->id) }}"
                                        class="btn btn-sm btn-info">
                                        <i class="fas fa-edit"></i> Edit</a> --}}
                                
                                </td>        
                            </tr>

                            @endforeach
                        </tbody>
                    </table>
                    
                </div>
                <!-- /.card-body -->
            </div>
        @endif
        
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
$('#date_range').daterangepicker();

//end doc row
</script>
@endsection