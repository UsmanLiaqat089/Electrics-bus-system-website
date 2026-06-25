@extends('layouts.main')

@section('page-title', 'Add New Bus')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="fas fa-plus-circle me-2"></i>Add New Bus</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('buses.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Bus Number</label>
                        <input type="text" name="bus_number"
                            class="form-control @error('bus_number') is-invalid @enderror"
                            value="{{ old('bus_number') }}" placeholder="e.g. EB-001">
                        @error('bus_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Bus Name</label>
                        <input type="text" name="bus_name"
                            class="form-control @error('bus_name') is-invalid @enderror"
                            value="{{ old('bus_name') }}" placeholder="e.g. City Express">
                        @error('bus_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Capacity</label>
                        <input type="number" name="capacity"
                            class="form-control @error('capacity') is-invalid @enderror"
                            value="{{ old('capacity') }}" placeholder="e.g. 50">
                        @error('capacity')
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
                            <i class="fas fa-save me-2"></i>Save Bus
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