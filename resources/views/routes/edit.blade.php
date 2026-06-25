@extends('layouts.main')

@section('page-title', 'Edit Route')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="fas fa-edit me-2"></i>Edit Route</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('routes.update', $route) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Route Name</label>
                        <input type="text" name="route_name"
                            class="form-control @error('route_name') is-invalid @enderror"
                            value="{{ old('route_name', $route->route_name) }}">
                        @error('route_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Start Point</label>
                            <input type="text" name="start_point"
                                class="form-control @error('start_point') is-invalid @enderror"
                                value="{{ old('start_point', $route->start_point) }}">
                            @error('start_point') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">End Point</label>
                            <input type="text" name="end_point"
                                class="form-control @error('end_point') is-invalid @enderror"
                                value="{{ old('end_point', $route->end_point) }}">
                            @error('end_point') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Distance (km)</label>
                        <input type="number" name="distance" step="0.01"
                            class="form-control @error('distance') is-invalid @enderror"
                            value="{{ old('distance', $route->distance) }}">
                        @error('distance') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Departure Time</label>
                            <input type="time" name="departure_time"
                                class="form-control @error('departure_time') is-invalid @enderror"
                                value="{{ old('departure_time', $route->departure_time) }}">
                            @error('departure_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Arrival Time</label>
                            <input type="time" name="arrival_time"
                                class="form-control @error('arrival_time') is-invalid @enderror"
                                value="{{ old('arrival_time', $route->arrival_time) }}">
                            @error('arrival_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="active" {{ $route->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $route->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i>Update Route
                        </button>
                        <a href="{{ route('routes.index') }}" class="btn btn-outline-secondary px-4">
                            <i class="fas fa-arrow-left me-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection