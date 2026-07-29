@extends('dashboard.layout')
<a class="btn btn-primary" href="{{ route('post.create') }}">Create</a>

<div class="overflow-x-auto mt-4">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Posted</th>
                <th>Category</th>
                <th>Options</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($posts as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->title }}</td>
                <td>{{ $p->posted }}</td>
                <td>{{ $p->category->title }}</td>
                <td "flex gap-2">
                            <form action="{{ route('post.destroy', $p) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este post?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn-sm btn-danger" type="submit">Delete</button>
                            </form>
                    <a class="btn-sm btn-secondary" href="{{ route('post.edit', $p->id) }}" target="_blank">Edit</a></td>
            @endforeach
        </tbody>
    </table>
    {{ $posts->links() }}
</div>

