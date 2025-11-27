@extends('layouts.layout')
@section('content_header')
Shift List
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
                                <th>Name</th>
                                <th>Duration</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $i = 1;
                            @endphp
                            @foreach ($shifts as $shift)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $shift->shift_name }}</td>

                                    @php
                                        // Convert check-in and check-out times to 12-hour format with am/pm
                                        $check_in_time = date('g:i a', strtotime($shift->check_in_time));
                                        $check_out_time = date('g:i a', strtotime($shift->check_out_time));
                                    
                                        // Replace 'morning' with 'Morning'
                                        $shift_name = ucfirst($shift->shift_name);
                                    
                                        // Concatenate the shift name and formatted times
                                        $text = $check_in_time . ' - ' . $check_out_time;

                                    @endphp

                                    <td>{{ $text }}</td>
                                    
                                    <td>
                                        
                                        <a href="{{ route('shift.edit', $shift->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-edit"></i>Edit</a>
                                        
                                        
                                        <a href="#" class="btn btn-sm btn-danger"
                                        onclick="event.preventDefault(); if(confirm('Are you sure you want to delete this shift?')) { document.getElementById('del-{{ $shift->id }}').submit(); }">
                                        <i class="fas fa-trash"></i> Delete</a>
                            
                                        <form action="{{ route('shift.destroy', $shift->id) }}" method="POST"
                                            id="del-{{ $shift->id }}">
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
