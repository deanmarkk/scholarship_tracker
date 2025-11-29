@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h2>Edit Scholarship</h2>

            <form method="POST" action="{{ route('scholarships.update', $scholarship) }}" class="mt-4">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ $scholarship->title }}" required>
                    @error('title') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ $scholarship->description }}</textarea>
                    @error('description') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label for="deadline" class="form-label">Deadline</label>
                    <input type="date" class="form-control @error('deadline') is-invalid @enderror" id="deadline" name="deadline" value="{{ $scholarship->deadline?->format('Y-m-d') }}">
                    @error('deadline') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Requirements</label>
                    <div id="requirements-container">
                        @foreach($scholarship->requirements ?? [] as $index => $requirement)
                            <input type="text" class="form-control mb-2" name="requirements[]" value="{{ $requirement }}" placeholder="Requirement {{ $index + 1 }}">
                        @endforeach
                    </div>
                    <button type="button" class="btn btn-sm btn-secondary" onclick="addRequirement()">+ Add Requirement</button>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" {{ $scholarship->is_active ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('scholarships.show', $scholarship) }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>

<script>
function addRequirement() {
    const container = document.getElementById('requirements-container');
    const input = document.createElement('input');
    input.type = 'text';
    input.className = 'form-control mb-2';
    input.name = 'requirements[]';
    input.placeholder = 'Requirement ' + (container.children.length + 1);
    container.appendChild(input);
}
</script>
@endsection
