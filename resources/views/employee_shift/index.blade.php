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
        <div class="card card-primary">
            
            {{-- <form action="{{ route('assign_shift.index') }}" method="GET">
                <div class="card-body">
                    <div class="row">
                        
                        
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <button type="submit"
                        class="btn btn-primary float-left text-white">Search</button>
                </div>
            </form> --}}

        </div>

        @isset($shifts)
        <div class="card card-outline card-primary">
            
            
           
            
            <div class="card-body table-responsive">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Staff Card No</th>
                            <th>Office Name</th>
                            <th>Department Name</th>
                            <th>Position</th>
                            
                           <th>Shift</th>
                          
                        </tr>
                    </thead>
                    <tbody>

                        
                        @foreach ($shifts as $index => $shift)


                        <tr>
                            <td>{{ $index + 1 + ($shifts->currentPage() - 1) * $shifts->perPage() }}</td>
                            <td>
                                {{ $shift->employee->name }}
                                
                            </td>
                            
                            <td>{{ $shift->employee->employee_card_no }}</td>
                            <td>
                                {{ optional(optional(optional($shift->employee)->employeeHistory)->positionHistory)->office->office_name ?? 'N/A' }}
                            </td>
                            <td>
                                {{ optional(optional(optional($shift->employee)->employeeHistory)->positionHistory)->department->department_name ?? 'N/A' }}
                            </td>
                            <td>
                                {{ optional(optional(optional($shift->employee)->employeeHistory)->positionHistory)->position->position_name ?? 'N/A' }}
                            </td>
                            

                            
                            <td>{{ optional($shift->shift)->shift_name }}</td>
                            <td>
                                
                                  <a href="{{ route('employee_shift.edit', $shift->id) }}"
                                    class="btn btn-sm btn-info">
                                    <i class="fas fa-edit"></i> Edit</a>
                               
                               
                            </td>
                           
                            
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="d-flex justify-content-end">
                    {{ $shifts->links('pagination::bootstrap-4') }}
                </div>
            </div>
            <!-- /.card-body -->
        </div>
        @endisset
        <!-- /.card -->
    </div>
</div>

@endsection

@section('custom-js')
<script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>


@endsection