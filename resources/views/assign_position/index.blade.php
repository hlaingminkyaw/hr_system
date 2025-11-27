@extends('layouts.layout')
@section('content_header')
Assign Position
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
            
            <!-- /.card-header -->

            @foreach($offices as $office) {{-- Iterate through each office --}}
    <div class="card-body table-responsive">
        <label for="">{{ $office['office_name'] }}</label> {{-- Display office name --}}
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Department Name</th>
                    <th>Position Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($office['departments'] as $department) {{-- Iterate through departments --}}
                    <tr>
                        <td>{{ $loop->iteration }}</td> {{-- Display the current iteration number --}}
                        <td>{{ $department['department_name'] }}</td> {{-- Display department name --}}
                        <td>
                            @foreach($department['positions'] as $position) {{-- Iterate through positions --}}
                                {{ $position }} {{-- Display position name --}}
                                @if (!$loop->last), @endif {{-- Add a comma if this is not the last position --}}
                            @endforeach
                        </td>
                        <td>
                            @if(isset($department['department_id'])) {{-- Check if department ID is set --}}
                                <a href="{{ route('assign_position.edit', ['office_id' => $office['office_id'], 'department_id' => $department['department_id']]) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            @else
                                <span class="text-danger">No Department ID</span> {{-- Show error message if no department ID --}}
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endforeach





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