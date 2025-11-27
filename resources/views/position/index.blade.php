@extends('layouts.layout')
@section('content_header')
Position List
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
                    <form action="{{ route('position.export') }}" method="GET">
                        {{-- <input type="hidden" name="heading"
                            value='No.,Branch Name,District Name,Township Name,Office Name,Punishment,Employee Name'>
                        <input type="hidden" name="title" value="{{ __('emp_punishment.sub_title') }}"> --}}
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
                            @foreach ($positions as $position)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $position->position_name }}</td>
                                    <td>
                                        <a href="{{ route('position.edit', $position->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-edit"></i>Edit</a>
                            
                                        <a href="#" class="btn btn-sm btn-danger"
                                            onclick="event.preventDefault(); if(confirm('Are you sure you want to delete this position?')) { document.getElementById('del-{{ $position->id }}').submit(); }">
                                            <i class="fas fa-trash"></i> Delete</a>
                            
                                        <form action="{{ route('position.destroy', $position->id) }}" method="POST"
                                            id="del-{{ $position->id }}">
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
