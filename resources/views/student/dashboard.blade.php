@extends('layouts.app')

@section('content')
<style>
    .dashboard-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 3.5rem 2.5rem;
        margin-bottom: 3rem;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.25);
        position: relative;
        overflow: hidden;
    }

    .dashboard-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 400px;
        height: 400px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }

    .dashboard-header h1 {
        font-size: 2.8rem;
        font-weight: 800;
        margin-bottom: 0.3rem;
        position: relative;
        z-index: 1;
    }

    .dashboard-header p {
        font-size: 1.1rem;
        opacity: 0.95;
        position: relative;
        z-index: 1;
    }

    .action-card {
        border: none;
        border-radius: 16px;
        padding: 2.5rem 2rem;
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        text-decoration: none;
        color: inherit;
        display: block;
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .action-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.1);
        transition: left 0.3s ease;
        z-index: 0;
    }

    .action-card:hover::before {
        left: 100%;
    }

    .action-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }

    .action-card > * {
        position: relative;
        z-index: 1;
    }

    .action-card-scholarships {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .action-card-profile {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }

    .action-card-applied {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
    }

    .action-card h4 {
        font-weight: 700;
        font-size: 1.4rem;
        margin-bottom: 0.8rem;
    }

    .action-card p {
        font-size: 0.95rem;
        opacity: 0.95;
        margin-bottom: 1rem;
    }

    .action-card-icon {
        font-size: 3rem;
        margin-bottom: 1.2rem;
        opacity: 0.95;
    }

    .count-badge {
        display: inline-block;
        background: rgba(255,255,255,0.25);
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-size: 0.85rem;
        font-weight: 600;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.3);
    }

    .applications-section {
        margin-bottom: 2.5rem;
    }

    .applications-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: #667eea;
        margin-bottom: 1.8rem;
    }

    .app-card {
        background: white;
        border-left: 4px solid #667eea;
        border-radius: 12px;
        padding: 1.5rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }

    .app-card:hover {
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        transform: translateX(4px);
    }

    .app-card h6 {
        color: #333;
        font-weight: 700;
        margin-bottom: 0.8rem;
        font-size: 1rem;
    }

    .app-card p {
        margin-bottom: 0.6rem;
        color: #666;
        font-size: 0.9rem;
    }

    .badge {
        font-weight: 600;
        padding: 0.5rem 0.9rem;
        border-radius: 8px;
    }

    .current-scholarship-card {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        border: none;
        border-radius: 16px;
        padding: 2.5rem;
        color: white;
        box-shadow: 0 15px 40px rgba(17, 153, 142, 0.25);
        margin-top: 2.5rem;
        position: relative;
        overflow: hidden;
    }

    .current-scholarship-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 400px;
        height: 400px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }

    .current-scholarship-card > * {
        position: relative;
        z-index: 1;
    }

    .current-scholarship-card h5 {
        font-weight: 700;
        font-size: 1.1rem;
        opacity: 0.95;
        margin-bottom: 0.8rem;
    }

    .current-scholarship-card p {
        font-size: 1.6rem;
        font-weight: 800;
        margin-bottom: 0;
    }

    .empty-state {
        background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
        border: 2px dashed #667eea;
        border-radius: 12px;
        padding: 2.5rem;
        text-align: center;
        color: #667eea;
    }

    .empty-state i {
        font-size: 2.5rem;
        margin-bottom: 1rem;
        opacity: 0.8;
    }

    .empty-state p {
        margin-bottom: 1.5rem;
        font-weight: 500;
    }
</style>

<div class="container">
    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <h1>Welcome back, {{ auth()->user()->name }}! 👋</h1>
        <p>Manage your scholarship applications and track opportunities</p>
    </div>

    <!-- Action Cards Row -->
    <div class="row g-4 mb-5">
        <!-- Browse Scholarships Card -->
        <div class="col-lg-4 col-md-6">
            <a href="{{ route('student.scholarships') }}" class="action-card action-card-scholarships">
                <div class="action-card-icon">🎓</div>
                <h4>Browse Scholarships</h4>
                <p>Discover available funding opportunities</p>
                <div class="count-badge">Available Now</div>
            </a>
        </div>

        <!-- My Profile Card -->
        <div class="col-lg-4 col-md-6">
            <button class="action-card action-card-profile w-100" data-bs-toggle="modal" data-bs-target="#profileModal" style="border: none; cursor: pointer;">
                <div class="action-card-icon">👤</div>
                <h4>My Profile</h4>
                <p>View and manage your profile information</p>
                <div class="count-badge">{{ auth()->user()->course ?? 'Update' }}</div>
            </button>
        </div>

        <!-- Applications Card -->
        <div class="col-lg-4 col-md-6">
            <div class="action-card action-card-applied">
                <div class="action-card-icon">📋</div>
                <h4>My Applications</h4>
                <p>Track all your scholarship applications</p>
                <div class="count-badge">{{ count($applied) }} Active</div>
            </div>
        </div>
    </div>

    <!-- Applied Scholarships Section -->
    <div class="applications-section">
        @if(count($applied) > 0)
            <h5 class="applications-title">
                <i class="bi bi-list-check"></i> Your Applications ({{ count($applied) }})
            </h5>
            <div class="row">
                @foreach($applied as $application)
                <div class="col-lg-6 col-md-12 mb-3">
                    <div class="app-card">
                        <h6>{{ $application->scholarship->title }}</h6>
                        @if($application->scholarship->deadline)
                            <p class="mb-1">
                                <i class="bi bi-calendar-event"></i>
                                <strong>Deadline:</strong> {{ $application->scholarship->deadline->format('M d, Y') }}
                            </p>
                        @endif
                        <p>
                            @if($application->status === 'applied')
                                <span class="badge bg-info">⏳ Pending Review</span>
                            @elseif($application->status === 'accepted')
                                <span class="badge bg-success">✅ Accepted</span>
                            @elseif($application->status === 'rejected')
                                <span class="badge bg-danger">❌ Rejected</span>
                            @else
                                <span class="badge bg-secondary">{{ ucfirst($application->status) }}</span>
                            @endif
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <p>You haven't applied to any scholarships yet.</p>
                <a href="{{ route('student.scholarships') }}" class="btn btn-primary">Browse Scholarships</a>
            </div>
        @endif
    </div>

    <!-- Current Scholarship Section -->
    @if($current)
    <div class="current-scholarship-card">
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <div>
                <h5>🏆 Current Active Scholarship</h5>
                <p class="mb-0">{{ $current->title }}</p>
            </div>
            <div style="font-size: 4rem; opacity: 0.2;">✓</div>
        </div>
    </div>
    @endif
</div>

{{-- PROFILE MODAL --}}
@include('student.profile-modal')

@endsection
