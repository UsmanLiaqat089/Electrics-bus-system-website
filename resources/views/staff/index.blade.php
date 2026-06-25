@extends('layouts.main')

@section('page-title', 'Staff Management')

@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="fas fa-users me-2"></i>All Staff</h6>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('staff.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i>Add Staff Member
            </a>
        @endif
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Position</th>
                    <th>Status</th>
                    @if(auth()->user()->isAdmin())
                        <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($staff as $member)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $member->name }}</strong></td>
                    <td>{{ $member->email }}</td>
                    <td>{{ $member->phone }}</td>
                    <td><span class="badge bg-light text-dark">{{ $member->position }}</span></td>
                    <td>
                        <span class="{{ $member->status == 'active' ? 'badge-active' : 'badge-inactive' }}">
                            {{ ucfirst($member->status) }}
                        </span>
                    </td>
                    @if(auth()->user()->isAdmin())
                        <td>
                            <a href="{{ route('staff.edit', $member) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('staff.destroy', $member) }}" method="POST" class="d-inline">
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
                        <i class="fas fa-users fa-2x mb-2 d-block"></i>
                        No staff found. Add your first staff member!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        {{ $staff->links() }}
    </div>
</div>

@endsection