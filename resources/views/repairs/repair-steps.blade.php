@extends('layouts.template')

@section('title', 'Repair Steps')

@section('content')
<div class="container-fluid py-4">
    {{-- Page Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-white shadow-lg border-0 border-start border-4 border-warning">
                <div class="card-body p-4 p-md-5">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 class="text-dark mb-2">Repair Instructions</h4>
                            <p class="text-muted mb-0">
                                <i class="fas fa-tasks me-2"></i>
                                Follow each step carefully - one step at a time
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
                                <form action="{{ route('repairs.stop-repair', $repair) }}" method="POST" 
                                      onsubmit="return confirm('Are you sure? This will stop and abandon the repair.');" 
                                      class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn bg-gradient-danger text-white" title="Stop repair (abandons session)">
                                        <i class="fas fa-stop me-1"></i> Stop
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
            {{-- Progress Indicator --}}
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-body p-4 p-md-5">
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">Repair Progress</h6>
                            <span class="badge bg-gradient-warning">
                                Step {{ $currentStep + 1 }} of {{ count($steps) }}
                            </span>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-gradient-warning" 
                                 role="progressbar"
                                 style="width: {{ (($currentStep + 1) / count($steps)) * 100 }}%"
                                 aria-valuenow="{{ $currentStep + 1 }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="{{ count($steps) }}">
                            </div>
                        </div>
                    </div>

                    {{-- Device Info --}}
                    <div class="alert alert-light border-1 border-warning rounded-3 mb-4" role="alert">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <div class="bg-gradient-warning p-3 rounded-3">
                                    <i class="fas fa-laptop text-white fa-lg"></i>
                                </div>
                            </div>
                            <div class="col">
                                <h6 class="mb-1">{{ ucfirst($repair->device_type) }} - {{ $repair->brand }}</h6>
                                <p class="text-sm text-muted mb-0">
                                    <strong>Issue:</strong> {{ $repair->likely_issue }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Current Step Card --}}
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-body p-4 p-md-5">
                    {{-- Step Number and Title --}}
                    <div class="mb-4 pb-4 border-bottom">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <div class="avatar avatar-lg bg-gradient-warning">
                                    <span class="text-white fw-bold fs-5">{{ $currentStep + 1 }}</span>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-4">
                                <h4 class="text-dark mb-2">{{ $currentStepData['title'] }}</h4>
                                <p class="text-muted mb-0">
                                    Estimated time: <strong>{{ $currentStepData['estimated_time'] ?? '5 mins' }}</strong>
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Step Instructions --}}
                    <div class="mb-5">
                        <h6 class="text-dark fw-bold mb-3">
                            <i class="fas fa-list me-2 text-warning"></i>Instructions
                        </h6>
                        <div class="bg-light p-4 rounded-3 border-1 border-warning">
                            <p class="text-dark lh-lg mb-0">
                                {!! nl2br(htmlspecialchars($currentStepData['instruction'])) !!}
                            </p>
                        </div>
                    </div>

                    {{-- Tools Required --}}
                    @if (!empty($currentStepData['tools']) && count($currentStepData['tools']) > 0)
                        <div class="mb-5">
                            <h6 class="text-dark fw-bold mb-3">
                                <i class="fas fa-hammer me-2 text-primary"></i>Tools Required
                            </h6>
                            <div class="row g-3">
                                @foreach ($currentStepData['tools'] as $tool)
                                    <div class="col-md-6">
                                        <div class="bg-light p-3 rounded-3 border-1 border-primary">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-check-circle text-primary me-2"></i>
                                                <span class="text-dark">{{ $tool }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Risk Warning --}}
                    @if (!empty($currentStepData['risk_warning']))
                        <div class="alert alert-danger rounded-3 border-0 mb-5" role="alert">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-exclamation-triangle me-3 mt-1" style="font-size: 1.2rem;"></i>
                                <div>
                                    <strong>⚠️ Warning:</strong>
                                    <p class="mb-0 mt-2">
                                        {!! nl2br(htmlspecialchars($currentStepData['risk_warning'])) !!}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Confirmation Checkbox --}}
                    <div class="mb-5 p-4 bg-light rounded-3 border-1 border-secondary">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="confirmStep" required>
                            <label class="form-check-label" for="confirmStep">
                                I have completed this step and it was successful
                            </label>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="d-grid gap-3">
                        {{-- Continue/Next Step Button --}}
                        <form action="{{ route('repairs.next-step', $repair) }}" method="POST" id="nextStepForm" class="d-grid">
                            @csrf
                            <button type="submit" class="btn btn-gradient-primary btn-lg" style="height: 56px;" id="continueBtn">
                                @if ($currentStep + 1 >= count($steps))
                                    <i class="fas fa-flag-checkered me-2"></i> Finish Repair
                                @else
                                    <i class="fas fa-arrow-right me-2"></i> Next Step
                                @endif
                            </button>
                        </form>
                    </div>

                    {{-- Info Box --}}
                    <div class="alert alert-info rounded-3 border-0 mt-4 mb-0" role="alert">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-lightbulb me-3 mt-1" style="font-size: 1.1rem;"></i>
                            <div>
                                <strong>Tip:</strong> If you encounter any issues or feel unsure, 
                                you can pause this repair at any time and resume later. 
                                If something goes wrong, stop immediately and seek professional help.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Step Navigation Sidebar --}}
            <div class="card shadow-lg border-0 mb-4 d-none d-lg-block">
                <div class="card-body p-4">
                    <h6 class="text-dark fw-bold mb-3">
                        <i class="fas fa-list me-2"></i>All Steps
                    </h6>
                    <div class="list-group list-group-flush">
                        @foreach ($steps as $index => $step)
                            <a href="#" 
                               class="list-group-item list-group-item-action {{ $index === $currentStep ? 'active bg-gradient-warning' : '' }}"
                               style="{{ $index === $currentStep ? 'border-left: 3px solid #ffc107;' : '' }}">
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="fw-500">{{ $index + 1 }}. {{ $step['title'] ?? 'Step ' . ($index + 1) }}</span>
                                    @if ($index < $currentStep)
                                        <i class="fas fa-check text-success"></i>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Styling --}}
<style>
    .bg-gradient-warning {
        background: linear-gradient(45deg, #ffc107, #ff9800) !important;
    }

    .btn-gradient-primary {
        background: linear-gradient(45deg, #0d6efd, #0dcaf0);
        border: none;
        color: white;
        font-weight: 600;
    }

    .btn-gradient-primary:hover {
        background: linear-gradient(45deg, #0a58ca, #09b4d4);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
    }

    .avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 56px;
        height: 56px;
        border-radius: 8px;
        font-weight: bold;
    }

    .progress-bar {
        background: linear-gradient(90deg, #ffc107, #ff9800);
    }
</style>

{{-- JavaScript --}}
<script>
    // Form validation - require checkbox before continuing
    document.getElementById('nextStepForm').addEventListener('submit', function (e) {
        const confirmCheckbox = document.getElementById('confirmStep');
        
        if (!confirmCheckbox.checked) {
            e.preventDefault();
            e.stopPropagation();
            alert('Please confirm that you have completed this step before continuing');
            return false;
        }

        // Show loading state
        const continueBtn = document.getElementById('continueBtn');
        const originalText = continueBtn.innerHTML;
        continueBtn.disabled = true;
        continueBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing...';
    });
</script>
@endsection
