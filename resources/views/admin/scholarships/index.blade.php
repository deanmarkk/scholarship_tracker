@extends('layouts.app')

@section('content')
<h3 class="mb-4">Scholarships</h3>

<a href="{{ route('admin.scholarships.create') }}" class="btn btn-primary mb-3">Add Scholarship</a>

<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>Name</th>
            <th>Slots</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($scholarships as $s)
        <tr>
            <td>{{ $s->name }}</td>
            <td>{{ $s->slots }}</td>
            <td>
                <a href="{{ route('admin.scholarships.edit', $s->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form method="POST" action="{{ route('admin.scholarships.delete', $s->id) }}" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
