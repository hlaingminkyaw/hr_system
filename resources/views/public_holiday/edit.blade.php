@extends('layouts.layout')
@section('content_header')
    Create Public Holiday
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
            <form action="{{ route('public_holiday.update', $public_holiday->id) }}" method="POST">
                @method('PUT')
                @csrf
                <div class="card-body">

                    <div class="row">
                        <div class="col-4">
                            <div class="form-group">
                                <label for="">Public Holiday Name</label>
                                <input type="text" class="form-control" name="public_holiday_name" placeholder="Enter public holiday name" value="{{ $public_holiday->public_holiday_name }}"
                                    required>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label>Holiday Date</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="far fa-calendar-alt"></i>
                                        </span>
                                    </div>
                                    <input type="date" class="form-control float-right" name="public_holiday_date"value="{{ $public_holiday->public_holiday_date }}" required>
        
                                </div>
                            </div>
                        </div>
                    </div>
                   
                </div>

                
                <!-- /.card-body -->

                <div class="card-footer bg-light">
                    <button type="submit"
                        class="btn btn-primary float-right text-white">Update</button>
                </div>
            </form>
        </div>
    </div>
    <!-- /.card -->
@endsection
