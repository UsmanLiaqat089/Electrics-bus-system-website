@extends('layouts.main')

@section('page-title', 'My Profile')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="fas fa-user-circle me-2"></i>My Profile</h6>
                <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-edit me-1"></i>Edit Profile
                </a>
            </div>
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div style="width:90px;height:90px;border-radius:50%;background:linear-gradient(135deg,#1a73e8,#0d47a1);display:flex;align-items:center;justify-content:center;margin:0 auto;">
                        <span style="font-size:36px;color:white;font-weight:700;">{{ strtoupper(substr($user->name,0,1)) }}</span>
                    </div>
                    <h5 class="mt-3 mb-0 fw-bold">{{ $user->name }}</h5>
                    <span class="{{ $user->role == 'admin' ? 'role-badge-admin' : 'role-badge-user' }} mt-1 d-inline-block">
                        <i class="fas {{ $user->role == 'admin' ? 'fa-shield-alt' : 'fa-user' }} me-1"></i>
                        {{ ucfirst($user->role) }}
                    </span>
                </div>

                <div class="row g-3">
                    <div class="col-12">
                        <div style="background:#f8f9fa;border-radius:10px;padding:15px 20px;">
                            <small class="text-muted d-block mb-1">Full Name</small>
                            <strong>{{ $user->name }}</strong>
                        </div>
                    </div>
                    <div class="col-12">
                        <div style="background:#f8f9fa;border-radius:10px;padding:15px 20px;">
                            <small class="text-muted d-block mb-1">Email Address</small>
                            <strong>{{ $user->email }}</strong>
                        </div>
                    </div>
                    <div class="col-12">
                        <div style="background:#f8f9fa;border-radius:10px;padding:15px 20px;">
                            <small class="text-muted d-block mb-1">Role</small>
                            <strong>{{ ucfirst($user->role) }}</strong>
                        </div>
                    </div>
                    <div class="col-12">
                        <div style="background:#f8f9fa;border-radius:10px;padding:15px 20px;">
                            <small class="text-muted d-block mb-1">Member Since</small>
                            <strong>{{ $user->created_at->format('d M Y') }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection