@extends('layouts.main')

@section('page-title', 'Add Ticket Price')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="fas fa-plus-circle me-2"></i>Add Ticket Price</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('tickets.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Route</label>
                        <select name="route_id" class="form-select @error('route_id') is-invalid @enderror">
                            <option value="">Select Route</option>
                            @foreach($routes as $route)
                                <option value="{{ $route->id }}" {{ old('route_id') == $route->id ? 'selected' : '' }}>
                                    {{ $route->route_name }} ({{ $route->start_point }} → {{ $route->end_point }})
                                </option>
                            @endforeach
                        </select>
                        @error('route_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Bus</label>
                        <select name="bus_id" class="form-select @error('bus_id') is-invalid @enderror">
                            <option value="">Select Bus</option>
                            @foreach($buses as $bus)
                                <option value="{{ $bus->id }}" {{ old('bus_id') == $bus->id ? 'selected' : '' }}>
                                    {{ $bus->bus_name }} ({{ $bus->bus_number }})
                                </option>
                            @endforeach
                        </select>
                        @error('bus_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ticket Type</label>
                        <select name="ticket_type" class="form-select @error('ticket_type') is-invalid @enderror">
                            <option value="">Select Type</option>
                            <option value="standard" {{ old('ticket_type') == 'standard' ? 'selected' : '' }}>Standard</option>
                            <option value="student" {{ old('ticket_type') == 'student' ? 'selected' : '' }}>Student</option>
                            <option value="senior" {{ old('ticket_type') == 'senior' ? 'selected' : '' }}>Senior Citizen</option>
                            <option value="monthly" {{ old('ticket_type') == 'monthly' ? 'selected' : '' }}>Monthly Pass</option>
                        </select>
                        @error('ticket_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Price (PKR)</label>
                        <input type="number" name="price" step="0.01"
                            class="form-control @error('price') is-invalid @enderror"
                            value="{{ old('price') }}" placeholder="e.g. 50.00">
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="">Select Status</option>
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i>Save Ticket
                        </button>
                        <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary px-4">
                            <i class="fas fa-arrow-left me-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection