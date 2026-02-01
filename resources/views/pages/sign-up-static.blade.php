@extends('layouts.template', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')
    <div class="container position-sticky z-index-sticky top-0">
        <div class="row">
            <div class="col-12">
                <!-- Navbar (commented out as in your code) -->
            </div>
        </div>
    </div>
    <main class="main-content mt-0">
        <section>
            <div class="page-header min-vh-100">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-4 col-lg-5 col-md-7 d-flex flex-column mx-lg-0 mx-auto">
                            {{-- Changed from card-plain to regular card with shadow --}}
                            <div class="card shadow-lg">
                                <div class="card-header pb-0 text-start bg-white">
                                    <h4 class="font-weight-bolder">Create Account</h4>
                                    <p class="mb-0">Enter your details to register</p>
                                </div>
                                <div class="card-body pt-0">
                                    @if($errors->any())
                                        <div class="alert alert-danger">
                                            <ul class="mb-0">
                                                @foreach($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                    
                                    <form method="POST" action="{{ route('register.submit') }}">
                                        @csrf
                                        <div class="mb-3">
                                            <input type="text" 
                                                   class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                                   placeholder="Full Name" 
                                                   name="name" 
                                                   value="{{ old('name') }}"
                                                   required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <input type="text" 
                                                   class="form-control form-control-lg @error('phone_number') is-invalid @enderror" 
                                                   placeholder="Phone Number" 
                                                   name="phone_number" 
                                                   value="{{ old('phone_number') }}"
                                                   required>
                                            @error('phone_number')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <input type="email" 
                                                   class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                                   placeholder="Email" 
                                                   name="email" 
                                                   value="{{ old('email') }}"
                                                   required>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <input type="password" 
                                                   class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                                   placeholder="Password" 
                                                   name="password" 
                                                   required>
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <input type="password" 
                                                   class="form-control form-control-lg" 
                                                   placeholder="Confirm Password" 
                                                   name="password_confirmation" 
                                                   required>
                                        </div>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input @error('terms') is-invalid @enderror" 
                                                   type="checkbox" 
                                                   id="terms" 
                                                   name="terms"
                                                   {{ old('terms') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="terms">
                                                I agree to the 
                                                <a href="#" class="text-primary text-gradient">Terms and Conditions</a>
                                            </label>
                                            @error('terms')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="text-center mt-4">
                                            <button type="submit" class="btn btn-primary w-100 btn-lg">Sign Up</button>
                                        </div>
                                    </form>
                                </div>
                                <div class="card-footer text-center pt-0 px-lg-2 px-1 bg-white">
                                    <p class="mb-4 text-sm mx-auto">
                                        Already have an account?
                                        <a href="{{ route('sign-in-static') }}" class="text-primary text-gradient font-weight-bold">Sign In</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div
                            class="col-6 d-lg-flex d-none h-100 my-auto pe-0 position-absolute top-0 end-0 text-center justify-content-center flex-column">
                            <div class="position-relative bg-gradient-primary h-100 m-3 px-7 border-radius-lg d-flex flex-column justify-content-center overflow-hidden"
                                style="background-image: url('https://raw.githubusercontent.com/creativetimofficial/public-assets/master/argon-dashboard-pro/assets/img/signin-ill.jpg');
              background-size: cover;">
                                <span class="mask bg-gradient-primary opacity-6"></span>
                                <h4 class="mt-5 text-white font-weight-bolder position-relative">"Join Our Community"</h4>
                                <p class="text-white position-relative">Create your account and start managing repair jobs with our system.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <style>
        /* Same styling as sign-in page */
        .card {
            border-radius: 1rem;
            border: none;
        }
        
        .card-header {
            border-radius: 1rem 1rem 0 0 !important;
            border-bottom: 1px solid #f0f0f0 !important;
        }
        
        .card-footer {
            border-radius: 0 0 1rem 1rem !important;
            border-top: 1px solid #f0f0f0 !important;
        }
        
        .shadow-lg {
            box-shadow: 0 8px 26px -4px rgba(20, 20, 20, 0.15), 0 8px 9px -5px rgba(20, 20, 20, 0.06) !important;
        }
        
        .form-control-lg {
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
        }
        
        .btn-lg {
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
        }
        
        .form-check-input:checked {
            background-color: #5e72e4;
            border-color: #5e72e4;
        }
    </style>
@endsection