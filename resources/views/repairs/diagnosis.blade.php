@extends('layouts.template')

@section('title', 'Repair Diagnosis')

@section('content')
<div class="container-fluid py-4">
    {{-- Page Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-white shadow-lg border-0 border-start border-4 border-info">
                <div class="card-body p-4 p-md-5">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 class="text-dark mb-2">Repair Diagnosis</h4>
                            <p class="text-muted mb-0">
                                <i class="fas fa-stethoscope me-2"></i>
                                SAiERA asking clarifying questions about your {{ $repair->device_type }}
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <div class="d-flex gap-2 justify-content-md-end">
                                <form action="{{ route('repairs.pause-repair', $repair) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-info" title="Pause and resume later">
                                        <i class="fas fa-pause me-1"></i> Pause
                                    </button>
                                </form>
                                <form action="{{ route('repairs.abandon', $repair) }}" method="PUT" 
                                      onsubmit="return confirm('Are you sure? This will end the diagnosis session.');" 
                                      class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn bg-gradient-danger text-white" title="End and abandon">
                                        <i class="fas fa-times me-1"></i> End
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg border-0 mb-4">
                {{-- Progress Indicator --}}
                <div class="card-body p-4 p-md-5">
                    <div class="mb-5">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">Diagnosis Progress</h6>
                            <span class="badge bg-gradient-info">
                                Question {{ $currentQuestionIndex + 1 }} of {{ count($allQuestions) }}
                            </span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-gradient-info" 
                                 style="width: {{ (($currentQuestionIndex + 1) / count($allQuestions)) * 100 }}%">
                            </div>
                        </div>
                    </div>

                    {{-- Device Info Summary --}}
                    <div class="alert alert-light border-1 border-info rounded-3 mb-5" role="alert">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <div class="bg-gradient-info p-3 rounded-3">
                                    <i class="fas fa-laptop text-white fa-lg"></i>
                                </div>
                            </div>
                            <div class="col">
                                <h6 class="mb-1">{{ ucfirst($repair->device_type) }} - {{ $repair->brand }}</h6>
                                <p class="text-sm text-muted mb-0">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    {{ substr($repair->problem_description, 0, 60) }}...
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- AI Question --}}
                    <div class="mb-5">
                        <div class="bg-light p-4 rounded-3 border-1 border-info mb-4">
                            <div class="d-flex align-items-start mb-3">
                                <div class="flex-shrink-0">
                                    <div class="avatar avatar-sm">
                                        <img src="{{ asset('argon/assets/img/saiera.jpg') }}" alt="SAiERA" 
                                             class="rounded-circle" 
                                             style="width: 40px; height: 40px; object-fit: cover;">
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-2 text-dark">SAiERA Diagnosis Assistant</h6>
                                    <p class="text-dark mb-0 lh-lg" style="font-size: 15px;">
                                        {!! nl2br(htmlspecialchars($currentQuestion['question'])) !!}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Multiple Choice Options --}}
                        <form id="diagnosisForm" action="{{ route('repairs.diagnosis.submit', $repair) }}" method="POST" class="needs-validation" novalidate>
                            @csrf
                            
                            <div class="question-options mb-4">
                                @foreach ($currentQuestion['options'] as $index => $option)
                                    <div class="form-check mb-3">
                                        <input class="form-check-input diagnosis-option" 
                                               type="radio" 
                                               name="answer" 
                                               id="option{{ $index }}" 
                                               value="{{ $option }}"
                                               required>
                                        <label class="form-check-label w-100 p-3 rounded-3 border-1 border-secondary cursor-pointer" 
                                               for="option{{ $index }}"
                                               style="background: #f8f9fa; transition: all 0.3s;">
                                            <div class="d-flex align-items-center">
                                                <span class="fw-500">{{ $option }}</span>
                                            </div>
                                        </label>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Action Buttons --}}
                            <div class="d-grid mt-5">
                                <button type="submit" 
                                        class="btn btn-gradient-primary"
                                        id="submitBtn">
                                    @if ($currentQuestionIndex + 1 >= count($allQuestions))
                                        Complete Diagnosis <i class="fas fa-check ms-2"></i>
                                    @else
                                        Next Question <i class="fas fa-arrow-right ms-2"></i>
                                    @endif
                                </button>
                            </div>

                            <input type="hidden" name="question_index" value="{{ $currentQuestionIndex }}">
                        </form>
                    </div>

                    {{-- Tip --}}
                    <div class="bg-light rounded p-3 mb-0">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 me-3">
                                <i class="fas fa-info-circle text-primary"></i>
                            </div>
                            <div class="flex-grow-1">
                                <p class="text-sm text-muted mb-0">
                                    <strong>Tip:</strong> Answer each question based on your actual experience with the device. 
                                    Accurate answers help us provide better diagnosis and repair guidance.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Styling for hover effects --}}
<style>
    .diagnosis-option:checked + .form-check-label {
        background: #e7f3ff !important;
        border-color: #0d6efd !important;
        border-width: 2px !important;
    }

    .form-check-label {
        cursor: pointer;
    }

    .form-check-label:hover {
        background: #f0f0f0 !important;
    }

    .cursor-pointer {
        cursor: pointer;
    }

    .bg-gradient-info {
        background: linear-gradient(45deg, #0d6efd, #0dcaf0);
    }

    .btn-gradient-primary {
        background: linear-gradient(45deg, #0d6efd, #0dcaf0);
        border: none;
        color: white;
    }

    .btn-gradient-primary:hover {
        background: linear-gradient(45deg, #0a58ca, #09b4d4);
        color: white;
    }
</style>

{{-- JavaScript for form validation and navigation --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Session warning - prevent sidebar navigation
    document.addEventListener('DOMContentLoaded', function() {
        const repairId = '{{ $repair->id }}';
        
        document.querySelectorAll('.sidenav a').forEach(link => {
            link.addEventListener('click', function(e) {
                // Don't intercept links that are meant for repair controls
                if (!this.closest('form')) {
                    e.preventDefault();
                    
                    const targetHref = this.getAttribute('href');
                    Swal.fire({
                        icon: 'warning',
                        title: 'Abandon Repair Session?',
                        html: 'You are currently in a repair session. Navigating away will <strong>abandon</strong> the session and you will lose your progress.',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, Abandon Session',
                        cancelButtonText: 'Stay and Continue'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                            const body = new URLSearchParams();
                            body.append('_token', csrfToken);
                            body.append('_method', 'PUT');

                            fetch(`/repairs/${repairId}/abandon`, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': csrfToken,
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json'
                                },
                                body: body
                            }).then(() => {
                                window.location.href = targetHref;
                            }).catch(() => {
                                Swal.fire('Error', 'Failed to abandon repair. Please try again.', 'error');
                            });
                        }
                    });
                }
            });
        });
    });

    // Form validation
    document.getElementById('diagnosisForm').addEventListener('submit', function (e) {
        const selected = document.querySelector('input[name="answer"]:checked');
        
        if (!selected) {
            e.preventDefault();
            e.stopPropagation();
            alert('Please select an option to continue');
            return false;
        }
        
        // Show loading state
        const submitBtn = document.getElementById('submitBtn');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing...';
    });

    // Add visual feedback to options
    document.querySelectorAll('.diagnosis-option').forEach(option => {
        option.addEventListener('change', function() {
            // Any additional visual feedback can be added here
        });
    });
</script>
@endsection
