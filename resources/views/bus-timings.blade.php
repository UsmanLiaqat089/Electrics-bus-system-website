@extends('layouts.main')

@section('page-title', 'Bus Timings')

@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="fas fa-clock me-2"></i>Bus Timings Schedule</h6>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('routes.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i>Add Route & Timing
            </a>
        @endif
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">#</th>
                    <th>Route Name</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Distance</th>
                    <th><i class="fas fa-sign-out-alt me-1 text-success"></i>Departure</th>
                    <th><i class="fas fa-sign-in-alt me-1 text-danger"></i>Arrival</th>
                    <th>Duration</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($routes as $i => $route)
                <tr>
                    <td class="ps-4">{{ $i + 1 }}</td>
                    <td><strong>{{ $route->route_name }}</strong></td>
                    <td><i class="fas fa-map-marker-alt text-success me-1"></i>{{ $route->start_point }}</td>
                    <td><i class="fas fa-map-marker-alt text-danger me-1"></i>{{ $route->end_point }}</td>
                    <td>{{ $route->distance }} km</td>
                    <td>
                        <span style="background:#e6f4ea;color:#1e8e3e;padding:4px 10px;border-radius:20px;font-size:13px;font-weight:600;">
                            {{ \Carbon\Carbon::createFromFormat('H:i', $route->departure_time)->format('h:i A') }}
                        </span>
                    </td>
                    <td>
                        <span style="background:#fce8e6;color:#d93025;padding:4px 10px;border-radius:20px;font-size:13px;font-weight:600;">
                            {{ \Carbon\Carbon::createFromFormat('H:i', $route->arrival_time)->format('h:i A') }}
                        </span>
                    </td>
                    <td>
                        @php
                            $dep = \Carbon\Carbon::createFromFormat('H:i', $route->departure_time);
                            $arr = \Carbon\Carbon::createFromFormat('H:i', $route->arrival_time);
                            $diff = $dep->diff($arr);
                        @endphp
                        <span class="text-muted" style="font-size:13px;">
                            {{ $diff->h }}h {{ $diff->i }}m
                        </span>
                    </td>
                    <td>
                        <span class="badge-active">Active</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-5">
                        <i class="fas fa-clock fa-3x mb-3 d-block" style="opacity:0.3;"></i>
                        <strong>No bus timings available yet.</strong><br>
                        @if(auth()->user()->isAdmin())
                            <small>Add timings when creating or editing a route.</small>
                        @else
                            <small>Please check back later.</small>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection