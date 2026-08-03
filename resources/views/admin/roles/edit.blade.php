@extends('admin.layouts.app')
@section('title', 'Edit Role')

@section('content')
    <h3>Edit Role</h3>
    <form action="{{ route('admin.roles.update', $role) }}" method="POST" class="bg-white p-4 rounded">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Role Name</label>
            <input type="text" name="name" class="form-control" value="{{ $role->name }}" required>
        </div>

        <label class="form-label">Permissions</label>
        @foreach ($permissions as $group => $perms)
            <div class="mb-3">
                <h6 class="text-muted">{{ $group }}</h6>
                @foreach ($perms as $perm)
                    <div class="form-check">
                        <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" class="form-check-input"
                            id="perm{{ $perm->id }}" {{ in_array($perm->id, $rolePermissionIds) ? 'checked' : '' }}>
                        <label class="form-check-label" for="perm{{ $perm->id }}">{{ $perm->name }}</label>
                    </div>
                @endforeach
            </div>
        @endforeach

        <button class="btn btn-primary">Update Role</button>
    </form>
@endsection
