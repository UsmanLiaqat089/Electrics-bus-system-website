@extends('layouts.main')

@section('page-title', 'Dashboard')

@section('content')

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1" style="font-size: 13px;">Total Buses</p>
                    <h3 class="fw-bold mb-0">{{ $totalBuses }}</h3>
                </div>
                <div class="stat-icon" style="background: linear-gradient(135deg, #1a73e8, #0d47a1);">
                    <i class="fas fa-bus"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('buses.index') }}" class="text-primary text-decoration-none" style="font-size: 13px;">
                    View all buses <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1" style="font-size: 13px;">Total Routes</p>
                    <h3 class="fw-bold mb-0">{{ $totalRoutes }}</h3>
                </div>
                <div class="stat-icon" style="background: linear-gradient(135deg, #34a853, #1e8e3e);">
                    <i class="fas fa-route"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('routes.index') }}" class="text-success text-decoration-none" style="font-size: 13px;">
                    View all routes <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1" style="font-size: 13px;">Ticket Prices</p>
                    <h3 class="fw-bold mb-0">{{ $totalTickets }}</h3>
                </div>
                <div class="stat-icon" style="background: linear-gradient(135deg, #fbbc04, #f29900);">
                    <i class="fas fa-ticket-alt"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('tickets.index') }}" class="text-warning text-decoration-none" style="font-size: 13px;">
                    View all tickets <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1" style="font-size: 13px;">Total Staff</p>
                    <h3 class="fw-bold mb-0">{{ $totalStaff }}</h3>
                </div>
                <div class="stat-icon" style="background: linear-gradient(135deg, #ea4335, #c5221f);">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="mt-3">
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('staff.index') }}" class="text-danger text-decoration-none" style="font-size: 13px;">
                        View all staff <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                @else
                    <span class="text-muted" style="font-size: 13px;">Admin access only</span>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="mb-0 fw-bold">⚡ Quick Actions</h6>
    </div>
    <div class="card-body">
        @if(auth()->user()->isAdmin())
        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <a href="{{ route('buses.create') }}" class="btn btn-primary w-100 py-3">
                    <i class="fas fa-plus-circle me-2"></i>Add New Bus
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('routes.create') }}" class="btn btn-success w-100 py-3">
                    <i class="fas fa-plus-circle me-2"></i>Add New Route
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('tickets.create') }}" class="btn btn-warning w-100 py-3">
                    <i class="fas fa-plus-circle me-2"></i>Add Ticket Price
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('staff.create') }}" class="btn btn-danger w-100 py-3">
                    <i class="fas fa-plus-circle me-2"></i>Add Staff Member
                </a>
            </div>
        </div>
        @endif

        {{-- ✅ FAQs button added to bottom row --}}
        <div class="row g-3">
            <div class="col-md-3">
                <a href="{{ route('find-route') }}" class="btn btn-outline-primary w-100 py-3">
                    <i class="fas fa-search-location me-2"></i>Find My Route
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('bus.timings') }}" class="btn btn-outline-success w-100 py-3">
                    <i class="fas fa-clock me-2"></i>View Bus Timings
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('ticket.checker') }}" class="btn btn-outline-warning w-100 py-3">
                    <i class="fas fa-tags me-2"></i>Ticket Checker
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('faqs.index') }}" class="btn btn-outline-info w-100 py-3">
                    <i class="fas fa-question-circle me-2"></i>FAQs
                </a>
            </div>
        </div>

    </div>
</div>

@endsection