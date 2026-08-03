@extends('admin.layouts.app')
@section('title', 'Edit Admin User')

@section('content')
    <h3>Edit Admin User</h3>
    <form action="{{ route('admin.admin-users.update', $adminUser) }}" method="POST" class="bg-white p-4 rounded">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="{{ $adminUser->name }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" value="{{ $adminUser->email }}" disabled>
            <small class="text-muted">Email cannot be changed here.</small>
        </div>
        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="admin_role_id" class="form-control" required>
                @foreach ($roles as $role)
                    <option value="{{ $role->id }}" {{ $adminUser->admin_role_id == $role->id ? 'selected' : '' }}>
                        {{ $role->name }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-primary">Update Admin</button>
    </form>
@endsection
