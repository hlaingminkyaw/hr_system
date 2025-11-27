@extends('layouts.layout')
@section('content_header')
Office List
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
                    <form action="{{ route('office.export') }}" method="GET">
                        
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
                            @foreach ($offices as $office)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $office->office_name }}</td>
                                    <td>
                                        <a href="{{ route('office.edit', $office->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-edit"></i>Edit</a>
                            
                                        <a href="#" class="btn btn-sm btn-danger"
                                            onclick="event.preventDefault(); if(confirm('Are you sure you want to delete this office?')) { document.getElementById('del-{{ $office->id }}').submit(); }">
                                            <i class="fas fa-trash"></i> Delete</a>
                            
                                        <form action="{{ route('office.destroy', $office->id) }}" method="POST"
                                            id="del-{{ $office->id }}">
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
