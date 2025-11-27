@extends('layouts.layout')
@section('content_header')
Edit Punishment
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
            <form action="{{ route('punishment.update', $punishment->id) }}" method="POST">
                @method('PUT')
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="punishmentName">Punishment</label>
                        <input type="text" class="form-control" value="{{ $punishment->punishment_name }}"
                            name="punishmentName" placeholder="Enter Punishment" required>
                        @error('punishmentName')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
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
