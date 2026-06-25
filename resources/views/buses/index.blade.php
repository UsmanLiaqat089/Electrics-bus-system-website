@extends('layouts.main')

@section('page-title', 'Buses Management')

@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="fas fa-bus me-2"></i>All Buses</h6>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('buses.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i>Add New Bus
            </a>
        @endif
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Bus Number</th>
                    <th>Bus Name</th>
                    <th>Capacity</th>
                    <th>Status</th>
                    @if(auth()->user()->isAdmin())
                        <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($buses as $bus)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $bus->bus_number }}</strong></td>
                    <td>{{ $bus->bus_name }}</td>
                    <td><i class="fas fa-users me-1 text-muted"></i>{{ $bus->capacity }}</td>
                    <td>
                        <span class="{{ $bus->status == 'active' ? 'badge-active' : 'badge-inactive' }}">
                            {{ ucfirst($bus->status) }}
                        </span>
                    </td>
                    @if(auth()->user()->isAdmin())
                        <td>
                            <a href="{{ route('buses.edit', $bus) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('buses.destroy', $bus) }}" method="POST" class="d-inline">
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
                    <td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}" class="text-center text-muted py-4">
                        <i class="fas fa-bus fa-2x mb-2 d-block"></i>
                        No buses found. Add your first bus!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        {{ $buses->links() }}
    </div>
</div>

@endsection