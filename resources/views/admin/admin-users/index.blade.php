@extends('admin.layouts.app')
@section('title', 'Admin Users')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Admin Users</h3>
        <a href="{{ route('admin.admin-users.create') }}" class="btn btn-primary">+ Add Admin</a>
    </div>

    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($admins as $admin)
                <tr>
                    <td>{{ $admin->name }}</td>
                    <td>{{ $admin->email }}</td>
                    <td>{{ $admin->adminRole->name ?? 'No Role' }}</td>
                    <td>
                        <a href="{{ route('admin.admin-users.edit', $admin) }}" class="btn btn-sm btn-warning">Edit</a>
                        @if ($admin->id !== auth()->id())
                            <form action="{{ route('admin.admin-users.destroy', $admin) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Remove this admin?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Remove</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
