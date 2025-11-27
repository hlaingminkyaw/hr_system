@extends('layouts.layout')
@section('content_header')
Change Absence to Replacement
@endsection
@section('content')
    <!-- general form elements -->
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
        <div class="card card-outline card-primary">
            <!-- form start -->
            <form action="{{ route('leave_management.save_absence_to_shift', ['id' => $id]) }}" method="POST">
                @csrf
                <div class="card-body">
                    <input type="hidden" name="absence_id" value="{{ $id }}">
                    
                    <div class="col form-group">
                        <label>Choose Shift Date</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="far fa-calendar-alt"></i>
                                </span>
                            </div>
                            <input type="date" name="change_date" class="form-control float-right" id=""
                                value="" required>
                        </div>
                    </div>
                </div>
                <!-- /.card-body -->
            
                <div class="card-footer bg-light">
                    <button type="submit" class="btn btn-primary float-right text-white">Update</button>
                </div>
            </form>
            
        </div>
    </div>
    <!-- /.card -->
@endsection

@section('custom-js')
<script>
   
</script>
@endsection
