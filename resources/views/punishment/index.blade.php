@extends('layouts.layout')
@section('content_header')
Punishment List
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
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $i = 1;
                            @endphp
                            @foreach ($punishments as $punishment)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $punishment->punishment_name }}</td>
                                    <td>
                                        
                                        <a href="{{ route('punishment.edit', $punishment->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-edit"></i>Edit</a>
                                        
                                        
                                        <a href="#" class="btn btn-sm btn-danger"
                                        onclick="event.preventDefault(); if(confirm('Are you sure you want to delete this punishment?')) { document.getElementById('del-{{ $punishment->id }}').submit(); }">
                                        <i class="fas fa-trash"></i> Delete</a>
                            
                                        <form action="{{ route('punishment.destroy', $punishment->id) }}" method="POST"
                                            id="del-{{ $punishment->id }}">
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
