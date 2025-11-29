@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            @if(request()->routeIs('student.scholarships'))
                <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary mb-3">
                    <i class="bi bi-arrow-left"></i> Back to Dashboard
                </a>
            @endif
            <h2>Available Scholarships</h2>
        </div>
        @auth
            @if(auth()->user()->is_admin)
                <div class="col-md-4 text-end">
                    <a href="{{ route('scholarships.create') }}" class="btn btn-primary">+ Add Scholarship</a>
                </div>
            @endif
        @endauth
    </div>

    @if($scholarships->count())
        <div class="row g-4">
            @foreach($scholarships as $scholarship)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ $scholarship->title }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($scholarship->description, 100) }}</p>
                            
                            @if($scholarship->deadline)
                                <p class="text-sm">
                                    <strong>Deadline:</strong> {{ $scholarship->deadline->format('M d, Y') }}
                                </p>
                            @endif

                            @if($scholarship->requirements)
                                <p class="text-sm"><strong>Requirements:</strong></p>
                                <ul class="small">
                                    @foreach($scholarship->requirements as $req)
                                        <li>{{ $req }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                        <div class="card-footer bg-white">
                            <a href="{{ route('scholarships.show', $scholarship) }}" class="btn btn-sm btn-outline-primary">View Details</a>
                            @auth
                                @if(!auth()->user()->is_admin)
                                    <form method="POST" action="{{ route('applications.store', $scholarship->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Apply</button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $scholarships->links() }}
        </div>
    @else
        <div class="alert alert-info">No scholarships available at this time.</div>
    @endif
</div>
@endsection
