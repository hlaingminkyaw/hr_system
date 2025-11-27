@extends('layouts.layout')

@section('content_header')
    Employee / Add to Blacklist
@endsection

@section('custom-css')
    <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
@endsection

@section('content')
<div class="container-fluid">
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">Blacklist Employee</h3>
        </div>

        <form action="{{ route('employee_blacklist.store') }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="form-group">
                    <label for="employee_id">Employee</label>
                    <select name="employee_id" class="form-control select2" required>
                        <option value="">-- Select Employee --</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}">
                                {{ $employee->name }} - {{ $employee->employee_card_no }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mt-3">
                    <label for="reason">Reason</label>
                    <textarea name="reason" class="form-control" rows="3" placeholder="Enter reason (optional)"></textarea>
                </div>
            </div>

            <div class="card-footer bg-light text-right">
                <button type="submit" class="btn btn-danger">Blacklist Employee</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('custom-js')
    <script src="{{ asset('plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
    <script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>
    <script>
        $(function () {
            $('.select2').select2({
                theme: 'bootstrap4'
            });
        });
    </script>
@endsection
