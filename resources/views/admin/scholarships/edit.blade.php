@extends('layouts.app')

@section('content')
<h3 class="mb-4">Edit: {{ $scholarship->name }}</h3>

<form method="POST" action="{{ route('admin.scholarships.update', $scholarship->id) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ $scholarship->name }}" required>
    </div>

    <div class="mb-3">
        <label>Slots</label>
        <input type="number" name="slots" class="form-control" value="{{ $scholarship->slots }}" required>
    </div>

    <button class="btn btn-success">Update</button>
</form>
@endsection
