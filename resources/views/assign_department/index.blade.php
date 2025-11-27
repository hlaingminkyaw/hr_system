@extends('layouts.layout')
@section('content_header')
Assign Department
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
        
        <div class="card card-outline card-primary">
            <div class="card-header">
                <form action="" method="GET">
                    {{-- <input type="hidden" name="heading"
                        value='No.,Branch Name,District Name,Township Name,Office Name,Punishment,Employee Name'>
                    <input type="hidden" name="title" value="{{ __('emp_punishment.sub_title') }}"> --}}
                    <button class="btn btn-success" name="export" value="export"><i class="fas fa-file-excel"></i>
                        Export</button>
                </form>
            </div>
            <!-- /.card-header -->
           
    <div class="card-body table-responsive">
        
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Office Name</th>
                    <th>Department Name</th>
                    {{-- <th>Action</th> --}}
                </tr>
            </thead>
            <tbody>
                @foreach($offices as $office)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $office['office_name'] }}</td>
                        <td>
                            @foreach($office['departments'] as $department)
                                {{ $department['department_name'] ?? 'Unknown Department' }}
                                @if(!$loop->last), @endif
                            @endforeach
                        </td>
                        <td>
                            <a href="{{ route('assign_department.edit',$office['office_id']) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-edit"></i> Edit
                            </a>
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