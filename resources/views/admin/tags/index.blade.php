@extends('admin.layouts.app')
@section('title', 'Tags')

@section('content')
    <h3 class="mb-4">Tags</h3>

    <div class="card p-4 mb-4">
        <form action="{{ route('admin.tags.store') }}" method="POST" class="d-flex gap-2">
            @csrf
            <input type="text" name="name" class="form-control" placeholder="New tag name" required>
            <button class="btn btn-primary">Add Tag</button>
        </form>
    </div>

    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tags as $tag)
                <tr>
                    <td>{{ $tag->name }}</td>
                    <td>
                        <form action="{{ route('admin.tags.destroy', $tag) }}" method="POST"
                            onsubmit="return confirm('Delete tag?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $tags->links() }}
@endsection
