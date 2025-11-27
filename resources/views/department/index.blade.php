@extends('layouts.layout')
@section('content_header')
Department List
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
                <div class="card-header">
                    <form action="{{ route('department.export') }}" method="GET">
                        
                        <button class="btn btn-success" name="export" value="export"><i class="fas fa-file-excel"></i>
                            Export</button>
                    </form>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $i = 1;
                            @endphp
                            @foreach ($departments as $department)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $department->department_name }}</td>
                                    <td>
                                        <a href="{{ route('department.edit', $department->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-edit"></i>Edit</a>
                            
                                        <a href="#" class="btn btn-sm btn-danger"
                                            onclick="event.preventDefault(); if(confirm('Are you sure you want to delete this department?')) { document.getElementById('del-{{ $department->id }}').submit(); }">
                                            <i class="fas fa-trash"></i> Delete</a>
                            
                                        <form action="{{ route('department.destroy', $department->id) }}" method="POST"
                                            id="del-{{ $department->id }}">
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
