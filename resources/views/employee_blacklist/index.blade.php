@extends('layouts.layout')

@section('content_header')
    Employee / Blacklist List
@endsection

@section('custom-css')
    <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
@endsection
<style>
    @media (max-width: 768px) {
        .form-inline,
        .btn-group {
            width: 100%;
        }

        .btn-group a {
            width: 100%;
            margin-bottom: 5px;
        }
    }
</style>


@section('content')
<div class="container-fluid">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        
        <form action="{{ route('employee_blacklist.index') }}" method="GET" class="form-inline">
            <select name="employee_id" class="form-control select2" style="width: 250px;" onchange="this.form.submit()">
                <option value="">-- Filter by Employee --</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                        {{ $employee->name }} ({{ $employee->employee_card_no }})
                    </option>
                @endforeach
            </select>
        </form>
        
        {{-- Buttons with spacing --}}
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('employee.index') }}" class="btn btn-primary me-2 mb-2">
            <i class="fas fa-user-slash"></i> Blacklist Employee
        </a>

        <a href="{{ route('employee_blacklist.export', ['employee_id' => request('employee_id')]) }}"
           class="btn btn-success mb-2">
            <i class="fas fa-file-excel"></i> Export Excel
        </a>
    </div>
         
        
    </div>

    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">Blacklisted Employees</h3>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Employee Name</th>

                        <th>Staff Card No</th>
                        <th>Position </th>
                        <th>Department</th>
                        <th>Office</th>
                        <th>Blacklisted At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($blacklists as $index => $blacklist)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $blacklist->name ?? '-' }}</td>
                            <td>{{ $blacklist->employee_card_no ?? '-' }}</td>
                            <td>{{ optional(optional(optional($blacklist->employeeHistory)->positionHistory)->position)->position_name ?? '-' }}</td>
                            <td>{{ optional(optional(optional($blacklist->employeeHistory)->positionHistory)->department)->department_name ?? '-' }}</td>
                            <td>{{ optional(optional(optional($blacklist->employeeHistory)->positionHistory)->office)->office_name ?? '-' }}</td>

                            <td>{{ $blacklist->created_at?->format('d-m-Y') }}</td>
                            
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No blacklisted employees found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('custom-js')
<script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>
<script>
    $(document).ready(function () {
        $('.select2').select2({
            theme: 'bootstrap4',
            placeholder: 'Select Employee'
        });
    });
</script>
@endsection
