{{-- @extends('layouts.layout')

@section('content_header')
    Punishment Report
@endsection

@section('custom-css')
    <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">
@endpush
@section('content')
<div class="container-fluid">
    <form method="GET" action="{{ route('punish_report') }}" class="mb-3">
        <div class="row">
            <div class="col form-group">
                <label>Date Range</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">
                            <i class="far fa-calendar-alt"></i>
                        </span>
                    </div>
                    <input type="text" name="date_range" class="form-control float-right" id="date_range"
                        value="{{ request()->get('date_range') }}" required>
                </div>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary w-500" type="submit">Search</button>
            </div>
        </div>
    </form>
    <div class="col-md-2 d-flex align-items-end" style="margin-bottom: 20px">
        <a href="{{ route('punish_report.export', ['date_range' => request()->get('date_range')]) }}"
           class="btn btn-success w-50">
           <i class="fas fa-file-excel">  Excel </i>        </a>
    </div>
    
    <div class="card card-outline card-primary">
        <div class="card-body table-responsive p-0">
            <table id="punish-table" class="table table-hover table-bordered table-sm w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Employee</th>
                        <th>OfficeName</th>
                        <th>Department Name</th>
                        <th>Postion Name</th>
                        <th>Punishment Name</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Reason</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($punishments  as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $row->employee->name ?? '-' }}</td>
                         


                            <td>{{ $row->employee->employeeHistory->positionHistory->office->office_name }}</td>
                            <td>{{ $row->employee->employeeHistory->positionHistory->department->department_name }}</td>
                            <td>{{ $row->employee->employeeHistory->positionHistory->position->position_name }}</td>

                            <td>{{ $row->punishment->punishment_name ?? '-' }}</td>
                            <td>{{ $row->start_date }}</td>
                            <td>{{ $row->end_date }}</td>
                            <td>{{ $row->remark }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">No data available</td>
                        </tr>
                        @endforelse

                </tbody>
            </table>
                     
        </div>
    </div>
</div>
@endsection

@section('custom-js')
<script src="{{ asset('plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
<script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>
<script src="{{ asset('plugins/moment/moment.min.js') }}"></script>
<script src="{{ asset('plugins/daterangepicker/daterangepicker.js') }}"></script>

<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
<script>
$(function () {
    $('.select2bs4').select2({ theme: 'bootstrap4' });

    let oldRange = $('#date_range').val();
    if (oldRange && oldRange.includes(' - ')) {
        let dates = oldRange.split(' - ');
        $('#date_range').daterangepicker({
            startDate: moment(dates[0], 'MM/DD/YYYY'),
            endDate: moment(dates[1], 'MM/DD/YYYY'),
            maxDate: moment().subtract(1, 'days'),
            locale: {
                format: 'MM/DD/YYYY'
            }
        });
    } else {
        $('#date_range').daterangepicker({
            startDate: moment().subtract(1, 'days'),
            endDate: moment().subtract(1, 'days'),
            maxDate: moment().subtract(1, 'days'),
            locale: {
                format: 'MM/DD/YYYY'
            }
        });
    }
});
</script>

@endsection --}}
@extends('layouts.layout')
@section('content_header')
List of Employees 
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
        <form method="GET" action="{{ route('punish_report') }}" class="mb-3">
            <div class="row">
                <div class="col form-group">
                    <label>Date Range</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">
                                <i class="far fa-calendar-alt"></i>
                            </span>
                        </div>
                        <input type="text" name="date_range" class="form-control float-right" id="date_range"
                            value="{{ request()->get('date_range') }}" required>
                    </div>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary w-500" type="submit">Search</button>
                </div>
            </div>
        </form>
        <div class="col-md-2 d-flex align-items-end" style="margin-bottom: 20px">
            <a href="{{ route('punish_report.export', ['date_range' => request()->get('date_range')]) }}"
               class="btn btn-success w-50">
               <i class="fas fa-file-excel">  Excel </i>        </a>
        </div>
        <div class="card card-outline card-primary">
            <div class="card-body table-responsive p-0">
                <table id="punish-table" class="table table-hover table-bordered table-sm w-100">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Employee</th>
                            <th>OfficeName</th>
                            <th>Department Name</th>
                            <th>Postion Name</th>
                            <th>Punishment Name</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($punishments  as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $row->employee->name ?? '-' }}</td>
                             
    
    
                                <td>{{ $row->employee->employeeHistory->positionHistory->office->office_name }}</td>
                                <td>{{ $row->employee->employeeHistory->positionHistory->department->department_name }}</td>
                                <td>{{ $row->employee->employeeHistory->positionHistory->position->position_name }}</td>
    
                                <td>{{ $row->punishment->punishment_name ?? '-' }}</td>
                                <td>{{ $row->start_date }}</td>
                                <td>{{ $row->end_date }}</td>
                                <td>{{ $row->remark }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">No data available</td>
                            </tr>
                            @endforelse
    
                    </tbody>
                </table>
                <div class="d-flex justify-content-end">
                    {{ $punishments->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
      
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
</script>
<script>
    $(function () {
    $('.select2bs4').select2({ theme: 'bootstrap4' });

    let oldRange = $('#date_range').val();
    if (oldRange && oldRange.includes(' - ')) {
        let dates = oldRange.split(' - ');
        $('#date_range').daterangepicker({
            startDate: moment(dates[0], 'MM/DD/YYYY'),
            endDate: moment(dates[1], 'MM/DD/YYYY'),
            maxDate: moment().subtract(1, 'days'),
            locale: {
                format: 'MM/DD/YYYY'
            }
        });
    } else {
        $('#date_range').daterangepicker({
            startDate: moment().subtract(1, 'days'),
            endDate: moment().subtract(1, 'days'),
            maxDate: moment().subtract(1, 'days'),
            locale: {
                format: 'MM/DD/YYYY'
            }
        });
    }
});
</script>
@endsection