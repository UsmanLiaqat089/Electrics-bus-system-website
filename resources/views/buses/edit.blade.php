@extends('layouts.main')

@section('page-title', 'Edit Bus')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="fas fa-edit me-2"></i>Edit Bus</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('buses.update', $bus) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Bus Number</label>
                        <input type="text" name="bus_number"
                            class="form-control @error('bus_number') is-invalid @enderror"
                            value="{{ old('bus_number', $bus->bus_number) }}">
                        @error('bus_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Bus Name</label>
                        <input type="text" name="bus_name"
                            class="form-control @error('bus_name') is-invalid @enderror"
                            value="{{ old('bus_name', $bus->bus_name) }}">
                        @error('bus_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Capacity</label>
                        <input type="number" name="capacity"
                            class="form-control @error('capacity') is-invalid @enderror"
                            value="{{ old('capacity', $bus->capacity) }}">
                        @error('capacity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="active" {{ $bus->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $bus->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i>Update Bus
                        </button>
                        <a href="{{ route('buses.index') }}" class="btn btn-outline-secondary px-4">
                            <i class="fas fa-arrow-left me-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection