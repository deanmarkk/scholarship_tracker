@extends('layouts.app')

@section('content')
<h3 class="mb-4">Create Scholarship</h3>

<form method="POST" action="{{ route('admin.scholarships.store') }}">
    @csrf

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Slots</label>
        <input type="number" name="slots" class="form-control" required>
    </div>

    <button class="btn btn-success">Save</button>
</form>
@endsection
