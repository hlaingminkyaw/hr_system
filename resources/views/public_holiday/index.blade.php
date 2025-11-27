@extends('layouts.layout')
@section('content_header')
Public Holiday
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
                <div class="card-body table-responsive">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Public Holiday Name</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $i = 1;
                            @endphp
                            @foreach ($public_holiday as $holiday)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $holiday->public_holiday_name }}</td>
                                    <td>{{ $holiday->public_holiday_date }}</td>
                                    <td>
                                        <a href="{{ route('public_holiday.edit', $holiday->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-edit"></i>Edit</a>
                            
                                        <a href="#" class="btn btn-sm btn-danger"
                                            onclick="event.preventDefault(); if(confirm('Are you sure you want to delete this department?')) { document.getElementById('del-{{ $holiday->id }}').submit(); }">
                                            <i class="fas fa-trash"></i> Delete</a>
                            
                                        <form action="{{ route('public_holiday.destroy', $holiday->id) }}" method="POST"
                                            id="del-{{ $holiday->id }}">
                                            @method('DELETE')
                                            @csrf
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div>
@endsection
