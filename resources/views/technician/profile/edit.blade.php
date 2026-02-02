@extends('layouts.template')

@section('content')


<div class="container-fluid py-4">
    <div class="row">
        {{-- Edit Form --}}
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <form method="POST" action="{{ route('technician.profile.update') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="card-header pb-0 bg-transparent border-0">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h5 class="mb-0 text-gradient text-primary">Edit Profile Information</h5>
                                <p class="text-sm text-muted mb-0">Update your account details</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <div class="d-flex">
                                    <div class="me-3">
                                        <i class="fas fa-exclamation-circle fa-2x"></i>
                                    </div>
                                    <div>
                                        <h6 class="alert-heading">Please fix the following errors:</h6>
                                        <ul class="mb-0 ps-3">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="row">
    {{-- Full Name --}}
    <div class="col-md-6 mb-4">
        <div class="form-group">
            <label class="form-label text-muted mb-2">Full Name</label>
            <div class="input-group input-group-outline">
                <span class="input-group-text border-0 bg-transparent">
                    <i class="fas fa-user text-primary"></i>
                </span>
                <input class="form-control border-start-0 border-top-0 border-end-0 rounded-0" type="text"
                       name="name"
                       value="{{ old('name', $user->name) }}"
                       placeholder="Your full name">
            </div>
            @error('name')
                <div class="text-danger text-sm mt-2">{{ $message }}</div>
            @enderror
        </div>
    </div>

    {{-- Phone Number --}}
    <div class="col-md-6 mb-4">
        <div class="form-group">
            <label class="form-label text-muted mb-2">Phone Number</label>
            <div class="input-group input-group-outline">
                <span class="input-group-text border-0 bg-transparent">
                    <i class="fas fa-phone text-primary"></i>
                </span>
                <input class="form-control border-start-0 border-top-0 border-end-0 rounded-0" type="text"
                       name="phone"
                       value="{{ old('phone', $user->phone_number) }}"
                       placeholder="Phone number">
            </div>
            @error('phone')
                <div class="text-danger text-sm mt-2">{{ $message }}</div>
            @enderror
        </div>
    </div>

    {{-- Email Address --}}
    <div class="col-md-6 mb-4">
        <div class="form-group">
            <label class="form-label text-muted mb-2">Email Address</label>
            <div class="input-group input-group-outline">
                <span class="input-group-text border-0 bg-transparent">
                    <i class="fas fa-envelope text-primary"></i>
                </span>
                <input class="form-control border-start-0 border-top-0 border-end-0 rounded-0" type="email"
                       name="email"
                       value="{{ old('email', $user->email) }}"
                       placeholder="Email address">
            </div>
            @error('email')
                <div class="text-danger text-sm mt-2">{{ $message }}</div>
            @enderror
        </div>
    </div>

    {{-- Account Type --}}
    <div class="col-md-6 mb-4">
        <div class="form-group">
            <label class="form-label text-muted mb-2">Account Type</label>
            <div class="d-flex align-items-center">
                <div class="input-group input-group-outline">
                    <span class="input-group-text border-0 bg-transparent">
                        <i class="fas fa-user-tag text-primary"></i>
                    </span>
                    <input class="form-control border-start-0 border-top-0 border-end-0 rounded-0 bg-light" 
                           type="text"
                           value="Technician"
                           readonly
                           style="cursor: default;">
                </div>
            </div>
        </div>
    </div>
</div>

<hr class="horizontal dark my-5">

{{-- Profile Picture Upload --}}
<div class="card bg-transparent border-dashed mb-4">
    <div class="card-body">
        <h6 class="text-primary mb-3">
            <i class="fas fa-image me-2"></i>Profile Picture
        </h6>
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label class="form-label text-muted mb-2">Upload New Profile Picture</label>
                    <div class="input-group">
                        <input class="form-control" type="file" name="profile_image" id="profile_image" accept="image/*">
                    </div>
                    <small class="text-muted d-block mt-2">
                        Accepted formats: JPG, JPEG, PNG, WebP (Max 2MB)
                    </small>
                    @error('profile_image')
                        <div class="text-danger text-sm mt-2">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card bg-transparent border-dashed mb-4">
    <div class="card-body">
        <h6 class="text-primary mb-3">
            <i class="fas fa-key me-2"></i>Change Password (Optional)
        </h6>
        <p class="text-muted mb-4 small">Leave blank to keep current password</p>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label class="form-label text-muted mb-2">New Password</label>
                    <div class="input-group input-group-outline">
                        <span class="input-group-text border-0 bg-transparent">
                            <i class="fas fa-lock text-primary"></i>
                        </span>
                        <input class="form-control border-start-0 border-top-0 border-end-0 rounded-0" 
                               type="password" 
                               name="password"
                               placeholder="New password">
                    </div>
                    @error('password')
                        <div class="text-danger text-sm mt-2">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label class="form-label text-muted mb-2">Confirm Password</label>
                    <div class="input-group input-group-outline">
                        <span class="input-group-text border-0 bg-transparent">
                            <i class="fas fa-lock text-primary"></i>
                        </span>
                        <input class="form-control border-start-0 border-top-0 border-end-0 rounded-0" 
                               type="password" 
                               name="password_confirmation"
                               placeholder="Confirm password">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

                        {{-- Action Buttons --}}
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center border-top pt-4">
                                    <div>
                                        <a href="{{ route('technician.profile') }}" class="btn btn-outline-secondary me-3">
                                            <i class="fas fa-arrow-left me-2"></i> Back to Profile
                                        </a>
                                        <button type="reset" class="btn btn-outline-warning">
                                            <i class="fas fa-redo me-2"></i> Reset Form
                                        </button>
                                    </div>
                                    <div>
                                        <button type="submit" class="btn btn-primary px-4">
                                            <i class="fas fa-save me-2"></i> Save All Changes
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Profile Summary Card --}}
<div class="col-md-4">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            {{-- Profile Header --}}
            <div class="text-center mb-4">
                <div class="avatar avatar-xl mx-auto mb-3">
                    <img src="{{ $user->profile_image ? asset('storage/' . $user->profile_image) : asset('argon/assets/img/team-2.jpg') }}" 
                         alt="profile_image" 
                         id="profile_preview"
                         class="w-100 rounded-circle border border-3 border-light shadow-sm"
                         style="object-fit: cover;">
                </div>
                <h5 class="mb-1">{{ $user->name }}</h5>
                <p class="text-muted mb-2">
                    <i class="fas fa-envelope me-1"></i>{{ $user->email }}
                </p>
                <span class="badge bg-light text-dark border px-3 py-1">Technician</span>
            </div>

            <hr class="my-4">

            {{-- Account Stats --}}
            <div class="mb-4">
                <h6 class="text-muted mb-3">
                    <i class="fas fa-calendar me-2"></i>Account Information
                </h6>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Member since:</span>
                    <span class="text-dark">{{ $user->created_at->format('M d, Y') }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Last updated:</span>
                    <span class="text-dark">{{ $user->updated_at->format('M d, Y') }}</span>
                </div>
            </div>

            <hr class="my-4">

            {{-- Help Text --}}
            <div class="text-muted small">
                <p class="mb-2">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Note:</strong> All fields are optional when editing
                </p>
                <p class="mb-0">
                    <i class="fas fa-key me-2"></i>
                    Password must be 8+ characters if changed
                </p>
            </div>
        </div>
    </div>
    </div>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Confirm Account Deletion
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <div class="avatar avatar-xxl bg-gradient-danger rounded-circle d-inline-flex align-items-center justify-content-center">
                        <i class="fas fa-exclamation fa-2x text-white"></i>
                    </div>
                    <h4 class="text-danger mt-3">Are you sure?</h4>
                </div>
                <div class="alert alert-warning border-0">
                    <div class="d-flex">
                        <div class="me-3">
                            <i class="fas fa-exclamation-circle fa-2x"></i>
                        </div>
                        <div>
                            <h6 class="alert-heading">Warning!</h6>
                            <p class="mb-0">This action will permanently delete your account and all associated data. This cannot be undone.</p>
                        </div>
                    </div>
                </div>
                <div class="bg-light p-3 rounded">
                    <p class="mb-2"><strong>What will be deleted:</strong></p>
                    <ul class="mb-0">
                        <li>Your profile information</li>
                        <li>Account credentials</li>
                        <li>All associated data and records</li>
                    </ul>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i> Cancel
                </button>
                <form method="POST" action="{{ route('technician.profile.delete') }}" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i> Delete Account
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .border-width-3 {
        border-left-width: 3px !important;
    }
    
    .avatar {
        width: 80px;
        height: 80px;
    }
    
    .avatar-xl {
        width: 100px;
        height: 100px;
    }
    
    .avatar-xxl {
        width: 120px;
        height: 120px;
    }
    
    .text-gradient {
        background: linear-gradient(45deg, #5e72e4, #1171ef);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .bg-gradient-info {
        background: linear-gradient(87deg, #11cdef 0, #1171ef 100%) !important;
    }
    
    .bg-gradient-danger {
        background: linear-gradient(87deg, #f5365c 0, #f56036 100%) !important;
    }
    
    .card-profile {
        transition: transform 0.3s ease;
    }
    
    .card-profile:hover {
        transform: translateY(-5px);
    }
    
    .stats {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 15px 0;
    }
    
    .form-control:focus {
        box-shadow: none;
        outline: none;
    }
    
    .form-control.border-0 {
        background: transparent;
    }
    
    .form-control.border-0:focus {
        background: transparent;
    }
    
    .form-label {
        font-size: 0.875rem;
        font-weight: 600;
    }
    
    .action-buttons {
        display: flex;
        gap: 10px;
    }
    
    @media (max-width: 768px) {
        .action-buttons {
            flex-direction: column;
            width: 100%;
            margin-top: 10px;
        }
        
        .action-buttons .btn {
            width: 100%;
        }
        
        .card-header {
            flex-direction: column;
            align-items: flex-start !important;
        }
        
        .d-flex.justify-content-between {
            flex-direction: column;
            gap: 15px;
        }
        
        .d-flex.justify-content-between > div {
            width: 100%;
            display: flex;
            justify-content: center;
            gap: 10px;
        }
    }
</style>

<script>
    // Add form validation and interactivity
    document.addEventListener('DOMContentLoaded', function() {
        // Add focus effect to input cards
        const inputCards = document.querySelectorAll('.card.border-info, .card.border-warning');
        const inputs = document.querySelectorAll('input.form-control');
        
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                const card = this.closest('.card');
                card.style.transform = 'translateY(-3px)';
                card.style.boxShadow = '0 8px 25px rgba(0, 0, 0, 0.1)';
                card.style.borderColor = '#1171ef';
            });
            
            input.addEventListener('blur', function() {
                const card = this.closest('.card');
                card.style.transform = 'translateY(0)';
                card.style.boxShadow = 'none';
                if (card.classList.contains('border-warning')) {
                    card.style.borderColor = '#fb6340';
                } else {
                    card.style.borderColor = '#1171ef';
                }
            });
        });
        
        // Reset form button
        const resetBtn = document.querySelector('button[type="reset"]');
        if (resetBtn) {
            resetBtn.addEventListener('click', function() {
                // Reset all cards to default state
                inputCards.forEach(card => {
                    card.style.transform = 'translateY(0)';
                    card.style.boxShadow = 'none';
                });
                
                // Show confirmation
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                });
                
                Toast.fire({
                    icon: 'info',
                    title: 'Form reset to original values'
                });
            });
        }
        
        // Form submission confirmation
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const password = document.querySelector('input[name="password"]').value;
            const confirmPassword = document.querySelector('input[name="password_confirmation"]').value;
            
            if (password && password !== confirmPassword) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Password Mismatch',
                    text: 'New password and confirmation password do not match.',
                    confirmButtonColor: '#1171ef',
                });
            }
        });

        // Profile image preview
        const profileImageInput = document.getElementById('profile_image');
        if (profileImageInput) {
            profileImageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        document.getElementById('profile_preview').src = event.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    });
</script>

@if(config('app.debug'))
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endif
@endsection