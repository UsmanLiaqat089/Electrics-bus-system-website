@extends('layouts.main')

@section('page-title', 'Routes Management')

@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="fas fa-route me-2"></i>All Routes</h6>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('routes.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i>Add New Route
            </a>
        @endif
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Route Name</th>
                    <th>Start Point</th>
                    <th>End Point</th>
                    <th>Distance</th>
                    <th>Status</th>
                    @if(auth()->user()->isAdmin())
                        <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($routes as $route)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $route->route_name }}</strong></td>
                    <td><i class="fas fa-map-marker-alt me-1 text-success"></i>{{ $route->start_point }}</td>
                    <td><i class="fas fa-map-marker-alt me-1 text-danger"></i>{{ $route->end_point }}</td>
                    <td>{{ $route->distance }} km</td>
                    <td>
                        <span class="{{ $route->status == 'active' ? 'badge-active' : 'badge-inactive' }}">
                            {{ ucfirst($route->status) }}
                        </span>
                    </td>
                    @if(auth()->user()->isAdmin())
                        <td>
                            <a href="{{ route('routes.edit', $route) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('routes.destroy', $route) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="{{ auth()->user()->isAdmin() ? 7 : 6 }}" class="text-center text-muted py-4">
                        <i class="fas fa-route fa-2x mb-2 d-block"></i>
                        No routes found. Add your first route!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        {{ $routes->links() }}
    </div>
</div>

@endsection