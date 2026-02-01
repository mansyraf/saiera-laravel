@extends('layouts.template')

@section('title', 'Profile')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">My Profile</h4>
                            <p class="text-sm text-secondary mb-0">Manage your account information and settings</p>
                        </div>
                        <div class="icon icon-shape bg-gradient-primary shadow-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="fas fa-user text-white opacity-10" style="position: relative; top: -2px; line-height: 1;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- LEFT COLUMN - Profile Details --}}
        <div class="col-md-8">
            <div class="card h-100" style="border-radius: 12px;">
                <div class="card-body p-4">
                    {{-- Success Message --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 8px;">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle me-2"></i>
                                <span>{{ session('success') }}</span>
                                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                            </div>
                        </div>
                    @endif

                    {{-- Profile Details Grid --}}
                    <div class="row g-4">
                        {{-- Full Name --}}
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-start">
                                        <div class="icon icon-shape bg-gradient-secondary text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="fas fa-user text-white opacity-10" style="position: relative; top: -2px; line-height: 1;"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="text-sm mb-1">Full Name</h6>
                                            <p class="text-dark font-weight-bold mb-0">{{ $user->name ?? 'Not set' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Phone Number --}}
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-start">
                                        <div class="icon icon-shape bg-gradient-info text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="fas fa-phone text-white opacity-10" style="position: relative; top: -2px; line-height: 1;"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="text-sm mb-1">Phone Number</h6>
                                            <p class="text-dark font-weight-bold mb-0">{{ $user->phone_number ?? 'Not set' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Email Address --}}
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-start">
                                        <div class="icon icon-shape bg-gradient-warning text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="fas fa-envelope text-white opacity-10" style="position: relative; top: -2px; line-height: 1;"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="text-sm mb-1">Email Address</h6>
                                            <p class="text-dark font-weight-bold mb-0">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Account Type --}}
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-start">
                                        <div class="icon icon-shape bg-gradient-success text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="fas fa-user-tag text-white opacity-10" style="position: relative; top: -2px; line-height: 1;"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="text-sm mb-1">Account Type</h6>
                                            <div class="mt-1">
                                                <span class="badge bg-gradient-primary rounded-pill px-3 py-1">Technician</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Account Created --}}
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-start">
                                        <div class="icon icon-shape bg-gradient-primary text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="fas fa-calendar-plus text-white opacity-10" style="position: relative; top: -2px; line-height: 1;"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="text-sm mb-1">Account Created</h6>
                                            <p class="text-dark font-weight-bold mb-0">{{ $user->created_at->format('M d, Y') }}</p>
                                            <p class="text-xs text-muted mb-0">{{ $user->created_at->format('h:i A') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Last Updated --}}
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-start">
                                        <div class="icon icon-shape bg-gradient-dark text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="fas fa-sync text-white opacity-10" style="position: relative; top: -2px; line-height: 1;"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="text-sm mb-1">Last Updated</h6>
                                            <p class="text-dark font-weight-bold mb-0">{{ $user->updated_at->format('M d, Y') }}</p>
                                            <p class="text-xs text-muted mb-0">{{ $user->updated_at->format('h:i A') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="mt-5 pt-4 border-top">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex gap-3">
                                <a href="{{ route('technician.profile.edit') }}" class="btn bg-gradient-info px-4">
                                    <i class="fas fa-edit me-2"></i> Edit Profile
                                </a>
                            </div>
                            <button type="button" class="btn bg-gradient-danger px-4" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                <i class="fas fa-trash me-2"></i> Delete Account
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN - Profile Summary --}}
        <div class="col-md-4">
            <div class="card h-100" style="border-radius: 12px;">
                <div class="card-body p-4 text-center">
                    {{-- Profile Image --}}
                        <form action="{{ route('technician.profile.image.update') }}" 
                            method="POST" 
                            enctype="multipart/form-data">
                            @csrf

                            <div class="position-relative mb-4">
                                <div class="mx-auto mb-3" style="width: 100px; height: 100px;">
                                    <img src="{{ auth()->user()->profile_image 
                                            ? asset('storage/' . auth()->user()->profile_image) 
                                            : asset('argon/assets/img/team-2.jpg') }}"
                                        class="w-100 h-100 rounded-circle object-fit-cover border border-4 border-white shadow">
                                </div>

                                <input type="file" 
                                    name="profile_image" 
                                    id="profile_image"
                                    accept="image/*"
                                    hidden
                                    onchange="this.form.submit()">

                                <div class="position-absolute bottom-0 end-0 translate-middle">
                                    <button type="button"
                                            onclick="document.getElementById('profile_image').click()"
                                            class="btn btn-sm bg-gradient-primary rounded-circle p-2 shadow">
                                        <i class="fas fa-camera text-white"></i>
                                    </button>
                                </div>
                            </div>
                        </form>


                    {{-- User Info --}}
                    <h5 class="mb-2">{{ $user->name }}</h5>
                    <p class="text-sm text-secondary mb-3">{{ $user->email }}</p>
                    <div class="mb-4">
                        <span class="badge bg-gradient-primary rounded-pill px-3 py-2">
                            <i class="fas fa-user-tag me-1" style="position: relative; top: -2px;"></i> Technician Account
                        </span>
                    </div>

                    <hr class="horizontal dark my-4">

                    {{-- Account Stats --}}
                    <div class="mb-4">
                        <h6 class="text-sm text-secondary mb-3">Account Summary</h6>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                                    <div class="card-body p-3">
                                        <div class="text-center">
                                            <div class="icon icon-shape bg-gradient-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 40px; height: 40px;">
                                                <i class="fas fa-calendar-day text-white opacity-10" style="position: relative; top: -2px; line-height: 1;"></i>
                                            </div>
                                            <h5 class="mb-1">{{ $user->created_at->format('d') }}</h5>
                                            <p class="text-xs text-muted mb-0">Joined Date</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                                    <div class="card-body p-3">
                                        <div class="text-center">
                                            <div class="icon icon-shape bg-gradient-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 40px; height: 40px;">
                                                <i class="fas fa-clock text-white opacity-10" style="position: relative; top: -2px; line-height: 1;"></i>
                                            </div>
                                            <h5 class="mb-1">{{ $user->created_at->diffForHumans() }}</h5>
                                            <p class="text-xs text-muted mb-0">Member For</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="horizontal dark my-4">

                    {{-- Security Info --}}
                    <div class="mt-4">
                        <div class="d-flex align-items-center justify-content-center text-success mb-2">
                            <i class="fas fa-shield-alt me-2"></i>
                            <span class="text-sm">Account Secured</span>
                        </div>
                        <p class="text-xs text-secondary mb-0">
                            Your personal information is protected with advanced security measures.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Details Modal --}}
<div class="modal fade" id="detailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
        <div class="modal-content" style="border-radius: 12px;">
            <div class="modal-header" style="border-radius: 12px 12px 0 0; background: linear-gradient(135deg, #5e72e4 0%, #825ee4 100%);">
                <h5 class="modal-title text-white">Profile Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm mb-3" style="border-radius: 8px;">
                            <div class="card-body p-3">
                                <h6 class="text-sm text-secondary mb-2">Full Name</h6>
                                <p class="text-dark font-weight-bold mb-0">{{ $user->name ?? 'Not set' }}</p>
                            </div>
                        </div>
                        
                        <div class="card border-0 shadow-sm mb-3" style="border-radius: 8px;">
                            <div class="card-body p-3">
                                <h6 class="text-sm text-secondary mb-2">Email Address</h6>
                                <p class="text-dark font-weight-bold mb-0">{{ $user->email }}</p>
                            </div>
                        </div>
                        
                        <div class="card border-0 shadow-sm mb-3" style="border-radius: 8px;">
                            <div class="card-body p-3">
                                <h6 class="text-sm text-secondary mb-2">Phone Number</h6>
                                <p class="text-dark font-weight-bold mb-0">{{ $user->phone_number ?? 'Not set' }}</p>
                            </div>
                        </div>
                        
                        <div class="card border-0 shadow-sm mb-3" style="border-radius: 8px;">
                            <div class="card-body p-3">
                                <h6 class="text-sm text-secondary mb-2">Account Type</h6>
                                <div class="mt-1">
                                    <span class="badge bg-gradient-primary rounded-pill px-3 py-1">Technician</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                            <div class="card-body p-3">
                                <h6 class="text-sm text-secondary mb-2">Member Since</h6>
                                <p class="text-dark font-weight-bold mb-0">{{ $user->created_at->format('F d, Y') }}</p>
                                <p class="text-xs text-muted mb-0">{{ $user->created_at->format('h:i A') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 p-4">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                <a href="{{ route('technician.profile.edit') }}" class="btn bg-gradient-primary">
                    <i class="fas fa-edit me-2"></i> Edit Profile
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
        <div class="modal-content" style="border-radius: 12px;">
            <div class="modal-header border-bottom" style="border-radius: 12px 12px 0 0;">
                <h5 class="modal-title text-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>Delete Account
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <form method="POST" action="{{ route('technician.profile.delete') }}">
                @csrf
                @method('DELETE')
                
                <div class="modal-body p-4">
                    {{-- Warning --}}
                    <div class="text-center mb-4">
                        <div class="icon icon-shape bg-gradient-danger text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-exclamation text-white opacity-10" style="line-height: 1; font-size: 24px;"></i>
                        </div>
                        <h5 class="text-danger mb-2">Delete Your Account?</h5>
                        <p class="text-muted mb-0">This action cannot be undone.</p>
                    </div>
                    
                    {{-- Warning List --}}
                    <div class="card border-0 bg-light mb-4" style="border-radius: 8px;">
                        <div class="card-body p-3">
                            <p class="text-sm mb-2">All your data will be permanently removed:</p>
                            <ul class="text-sm text-muted mb-0 ps-3">
                                <li>Profile information</li>
                                <li>Account credentials</li>
                                <li>All associated records</li>
                            </ul>
                        </div>
                    </div>
                    
                    <hr class="my-3">
                    
                    {{-- Password Confirmation --}}
                    <div class="mb-3">
                        <label class="form-label text-sm mb-2">Confirm Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent">
                                <i class="fas fa-lock text-secondary"></i>
                            </span>
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   name="password" 
                                   required 
                                   placeholder="Enter your password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer border-top p-4">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn bg-gradient-danger">
                        <i class="fas fa-trash me-2"></i> Delete Account
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .object-fit-cover {
        object-fit: cover;
    }
    
    /* Hover effects for cards */
    .card.shadow-sm {
        transition: all 0.3s ease;
    }
    
    .card.shadow-sm:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
    }
    
    /* Button hover effects */
    .btn {
        transition: all 0.3s ease;
    }
    
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    /* Badge styling */
    .badge.rounded-pill {
        font-weight: 500;
    }
    
    /* Icon shapes */
    .icon.icon-shape {
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    /* Profile image border */
    .border-white {
        border-color: white !important;
    }
    
    /* Modal styling */
    .modal-content {
        border: none;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    }
    
    /* Form control focus */
    .form-control:focus {
        border-color: #5e72e4;
        box-shadow: 0 0 0 0.2rem rgba(94, 114, 228, 0.25);
    }
</style>
@endsection