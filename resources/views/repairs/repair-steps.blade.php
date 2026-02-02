@extends('layouts.template')

@section('title', 'Repair Steps')

@section('content')
<div class="container-fluid py-4">
    {{-- Page Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-2">Repair Instructions</h4>
                            <p class="text-muted mb-0">
                                Follow each step carefully - one step at a time
                            </p>
                        </div>
                        <div class="d-flex gap-2">
                            <form action="{{ route('repairs.pause-repair', $repair) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary">
                                    <i class="fas fa-pause me-1"></i> Pause
                                </button>
                            </form>
                            <form action="{{ route('repairs.stop-repair', $repair) }}" method="POST" 
                                  onsubmit="return confirm('Are you sure? This will stop and abandon the repair.');" 
                                  class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="fas fa-stop me-1"></i> Stop
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="row">
        <div class="col-12">
            {{-- Progress and Device Info --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    {{-- Progress Bar --}}
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Repair Progress</span>
                            <span class="badge bg-primary">
                                Step {{ $currentStep + 1 }} of {{ count($steps) }}
                            </span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-primary" 
                                 style="width: {{ (($currentStep + 1) / count($steps)) * 100 }}%">
                            </div>
                        </div>
                    </div>

                    {{-- Device Info --}}
                    <div class="card border">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 me-3">
                                    <div class="bg-primary bg-opacity-10 p-3 rounded">
                                        <i class="fas fa-laptop text-primary"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ ucfirst($repair->device_type) }} - {{ $repair->brand }}</h6>
                                    <p class="text-sm text-muted mb-0">
                                        <strong>Issue:</strong> {{ $repair->likely_issue }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Current Step Card --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    {{-- Step Header --}}
                    <div class="mb-4 pb-4 border-bottom">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 me-4">
                                <div class="bg-primary text-white rounded d-flex align-items-center justify-content-center" 
                                     style="width: 48px; height: 48px;">
                                    <span class="fw-bold">{{ $currentStep + 1 }}</span>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h4 class="mb-2">{{ $currentStepData['title'] }}</h4>
                                <p class="text-muted mb-0">
                                    Estimated time: <strong>{{ $currentStepData['estimated_time'] ?? '5 mins' }}</strong>
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Instructions --}}
                    <div class="mb-5">
                        <h6 class="fw-semibold mb-3">Instructions</h6>
                        <div class="bg-light rounded p-4 mb-4">
                            <p class="mb-0 lh-lg">
                                {!! nl2br(htmlspecialchars($currentStepData['instruction'])) !!}
                            </p>
                        </div>
                    </div>

                    {{-- Tools Required --}}
                    @if (!empty($currentStepData['tools']) && count($currentStepData['tools']) > 0)
                        <div class="mb-5">
                            <h6 class="fw-semibold mb-3">Tools Required</h6>
                            <div class="row g-2">
                                @foreach ($currentStepData['tools'] as $tool)
                                    <div class="col-md-6">
                                        <div class="border rounded p-3">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-check-circle text-primary me-2"></i>
                                                <span>{{ $tool }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

{{-- Risk Warning --}}
@if (!empty($currentStepData['risk_warning']))
    <div class="border border-danger rounded-3 p-4 mb-5">
        <div class="d-flex">
            <div class="flex-shrink-0 me-3">
                <div class="bg-danger bg-opacity-10 p-2 rounded">
                    <i class="fas fa-exclamation-triangle text-danger"></i>
                </div>
            </div>
            <div class="flex-grow-1">
                <h6 class="text-danger mb-2">Safety Warning</h6>
                <p class="mb-0 text-dark lh-lg">
                    {!! nl2br(htmlspecialchars($currentStepData['risk_warning'])) !!}
                </p>
            </div>
        </div>
    </div>
@endif

                    {{-- Confirmation Checkbox --}}
                    <div class="mb-5 border rounded p-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="confirmStep" required style="transform: scale(1.2);">
                            <label class="form-check-label ms-2" for="confirmStep">
                                <strong>I have completed this step and it was successful</strong>
                            </label>
                        </div>
                    </div>

                    {{-- Action Button --}}
                    <div class="mb-4">
                        <form action="{{ route('repairs.next-step', $repair) }}" method="POST" id="nextStepForm" class="d-grid">
                            @csrf
                            <button type="submit" class="btn btn-primary py-3" id="continueBtn">
                                @if ($currentStep + 1 >= count($steps))
                                    <i class="fas fa-flag-checkered me-2"></i>Finish Repair
                                @else
                                    <i class="fas fa-arrow-right me-2"></i>Next Step
                                @endif
                            </button>
                        </form>
                    </div>

                    {{-- Info Box --}}
                    <div class="bg-light rounded p-3 mb-0">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 me-3">
                                <i class="fas fa-info-circle text-primary"></i>
                            </div>
                            <div class="flex-grow-1">
                                <p class="text-sm text-muted mb-0">
                                    <strong>Tip:</strong> If you encounter any issues or feel unsure, 
                                    you can pause this repair at any time and resume later. 
                                    If something goes wrong, stop immediately and seek professional help.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Step Navigation Sidebar --}}
            <div class="card border-0 shadow-sm mb-4 d-none d-lg-block">
                <div class="card-body p-4">
                    <h6 class="fw-semibold mb-3">All Steps</h6>
                    <div class="list-group list-group-flush">
                        @foreach ($steps as $index => $step)
                            <div class="list-group-item border-0 p-3 {{ $index === $currentStep ? 'bg-primary bg-opacity-5' : '' }} 
                                 {{ $index < $currentStep ? 'text-muted' : '' }}"
                                 style="{{ $index === $currentStep ? 'border-left: 3px solid #0d6efd !important;' : '' }}">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <span class="fw-medium">{{ $index + 1 }}.</span>
                                        <span class="ms-2">{{ $step['title'] ?? 'Step ' . ($index + 1) }}</span>
                                    </div>
                                    @if ($index < $currentStep)
                                        <i class="fas fa-check text-success"></i>
                                    @elseif ($index === $currentStep)
                                        <i class="fas fa-circle text-primary" style="font-size: 0.8rem;"></i>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 12px;
}

.progress {
    border-radius: 3px;
}

.btn {
    border-radius: 8px;
    font-weight: 500;
}

.btn-primary {
    background-color: #0d6efd;
    border-color: #0d6efd;
}

.btn-primary:hover {
    background-color: #0b5ed7;
    border-color: #0a58ca;
}

.bg-primary {
    background-color: #0d6efd !important;
}

.bg-opacity-10 {
    background-color: rgba(var(--bs-primary-rgb), 0.1) !important;
}

.bg-opacity-5 {
    background-color: rgba(var(--bs-primary-rgb), 0.05) !important;
}

.text-sm {
    font-size: 0.875rem;
}

.lh-lg {
    line-height: 1.8;
}

.list-group-item {
    border: none;
    background: none;
}

.fw-semibold {
    font-weight: 600;
}

.alert-danger {
    background-color: rgba(220, 53, 69, 0.1);
    border: none;
}

.alert-danger .text-danger {
    color: #dc3545 !important;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const repairId = '{{ $repair->id }}';
    
    // Session warning - prevent sidebar navigation and abandon repair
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

                        fetch(`/repairs/${repairId}/stop-repair`, {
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
                            Swal.fire('Error', 'Failed to stop repair. Please try again.', 'error');
                        });
                    }
                });
            }
        });
    });

    const form = document.getElementById('nextStepForm');
    const submitBtn = document.getElementById('continueBtn');
    
    form.addEventListener('submit', function(e) {
        const confirmCheckbox = document.getElementById('confirmStep');
        
        if (!confirmCheckbox.checked) {
            e.preventDefault();
            e.stopPropagation();
            alert('Please confirm that you have completed this step before continuing');
            return false;
        }

        // Show loading state
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing...';
        
        // Re-enable after 3 seconds if still on page (safety)
        setTimeout(() => {
            if (submitBtn.disabled) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        }, 3000);
    });
});
</script>
@endsection