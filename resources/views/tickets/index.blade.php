@extends('layouts.main')

@section('page-title', 'Ticket Prices Management')

@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="fas fa-ticket-alt me-2"></i>All Ticket Prices</h6>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('tickets.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i>Add Ticket Price
            </a>
        @endif
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Route</th>
                    <th>Bus</th>
                    <th>Ticket Type</th>
                    <th>Price</th>
                    <th>Status</th>
                    @if(auth()->user()->isAdmin())
                        <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $ticket)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $ticket->route->route_name }}</strong></td>
                    <td>{{ $ticket->bus->bus_name }}</td>
                    <td><span class="badge bg-light text-dark">{{ ucfirst($ticket->ticket_type) }}</span></td>
                    <td><strong class="text-success">PKR {{ number_format($ticket->price, 2) }}</strong></td>
                    <td>
                        <span class="{{ $ticket->status == 'active' ? 'badge-active' : 'badge-inactive' }}">
                            {{ ucfirst($ticket->status) }}
                        </span>
                    </td>
                    @if(auth()->user()->isAdmin())
                        <td>
                            <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" class="d-inline">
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
                        <i class="fas fa-ticket-alt fa-2x mb-2 d-block"></i>
                        No ticket prices found. Add your first ticket!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        {{ $tickets->links() }}
    </div>
</div>

@endsection