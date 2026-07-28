@extends('dashboard.layout')
<a href="{{ route('post.create') }}">Crear</a>
<div class="over-flow-x-auto">
    <table class="table">
        <thead>
            <tr class="">
                <th class="">ID</th>
                <th>Title</th>
                <th>Posted</th>
                <th>Category</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($posts as $p)
            <tr class="border-b">
                <td>{{ $p->id }}</td>
                <td>{{ $p->title }}</td>
                <td>{{ $p->posted }}</td>
                <td>{{ $p->category->title }}</td>
            @endforeach
        </tbody>
    </table>
    {{ $posts->links() }}
</div>

