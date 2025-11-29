@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h2>{{ $scholarship->title }}</h2>

            <div class="card mt-4">
                <div class="card-body">
                    <h5 class="card-title">Description</h5>
                    <p>{{ $scholarship->description }}</p>

                    @if($scholarship->deadline)
                        <p><strong>Application Deadline:</strong> {{ $scholarship->deadline->format('F d, Y') }}</p>
                    @endif

                    @if($scholarship->requirements)
                        <h5 class="mt-4">Requirements</h5>
                        <ul>
                            @foreach($scholarship->requirements as $req)
                                <li>{{ $req }}</li>
                            @endforeach
                        </ul>
                    @endif

                    <div class="mt-4">
                        <a href="{{ route('scholarships.index') }}" class="btn btn-secondary">Back to Scholarships</a>
                        @auth
                            @if(!auth()->user()->is_admin)
                                <form method="POST" action="{{ route('applications.store', $scholarship->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success">Apply Now</button>
                                </form>
                            @else
                                <a href="{{ route('scholarships.edit', $scholarship) }}" class="btn btn-warning">Edit</a>
                                <form method="POST" action="{{ route('scholarships.destroy', $scholarship) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
