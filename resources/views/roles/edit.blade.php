@extends('layouts.layout')

@section('content_header')
    <h1>Edit Role</h1>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card card-outline card-primary">
        <form action="{{ route('roles.update', $role->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="form-group">
                    <label for="name">Role Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $role->name }}" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="permissions">Permissions</label>
                    <div class="row">
                        @foreach($permissions as $permission)
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                        class="form-check-input"
                                        {{ $role->permissions->contains($permission->id) ? 'checked' : '' }}>
                                    <label class="form-check-label">{{ $permission->name }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @error('permissions')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="card-footer bg-light">
                <button type="submit" class="btn btn-primary float-right">Update Role</button>
            </div>
        </form>
    </div>
</div>
@endsection
