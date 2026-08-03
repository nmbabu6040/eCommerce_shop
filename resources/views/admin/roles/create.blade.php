@extends('admin.layouts.app')
@section('title', 'Add Role')

@section('content')
    <h3>Add Role</h3>
    <form action="{{ route('admin.roles.store') }}" method="POST" class="bg-white p-4 rounded">
        @csrf
        <div class="mb-3">
            <label class="form-label">Role Name</label>
            <input type="text" name="name" class="form-control" placeholder="e.g. Inventory Manager" required>
        </div>

        <label class="form-label">Permissions</label>
        @foreach ($permissions as $group => $perms)
            <div class="mb-3">
                <h6 class="text-muted">{{ $group }}</h6>
                @foreach ($perms as $perm)
                    <div class="form-check">
                        <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" class="form-check-input"
                            id="perm{{ $perm->id }}">
                        <label class="form-check-label" for="perm{{ $perm->id }}">{{ $perm->name }}</label>
                    </div>
                @endforeach
            </div>
        @endforeach

        <button class="btn btn-primary">Save Role</button>
    </form>
@endsection
