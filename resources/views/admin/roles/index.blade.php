@extends('admin.layouts.app')
@section('title', 'Roles')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Admin Roles</h3>
        <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">+ Add Role</a>
    </div>

    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Role</th>
                <th>Users</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($roles as $role)
                <tr>
                    <td>{{ $role->name }} @if ($role->slug === 'super-admin')
                            <span class="badge bg-primary">System</span>
                        @endif
                    </td>
                    <td>{{ $role->users_count }}</td>
                    <td>
                        <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-warning">Edit</a>
                        @if ($role->slug !== 'super-admin')
                            <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Delete this role?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
