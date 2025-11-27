@extends('layouts.layout')
@section('content_header')
Education List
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
                            @foreach ($educations as $education)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $education->education_name }}</td>
                                    <td>
                                        
                                        <a href="{{ route('education.edit', $education->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-edit"></i>Edit</a>
                                        
                                        
                                        <a href="#" class="btn btn-sm btn-danger"
                                            onclick="event.preventDefault();
                                        document.getElementById('del-{{ $education->id }}').submit();">
                                            <i class="fas fa-trash"></i> Delete</a>
                                        
                                        <form action="{{ route('education.destroy', $education->id) }}" method="POST"
                                            id="del-{{ $education->id }}">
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
