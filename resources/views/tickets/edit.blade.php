@extends('layouts.main')

@section('page-title', 'Edit Ticket Price')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="fas fa-edit me-2"></i>Edit Ticket Price</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('tickets.update', $ticket) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Route</label>
                        <select name="route_id" class="form-select @error('route_id') is-invalid @enderror">
                            @foreach($routes as $route)
                                <option value="{{ $route->id }}" {{ $ticket->route_id == $route->id ? 'selected' : '' }}>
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
                            @foreach($buses as $bus)
                                <option value="{{ $bus->id }}" {{ $ticket->bus_id == $bus->id ? 'selected' : '' }}>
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
                            <option value="standard" {{ $ticket->ticket_type == 'standard' ? 'selected' : '' }}>Standard</option>
                            <option value="student" {{ $ticket->ticket_type == 'student' ? 'selected' : '' }}>Student</option>
                            <option value="senior" {{ $ticket->ticket_type == 'senior' ? 'selected' : '' }}>Senior Citizen</option>
                            <option value="monthly" {{ $ticket->ticket_type == 'monthly' ? 'selected' : '' }}>Monthly Pass</option>
                        </select>
                        @error('ticket_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Price (PKR)</label>
                        <input type="number" name="price" step="0.01"
                            class="form-control @error('price') is-invalid @enderror"
                            value="{{ old('price', $ticket->price) }}">
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="active" {{ $ticket->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $ticket->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i>Update Ticket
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